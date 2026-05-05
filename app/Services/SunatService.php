<?php

namespace app\Services;

use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Sale\Formato;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use Greenter\Model\Sale\Note;
use Greenter\Model\Voided\Voided;
use Greenter\Model\Voided\VoidedDetail;
use Greenter\Model\Summary\Summary;
use Greenter\Model\Summary\SummaryDetail;
use Greenter\Ws\Services\SunatEndpoints;
use Greenter\See;

class SunatService {
    private $see;
    private $isBeta;

    public function __construct() {
        $this->isBeta = getenv('SUNAT_MODE') !== 'production';
        $this->see = new See();
        
        // Cargar configuración de empresa para RUC y Credenciales
        $companyModel = new \app\Models\Company();
        $conf = $companyModel->getConfig();
        $ruc = $conf['ruc'] ?? '20123456789';

        $certPath = __DIR__ . '/../../cert/demo.pfx';
        $certPass = getenv('SUNAT_CERT_PASS') ?: '12345678';

        if (file_exists($certPath)) {
            try {
                $pfxContent = file_get_contents($certPath);
                $certificate = new \Greenter\XMLSecLibs\Certificate\X509Certificate($pfxContent, $certPass);
                $this->see->setCertificate($certificate->export(\Greenter\XMLSecLibs\Certificate\X509ContentType::PEM));
            } catch (\Exception $e) {
                // Fallback a PEM si falla el PFX
                $pemFile = __DIR__ . '/../../cert/full.pem';
                if (file_exists($pemFile)) {
                    $this->see->setCertificate(file_get_contents($pemFile));
                }
            }
        }
        
        $user = getenv('SUNAT_SOL_USER') ?: 'MODDATOS';
        $pass = getenv('SUNAT_SOL_PASS') ?: 'MODDATOS';
        
        // Importante: No hardcodear el RUC, usar el real de la empresa
        $this->see->setClaveSOL($ruc, $user, $pass);
        
        $this->see->setService($this->isBeta ? SunatEndpoints::FE_BETA : SunatEndpoints::FE_PRODUCCION);
    }

    public function generateSignedXml($sale) {
        $invoice = $this->createInvoice($sale);
        $xml = $this->see->getXmlSigned($invoice);
        
        $fileName = $invoice->getName() . '.xml';
        $path = __DIR__ . '/../../storage/cpe/xml/' . $fileName;
        
        file_put_contents($path, $xml);
        
        return [
            'success' => true,
            'file_name' => $fileName,
            'path' => $path,
            'hash' => $this->extractHash($xml)
        ];
    }

    private function extractHash($xml) {
        preg_match('/<ds:DigestValue>(.*?)<\/ds:DigestValue>/', $xml, $matches);
        return $matches[1] ?? '';
    }

