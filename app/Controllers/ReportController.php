<?php
namespace app\Controllers;

use app\Core\Controller;
use app\Models\Report;

class ReportController extends Controller {

    private function model(): Report {
        return new Report();
    }

    public function index() {
        $this->redirect('/reportes/general');
    }

    public function general() {
        $model = $this->model();

        $ingresosHoy      = $model->getIngresosHoy();
        $ventasPosHoy     = $model->getVentasPosHoy();
        $pedidosOnlineHoy = $model->getPedidosOnlineHoy();
        $ticketPromedio   = $model->getTicketPromedio();
        $resumenSemanal   = $model->getResumenSemanal();
        $resumenMensual   = $model->getResumenMensual();

        // Pagination: Top Productos
        $limitTop       = 5;
        $totalTop       = $model->getTopProductosMesCount();
        $totalPagesTop  = max(1, (int)ceil($totalTop / $limitTop));
        $pageTop        = min($totalPagesTop, max(1, (int)($_GET['page_top'] ?? 1)));
        $offsetTop      = ($pageTop - 1) * $limitTop;
        $topProductos   = $model->getTopProductosMes($limitTop, $offsetTop);

        // Pagination: Stock Bajo
        $limitStock       = 5;
        $totalStock       = $model->getStockBajoCount();
        $totalPagesStock  = max(1, (int)ceil($totalStock / $limitStock));
        $pageStock        = min($totalPagesStock, max(1, (int)($_GET['page_stock'] ?? 1)));
        $offsetStock      = ($pageStock - 1) * $limitStock;
        $stockBajo        = $model->getStockBajo($limitStock, $offsetStock);

        $ventasSemana     = $model->getVentasSemana();
        $ventasCategoria  = $model->getVentasPorCategoria();

        $this->render('reports/general', [
            'title'            => 'Reportes y Analíticas',
            'ingresosHoy'      => $ingresosHoy,
            'ventasPosHoy'     => $ventasPosHoy,
            'pedidosOnlineHoy' => $pedidosOnlineHoy,
            'ticketPromedio'   => $ticketPromedio,
            'resumenSemanal'   => $resumenSemanal,
            'resumenMensual'   => $resumenMensual,
            'topProductos'     => $topProductos,
            'stockBajo'        => $stockBajo,
            'ventasSemana'     => $ventasSemana,
            'ventasCategoria'  => $ventasCategoria,
            // Pagination Top Productos
            'pageTop'          => $pageTop,
            'totalPagesTop'    => $totalPagesTop,
            'totalTop'         => $totalTop,
            'limitTop'         => $limitTop,
            'offsetTop'        => $offsetTop,
            // Pagination Stock Bajo
            'pageStock'        => $pageStock,
            'totalPagesStock'  => $totalPagesStock,
            'totalStock'       => $totalStock,
            'limitStock'       => $limitStock,
            'offsetStock'      => $offsetStock,
            'styles'           => ['reports-common', 'reports-cards', 'reports-general'],
            'scripts'          => ['reports-general']
        ]);
    }

