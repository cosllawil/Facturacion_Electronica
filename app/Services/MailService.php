<?php

namespace app\Services;

use app\Core\Env;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../Lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../Lib/PHPMailer/SMTP.php';
require_once __DIR__ . '/../Lib/PHPMailer/Exception.php';
require_once __DIR__ . '/../Core/Env.php';

class MailService
{
    private $mail;

    public function __construct()
    {
        // Ensure .env is loaded (usually done in Database.php or index.php, but safe to call here if needed)
        Env::load(__DIR__ . '/../../.env');

        $this->mail = new PHPMailer(true);

        // Server settings
        $this->mail->isSMTP();
        $this->mail->Host       = Env::get('MAIL_HOST', 'localhost');
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = Env::get('MAIL_USER', '');
        $this->mail->Password   = Env::get('MAIL_PASS', '');
        $this->mail->SMTPSecure = Env::get('MAIL_PORT') == 465 ? 'ssl' : 'tls';
        $this->mail->Port       = Env::get('MAIL_PORT', 587);
        $this->mail->CharSet    = 'UTF-8';

        // Default sender
        $fromEmail = Env::get('MAIL_FROM_ADDRESS', Env::get('MAIL_USER', 'noreply@system.com'));
        $fromName = Env::get('MAIL_FROM_NAME', 'FactuRix Soporte');
        $this->mail->setFrom($fromEmail, $fromName);

        // Security bypass for local environments (SSL issues)
        $this->mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
    }

    public function sendOTP($to, $otp)
    {
        try {
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Tu código de verificación - FactuRix';

            $this->mail->Body = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #f0f0f0; border-radius: 10px;'>
                    <h2 style='color: #A30D2D;'>Hola de nuevo,</h2>
                    <p>Usa el siguiente código de 6 dígitos para verificar tu cuenta en FactuRix:</p>
                    <div style='background-color: #f8f8f8; padding: 20px; text-align: center; border-radius: 10px; margin: 20px 0;'>
                        <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #333;'>$otp</span>
                    </div>
                    <p style='color: #777; font-size: 12px;'>Este código expirará en 10 minutos. Si no solicitaste este código, puedes ignorar este mensaje.</p>
                </div>
            ";

            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail Error: " . $this->mail->ErrorInfo);
            return false;
        }
    }

    public function sendVoucher($to, $sale, $attachments = [])
    {
        try {
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = "Comprobante Electrónico: {$sale['voucher_number']} - " . Env::get('MAIL_FROM_NAME', 'FactuRix');

            $companyName = Env::get('MAIL_FROM_NAME', 'FactuRix');
            $voucherNumber = $sale['voucher_number'];
            $total = number_format($sale['total'], 2);

            $this->mail->Body = "
                <div style='font-family: \"Outfit\", sans-serif, Arial; color: #1a233a; max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #eef2f6; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.03);'>
                    <div style='background-color: #1a233a; padding: 40px; text-align: center;'>
                        <h1 style='color: #ffffff; margin: 0; font-size: 24px; font-weight: 900; letter-spacing: -0.5px;'>$companyName</h1>
                        <p style='color: rgba(255,255,255,0.6); margin: 5px 0 0; font-size: 13px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;'>Envío de Comprobante</p>
                    </div>
                    
                    <div style='padding: 40px;'>
                        <h2 style='font-size: 20px; font-weight: 800; margin-bottom: 8px;'>¡Hola, {$sale['customer_name']}!</h2>
                        <p style='color: #525f7f; font-size: 15px; line-height: 1.6; margin-bottom: 24px;'>Adjunto encontrarás los archivos digitales correspondientes a tu comprobante de pago electrónico.</p>
                        
                        <div style='background-color: #f8fafc; border-radius: 16px; padding: 24px; margin-bottom: 24px; border: 1px solid #f1f5f9;'>
                            <table style='width: 100%; border-collapse: collapse;'>
                                <tr>
                                    <td style='color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; padding-bottom: 4px;'>Documento</td>
                                    <td style='color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; padding-bottom: 4px; text-align: right;'>Total Invertido</td>
                                </tr>
                                <tr>
                                    <td style='font-size: 16px; font-weight: 800;'>$voucherNumber</td>
                                    <td style='font-size: 16px; font-weight: 800; text-align: right;'>S/ $total</td>
                                </tr>
                            </table>
                        </div>

                        <p style='color: #64748b; font-size: 13px; line-height: 1.6;'>Estos archivos (XML y CDR) sirven como prueba legal de tu transacción ante la SUNAT.</p>
                        
                        <div style='margin-top: 40px; padding-top: 30px; border-top: 1px solid #f1f5f9; text-align: center;'>
                            <p style='color: #94a3b8; font-size: 11px; margin: 0;'>Gracias por tu preferencia.</p>
                        </div>
                    </div>
                </div>
            ";

            foreach ($attachments as $filePath) {
                if (file_exists($filePath)) {
                    $this->mail->addAttachment($filePath);
                }
            }

            $this->mail->send();
            return ['success' => true, 'message' => 'Enviado'];
        } catch (Exception $e) {
            $error = $this->mail->ErrorInfo;
            error_log("Mail Error: " . $error);
            return ['success' => false, 'message' => $error];
        }
    }
}