    private function createInvoice($sale) {
        $companyModel = new \app\Models\Company();
        $conf = $companyModel->getConfig();

        $company = new Company();
        $company->setRuc($conf['ruc'] ?? '20123456789')
                ->setNombreComercial($conf['commercial_name'] ?? $conf['company_name'])
                ->setRazonSocial($conf['company_name'])
                ->setAddress((new Address())
                    ->setDireccion($conf['address'] ?? 'Calle Lima 123'));

        $client = new \Greenter\Model\Client\Client();
        $client->setTipoDoc(($sale['customer_type'] ?? 'DNI') == 'RUC' ? '6' : '1') // 6=RUC, 1=DNI
               ->setNumDoc($sale['document_number'] ?? '00000000')
               ->setRznSocial($sale['customer_name'] ?? 'PUBLICO GENERAL');

        $invoice = new Invoice();
        $invoice->setUblVersion('2.1')
                ->setTipoOperacion('0101') // Venta interna
                ->setTipoDoc($sale['voucher_type'] == 'FACTURA' ? '01' : '03')
                ->setSerie(explode('-', $sale['voucher_number'])[0])
                ->setCorrelativo(explode('-', $sale['voucher_number'])[1])
                ->setFechaEmision(new \DateTime($sale['created_at']))
                ->setTipoMoneda('PEN')
                ->setCompany($company)
                ->setClient($client)
                ->setMtoOperGravadas($sale['total'] / 1.18)
                ->setMtoIGV($sale['total'] - ($sale['total'] / 1.18))
                ->setTotalImpuestos($sale['total'] - ($sale['total'] / 1.18))
                ->setValorVenta($sale['total'] / 1.18)
                ->setSubTotal($sale['total'])
                ->setMtoImpVenta($sale['total']);

        $items = [];
        foreach ($sale['items'] as $item) {
            $detail = new SaleDetail();
            $detail->setCodProducto($item['sku'] ?? ('PROD-'.$item['product_id']))
                   ->setUnidad('NIU')
                   ->setCantidad($item['qty'])
                   ->setDescripcion($item['product_name'])
                   ->setMtoBaseIgv($item['subtotal'] / 1.18)
                   ->setPorcentajeIgv(18.00)
                   ->setIgv($item['subtotal'] - ($item['subtotal'] / 1.18))
                   ->setTipAfeIgv('10') // Gravado - Operación Onerosa
                   ->setTotalImpuestos($item['subtotal'] - ($item['subtotal'] / 1.18))
                   ->setMtoValorVenta($item['subtotal'] / 1.18)
                   ->setMtoValorUnitario(($item['subtotal'] / $item['qty']) / 1.18)
                   ->setMtoPrecioUnitario($item['subtotal'] / $item['qty']);

            $items[] = $detail;
        }

        $invoice->setDetails($items)
                ->setLegends([
                    (new Legend())
                        ->setCode('1000')
                        ->setValue('SON ' . $this->numberToWords($sale['total']) . ' SOLES')
                ]);

        return $invoice;
    }

    public function sendToSunat($saleId) {
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($saleId);
        
        if (!$sale) {
            return ['success' => false, 'message' => 'Venta no encontrada'];
        }

        $document = ($sale['voucher_type'] === 'NOTA DE CREDITO') ? $this->createCreditNote($sale) : $this->createInvoice($sale);
        $result = $this->see->send($document);

        $response = [
            'success' => $result->isSuccess(),
            'code' => null,
            'description' => null
        ];

        if ($result->isSuccess()) {
            $cdr = $result->getCdrResponse();
            $response['code'] = $cdr->getCode();
            $response['description'] = $cdr->getDescription();
            
            // Guardar CDR
            $fileName = 'R-' . $document->getName() . '.zip';
            $path = __DIR__ . '/../../storage/cpe/cdr/' . $fileName;
            file_put_contents($path, $result->getCdrZip());
            
            // Actualizar DB
            $saleModel->update($saleId, [
                'sunat_response_code' => $cdr->getCode(),
                'sunat_response_description' => $cdr->getDescription(),
                'cdr_path' => $fileName
            ]);
        } else {
            $error = $result->getError();
            $response['code'] = $error->getCode();
            $response['description'] = $error->getMessage();
            
            $saleModel->update($saleId, [
                'sunat_response_code' => $response['code'],
                'sunat_response_description' => $response['description']
            ]);
        }

        return $response;
    }

    public function voidDocument($saleId, $reason) {
        $saleModel = new \app\Models\Sale();
        $sale = $saleModel->getSaleDetail($saleId);
        
        if (!$sale) return ['success' => false, 'message' => 'Venta no encontrada'];

        if ($sale['voucher_type'] === 'FACTURA') {
            return $this->sendVoided($sale, $reason);
        } else if ($sale['voucher_type'] === 'BOLETA') {
            return $this->sendSummary($sale, '3'); // 3 = Anulación
        }

        return ['success' => false, 'message' => 'Tipo de documento no anulable por este medio'];
    }