    public function sales() {
        $model  = $this->model();

        // Filtros desde GET
        $period  = $_GET['period']  ?? 'month';
        $from    = $_GET['from']    ?? null;
        $to      = $_GET['to']      ?? null;
        $branch  = $_GET['branch']  ?? 'all';
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        // Resolver rango de fechas
        [$start, $end] = $model->resolveDateRange($period, $from, $to);

        // Sucursales para el filtro
        $branches = $model->getBranches();
        // Labels legibles por período
        $periodLabels = [
            'today'     => 'Hoy',
            'yesterday' => 'Ayer',
            'last7'     => 'Últimos 7 días',
            'week'      => 'Esta semana',
            'last30'    => 'Últimos 30 días',
            'month'     => 'Este mes',
            'year'      => 'Este año',
            'custom'    => 'Personalizado',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Este mes';

        // Cargar todos los datos
        $kpis          = $model->getKPIsVentas($start, $end);
        $tendencia     = $model->getTendenciaIngresos($start, $end);
        $posVsOnline   = $model->getPosVsOnlinePorDia($start, $end);
        $metodosPago   = $model->getMetodosPago($start, $end);
        $porSucursal   = $model->getIngresosPorSucursal($start, $end);
        $tipoComp      = $model->getTipoComprobante($start, $end);
        $sunatInternos = $model->getSunatVsInternos($start, $end);
        $ventasDia     = $model->getVentasPorDia($start, $end, $page, $perPage);
        $actPorHora    = $model->getActividadPorHora($start, $end);
        $topVendedores = $model->getTopVendedores($start, $end, 5);

        $this->render('reports/sales', [
            'title'         => 'Reporte de Ventas',
            'period'        => $period,
            'periodLabel'   => $periodLabel,
            'from'          => $from,
            'to'            => $to,
            'branch'        => $branch,
            'branches'      => $branches,
            'start'         => $start,
            'end'           => $end,
            'page'          => $page,
            'kpis'          => $kpis,
            'tendencia'     => $tendencia,
            'posVsOnline'   => $posVsOnline,
            'metodosPago'   => $metodosPago,
            'porSucursal'   => $porSucursal,
            'tipoComp'      => $tipoComp,
            'sunatInternos' => $sunatInternos,
            'ventasDia'     => $ventasDia,
            'actPorHora'    => $actPorHora,
            'topVendedores' => $topVendedores,
            'styles'        => ['reports-common', 'reports-cards', 'reports-sales'],
            'scripts'       => ['https://cdn.jsdelivr.net/npm/chart.js', 'reports-sales']
        ]);
    }

    public function exportSales() {
        $model = $this->model();

        $period = $_GET['period'] ?? 'month';
        $from   = $_GET['from'] ?? null;
        $to     = $_GET['to'] ?? null;
        $branch = $_GET['branch'] ?? 'all';

        [$start, $end] = $model->resolveDateRange($period, $from, $to);

        $kpis        = $model->getKPIsVentas($start, $end);
        $metodosPago = $model->getMetodosPago($start, $end);
        $detalles    = $model->getDetailedTransactions($start, $end, $branch);

        $periodLabels = [
            'today'     => 'Hoy',
            'yesterday' => 'Ayer',
            'last7'     => 'Últimos 7 días',
            'week'      => 'Esta semana',
            'last30'    => 'Últimos 30 días',
            'month'     => 'Este mes',
            'year'      => 'Este año',
            'custom'    => 'Personalizado',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Este mes';

        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename=Reporte_Ventas_Intifact_" . date('Y_m_d_H_i') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        $this->renderPartial('reports/sales_excel', [
            'periodLabel' => $periodLabel,
            'kpis'        => $kpis,
            'metodosPago' => $metodosPago,
            'detalles'    => $detalles
        ]);
        
        exit;
    }