    private function sendVoided($sale, $reason) {
        $companyModel = new \app\Models\Company();
        $conf = $companyModel->getConfig();

        $company = new Company();
        $company->setRuc($conf['ruc'] ?? '20123456789')
                ->setNombreComercial($conf['commercial_name'] ?? $conf['company_name'])
                ->setRazonSocial($conf['company_name']);

        $detail = new VoidedDetail();
        $detail->setTipoDoc('01')
               ->setSerie(explode('-', $sale['voucher_number'])[0])
               ->setCorrelativo(explode('-', $sale['voucher_number'])[1])
               ->setDesMotivoBaja($reason);

        $voided = new Voided();
        $voided->setCorrelativo(date('His'))
               ->setFechaGeneracion(new \DateTime())
               ->setFechaEmision(new \DateTime($sale['created_at']))
               ->setCompany($company)
               ->setDetails([$detail]);

        $result = $this->see->send($voided);

        if ($result->isSuccess()) {
            return [
                'success' => true,
                'ticket' => $result->getTicket(),
                'message' => 'Comunicación de baja enviada. Ticket: ' . $result->getTicket()
            ];
        } else {
            return [
                'success' => false,
                'code' => $result->getError()->getCode(),
                'message' => $result->getError()->getMessage()
            ];
        }
    }

    private function sendSummary($sale, $status) {
        $companyModel = new \app\Models\Company();
        $conf = $companyModel->getConfig();

        $company = new Company();
        $company->setRuc($conf['ruc'] ?? '20123456789')
                ->setRazonSocial($conf['company_name']);

        $detail = new SummaryDetail();
        $detail->setTipoDoc('03')
               ->setSerie(explode('-', $sale['voucher_number'])[0])
               ->setCorrelativo(explode('-', $sale['voucher_number'])[1])
               ->setEstado($status)
               ->setTotal($sale['total'])
               ->setMtoOperGravadas($sale['total'] / 1.18)
               ->setMtoIGV($sale['total'] - ($sale['total'] / 1.18))
               ->setMtoImpVenta($sale['total']);

        $summary = new Summary();
        $summary->setCorrelativo(date('His'))
                ->setFechaEmision(new \DateTime($sale['created_at']))
                ->setFechaGeneracion(new \DateTime())
                ->setCompany($company)
                ->setDetails([$detail]);

        $result = $this->see->send($summary);

        if ($result->isSuccess()) {
            return [
                'success' => true,
                'ticket' => $result->getTicket(),
                'message' => 'Resumen diario enviado. Ticket: ' . $result->getTicket()
            ];
        } else {
            return [
                'success' => false,
                'code' => $result->getError()->getCode(),
                'message' => $result->getError()->getMessage()
            ];
        }
    }

    private function createCreditNote($sale) {
        $saleModel = new \app\Models\Sale();
        $orig = $saleModel->getSaleDetail($sale['referenced_sale_id']);

        $note = new Note();
        $note->setUblVersion('2.1')
             ->setTipoDoc('07') // NC
             ->setSerie(explode('-', $sale['voucher_number'])[0])
             ->setCorrelativo(explode('-', $sale['voucher_number'])[1])
             ->setFechaEmision(new \DateTime($sale['created_at']))
             ->setTipoMoneda('PEN')
             ->setGuias([]) // Opcional
             ->setDiscrepancias([
                 (new \Greenter\Model\Sale\Discrepancya())
                     ->setNroReferencia($orig['voucher_number'])
                     ->setTipo($sale['note_reason_code'])
                     ->setDesMotivo($sale['note_reason_description'])
             ])
             ->setTipDocAfectado($orig['voucher_type'] === 'FACTURA' ? '01' : '03')
             ->setNumDocAfectado($orig['voucher_number']);

        // Reutilizar lógica de empresa y cliente de createInvoice
        $invoice = $this->createInvoice($sale);
        $note->setCompany($invoice->getCompany())
             ->setClient($invoice->getClient())
             ->setMtoOperGravadas($invoice->getMtoOperGravadas())
             ->setMtoIGV($invoice->getMtoIGV())
             ->setTotalImpuestos($invoice->getTotalImpuestos())
             ->setValorVenta($invoice->getValorVenta())
             ->setSubTotal($invoice->getSubTotal())
             ->setMtoImpVenta($invoice->getMtoImpVenta())
             ->setDetails($invoice->getDetails())
             ->setLegends($invoice->getLegends());

        return $note;
    }

    private function numberToWords($number) {
        // Simple placeholder, podriamos usar una libreria mas adelante
        return "NUEVOS"; 
    }
}