    public function products() {
        $model = $this->model();

        $period = $_GET['period'] ?? 'month';
        $from   = $_GET['from'] ?? null;
        $to     = $_GET['to'] ?? null;
        $branch = $_GET['branch'] ?? 'all';
        $category = $_GET['category'] ?? 'all';

        [$start, $end] = $model->resolveDateRange($period, $from, $to);
        $branches = $model->getBranches();

        $periodLabels = [
            'today'     => 'Hoy',
            'yesterday' => 'Ayer',
            'last7'     => 'Últimos 7 días',
            'week'      => 'Esta semana',
            'last30'    => 'Últimos 30 días',
            'month'     => 'Este mes',
            'year'      => 'Este año',
            'custom'    => 'Personalizado',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Este mes';

        // Obtener datos del modelo
        $kpis = $model->getProductsKPIs($start, $end, $branch);
        $topProducts = $model->getTopProductsDetailed($start, $end, 20, $branch, $category);
        $categoryStats = $model->getCategoryStats($start, $end, $branch);
        $topQty = $model->getTopProductsByQty($start, $end, 8, $branch);

        // Fetch all categories for filter
        $catsData = [];
        try {
            $db = \app\Core\Database::getInstance()->getConnection();
            $catsStmt = $db->query("SELECT id, name FROM categories ORDER BY name ASC");
            $catsData = $catsStmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {}

        $this->render('reports/products', [
            'title'         => 'Reporte de Productos',
            'period'        => $period,
            'periodLabel'   => $periodLabel,
            'from'          => $from,
            'to'            => $to,
            'branch'        => $branch,
            'branches'      => $branches,
            'category'      => $category,
            'categories'    => $catsData,
            'start'         => $start,
            'end'           => $end,
            'kpis'          => $kpis,
            'topProducts'   => $topProducts,
            'categoryStats' => $categoryStats,
            'topQty'        => $topQty,
            'styles'        => ['reports-common', 'reports-cards'],
            'scripts'       => ['https://cdn.jsdelivr.net/npm/chart.js', 'reports-products']
        ]);
    }

    public function inventory() {
        $model = $this->model();
        $branch = $_GET['branch'] ?? 'all';
        $branches = $model->getBranches();

        // Fetch Real Data
        $kpis         = $model->getInventoryKPIs($branch);
        $distribution = $model->getInventoryDistribution($branch);
        $alerts       = $model->getInventoryAlerts($branch);

        $this->render('reports/inventory', [
            'title'        => "Reporte de Inventario",
            'branch'       => $branch,
            'branches'     => $branches,
            'kpis'         => $kpis,
            'distribution' => $distribution,
            'alerts'       => $alerts,
            'styles'       => ['reports-common', 'reports-cards'],
            'scripts'      => ['reports-inventory']
        ]);
    }

    public function customers() {
        $model = $this->model();
        
        $period = $_GET['period'] ?? 'month';
        $from   = $_GET['from']   ?? null;
        $to     = $_GET['to']     ?? null;
        $page   = (int)($_GET['page'] ?? 1);
        if ($page < 1) $page = 1;
        $limit  = 10;
        $offset = ($page - 1) * $limit;

        [$start, $end] = $model->resolveDateRange($period, $from, $to);

        $kpis = $model->getCustomerKPIs($start, $end);
        $totalItems = $model->getTopCustomersCount($start, $end);
        $topBuyers = $model->getTopCustomers($start, $end, $limit, $offset);
        $totalPages = ceil($totalItems / $limit);
        
        $periodLabels = [
            'today'     => 'Hoy',
            'yesterday' => 'Ayer',
            'last7'     => 'Últimos 7 días',
            'week'      => 'Esta semana',
            'last30'    => 'Últimos 30 días',
            'month'     => 'Este mes',
            'year'      => 'Este año',
            'custom'    => 'Personalizado',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Este mes';

        // Growth stats (Last 4 months)
        $months = [];
        for ($i = 3; $i >= 0; $i--) {
            $m = date('n', strtotime("-$i months"));
            $y = date('Y', strtotime("-$i months"));
            $stmt = \app\Core\Database::getInstance()->getConnection()->prepare(
                "SELECT COUNT(*) FROM customers WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?"
            );
            $stmt->execute([$m, $y]);
            $cnt = (int)$stmt->fetchColumn();
            $months[] = [
                'name' => [1=>'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'][$m],
                'val' => $cnt
            ];
        }

        $this->render('reports/customers', [
            'title'       => 'Reporte de Clientes',
            'kpis'        => $kpis,
            'topBuyers'   => $topBuyers,
            'growth'      => $months,
            'period'      => $period,
            'periodLabel' => $periodLabel,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'totalItems'  => $totalItems,
            'limit'       => $limit,
            'offset'      => $offset,
            'styles'      => ['reports-common', 'reports-cards'],
            'scripts'     => ['reports-customers']
        ]);
    }

    public function cashflow() {
        $model = $this->model();

        $period  = $_GET['period'] ?? 'last30';
        $from    = $_GET['from']   ?? null;
        $to      = $_GET['to']     ?? null;
        $branch  = $_GET['branch'] ?? 'all';

        [$start, $end] = $model->resolveDateRange($period, $from, $to);

        $kpis      = $model->getKPIsFlujoCaja($start, $end, $branch);
        $dailyData = $model->getFlujoCajaDiario($start, $end, $branch);
        $branches  = $model->getBranches();

        $periodLabels = [
            'today'     => 'Hoy',
            'yesterday' => 'Ayer',
            'last7'     => 'Últimos 7 días',
            'week'      => 'Esta semana',
            'last30'    => 'Últimos 30 días',
            'month'     => 'Este mes',
            'year'      => 'Este año',
            'custom'    => 'Personalizado',
        ];
        $periodLabel = $periodLabels[$period] ?? 'Últimos 30 días';

        $this->render('reports/cashflow', [
            'title'       => 'Flujo de Caja',
            'period'      => $period,
            'periodLabel' => $periodLabel,
            'from'        => $from,
            'to'          => $to,
            'branch'      => $branch,
            'branches'    => $branches,
            'start'       => $start,
            'end'         => $end,
            'kpis'        => $kpis,
            'dailyData'   => $dailyData,
            'styles'      => ['reports-common', 'reports-cards', 'reports-sales'], // Recycling sales styles for now
            'scripts'     => ['https://cdn.jsdelivr.net/npm/chart.js', 'reports-cashflow']
        ]);
    }

    public function ia() {
        $this->render('reports/ia', [
            'title'   => 'Aria IA - Asistente de Negocio',
            'styles'  => ['reports-common', 'reports-ia'],
            'scripts' => [
                'https://cdn.jsdelivr.net/npm/marked/marked.min.js' // For markdown parsing
            ]
        ]);
    }

    public function apiConsultasIa() {
        header('Content-Type: application/json');
        
        $input = json_decode(file_get_contents('php://input'), true);
        $query = $input['query'] ?? '';

        if (empty($query)) {
            echo json_encode(['success' => false, 'error' => 'No se proporcionó ninguna consulta.']);
            exit;
        }

        // Simulación de procesamiento de IA "Senior"
        // En una implementación real, aquí se llamaría a OpenAI/Gemini/Claude
        // enviando el contexto del negocio (ventas de hoy, stock bajo, etc.)
        
        $response = "";
        $queryLower = mb_strtolower($query);

        if (strpos($queryLower, 'venta') !== false || strpos($queryLower, 'hoy') !== false) {
            $model = $this->model();
            $datosIngresos = $model->getIngresosHoy();
            $datosVentas = $model->getVentasPosHoy();
            
            $ingresos = $datosIngresos['total'];
            $cantVentas = $datosVentas['count'];
            
            $response = "### Resumen de Ventas de Hoy\n\n";
            $response .= "Hoy has generado **S/ " . number_format($ingresos, 2) . "** en ingresos totales.\n";
            $response .= "Se han registrado un total de **" . number_format($cantVentas) . " ventas** a través del POS.\n\n";
            $response .= "| Concepto | Valor |\n| :--- | :--- |\n| Ingresos | S/ " . number_format($ingresos, 2) . " |\n| Cantidad | " . $cantVentas . " |\n\n";
            $response .= "¿Te gustaría ver el detalle de los productos más vendidos?";
        } elseif (strpos($queryLower, 'producto') !== false || strpos($queryLower, 'vendido') !== false) {
            $model = $this->model();
            $top = $model->getTopProductosMes(3);
            
            $response = "### Tus productos más vendidos este mes\n\n";
            $response .= "Aquí tienes el podium de ventas:\n\n";
            foreach($top as $index => $p) {
                $response .= ($index + 1) . ". **" . $p['name'] . "**: " . ($p['total_uds'] ?? 0) . " unidades vendidas.\n";
            }
            $response .= "\nEl producto estrella es **" . ($top[0]['name'] ?? 'N/A') . "**. ¡Buen trabajo!";
        } elseif (strpos($queryLower, 'stock') !== false || strpos($queryLower, 'inventario') !== false) {
            $model = $this->model();
            $bajo = $model->getStockBajo(3);
            
            $response = "### Alerta de Inventario\n\n";
            $response .= "He detectado que " . count($bajo) . " productos están llegando a su nivel crítico de stock:\n\n";
            foreach($bajo as $p) {
                $response .= "- **" . $p['name'] . "**: Solo quedan " . ($p['stock_actual'] ?? 0) . " unidades.\n";
            }
            $response .= "\n¿Deseas que genere una orden de compra sugerida?";
        } elseif (strpos($queryLower, 'ingreso') !== false || strpos($queryLower, 'mes') !== false || strpos($queryLower, 'resumen') !== false) {
            $model = $this->model();
            $resumen = $model->getResumenMensual();
            
            $response = "### Resumen de Ingresos del Mes\n\n";
            $response .= "Este mes ha sido muy productivo:\n\n";
            $response .= "- **Ingresos Totales:** S/ " . number_format($resumen['ingresos'], 2) . "\n";
            $response .= "- **Ventas POS:** " . number_format($resumen['ventas_pos']) . " operaciones\n";
            $response .= "- **Pedidos Online:** " . number_format($resumen['pedidos_online']) . "\n";
            $response .= "- **Nuevos Clientes:** " . number_format($resumen['clientes_nuevos']) . "\n\n";
            $response .= "¿Necesitas comparar estos datos con el mes anterior?";
        } else {
            $response = "¡Hola! Soy **Aria**, tu asistente de negocio inteligente. Puedo ayudarte con resúmenes de ventas, estado del inventario o analizar el rendimiento de tus productos.\n\nPrueba preguntándome:\n- ¿Cuánto vendimos hoy?\n- ¿Cuáles son los productos más vendidos?\n- ¿Qué productos tienen stock bajo?";
        }

        echo json_encode([
            'success'  => true,
            'response' => $response
        ]);
        exit;
    }
}
