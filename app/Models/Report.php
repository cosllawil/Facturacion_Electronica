<?php

namespace app\Models;

use app\Core\Database;
use PDO;

class Report
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // =============================================
    // HELPER: Resolución de rango de fechas
    // =============================================

    public function resolveDateRange(string $period, ?string $from = null, ?string $to = null): array
    {
        switch ($period) {
            case 'today':
                $start = date('Y-m-d');
                $end   = date('Y-m-d');
                break;
            case 'yesterday':
                $start = date('Y-m-d', strtotime('-1 day'));
                $end   = $start;
                break;
            case 'last7':
                $start = date('Y-m-d', strtotime('-6 days'));
                $end   = date('Y-m-d');
                break;
            case 'week':
                $start = date('Y-m-d', strtotime('monday this week'));
                $end   = date('Y-m-d', strtotime('sunday this week'));
                break;
            case 'last30':
                $start = date('Y-m-d', strtotime('-29 days'));
                $end   = date('Y-m-d');
                break;
            case 'month':
                $start = date('Y-m-01');
                $end   = date('Y-m-t');
                break;
            case 'year':
                $start = date('Y-01-01');
                $end   = date('Y-12-31');
                break;
            case 'custom':
                $start = $from ?? date('Y-m-01');
                $end   = $to   ?? date('Y-m-d');
                break;
            default:
                $start = date('Y-m-01');
                $end   = date('Y-m-d');
        }
        return [$start, $end];
    }

    // =============================================
    // HELPER: Sucursales disponibles
    // =============================================

    public function getBranches(): array
    {
        try {
            $stmt = $this->db->query("SELECT id, name FROM branches ORDER BY name ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            return [];
        }
    }

    // =============================================
    // DASHBOARD GENERAL — Métricas principales (hoy)
    // =============================================

    public function getIngresosHoy(): array
    {
        $today     = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(total), 0) as total, COUNT(*) as count
             FROM sales WHERE DATE(created_at) = :today AND status != 'Anulado'"
        );
        $stmt->execute([':today' => $today]);
        $hoy = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT COALESCE(SUM(total), 0) as total FROM sales
             WHERE DATE(created_at) = :yesterday AND status != 'Anulado'"
        );
        $stmt2->execute([':yesterday' => $yesterday]);
        $ayer = $stmt2->fetch(PDO::FETCH_ASSOC);

        $totalHoy  = (float)($hoy['total'] ?? 0);
        $totalAyer = (float)($ayer['total'] ?? 0);
        $variacion = ($totalAyer > 0)
            ? round((($totalHoy - $totalAyer) / $totalAyer) * 100, 1)
            : ($totalHoy > 0 ? 100 : 0);

        return ['total' => $totalHoy, 'count' => (int)($hoy['count'] ?? 0), 'variacion' => $variacion];
    }

    public function getVentasPosHoy(): array
    {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as total
             FROM sales WHERE DATE(created_at) = :today AND status != 'Anulado'"
        );
        $stmt->execute([':today' => $today]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT COUNT(*) as count FROM sales
             WHERE DATE(created_at) = :today AND status = 'Pendiente'"
        );
        $stmt2->execute([':today' => $today]);
        $operativas = $stmt2->fetch(PDO::FETCH_ASSOC);

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $stmt3 = $this->db->prepare(
            "SELECT COUNT(*) as count FROM sales
             WHERE DATE(created_at) = :yesterday AND status != 'Anulado'"
        );
        $stmt3->execute([':yesterday' => $yesterday]);
        $ayerRow = $stmt3->fetch(PDO::FETCH_ASSOC);

        $countHoy  = (int)($row['count'] ?? 0);
        $countAyer = (int)($ayerRow['count'] ?? 0);
        $variacion = ($countAyer > 0)
            ? round((($countHoy - $countAyer) / $countAyer) * 100, 1)
            : ($countHoy > 0 ? 100 : 0);

        return [
            'count'      => $countHoy,
            'total'      => (float)($row['total'] ?? 0),
            'operativas' => (int)($operativas['count'] ?? 0),
            'variacion'  => $variacion,
        ];
    }

    public function getPedidosOnlineHoy(): array
    {
        $today     = date('Y-m-d');
        $startWeek = date('Y-m-d', strtotime('monday this week'));

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM orders
             WHERE DATE(created_at) = :today AND status != 'Cancelado'"
        );
        $stmt->execute([':today' => $today]);
        $hoy = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT COUNT(*) as count FROM orders
             WHERE DATE(created_at) >= :start AND status != 'Cancelado'"
        );
        $stmt2->execute([':start' => $startWeek]);
        $semana = $stmt2->fetch(PDO::FETCH_ASSOC);

        return ['count' => (int)($hoy['count'] ?? 0), 'semana' => (int)($semana['count'] ?? 0)];
    }

    public function getTicketPromedio(): array
    {
        $startMonth = date('Y-m-01');
        $prevStart  = date('Y-m-01', strtotime('-1 month'));
        $prevEnd    = date('Y-m-t',  strtotime('-1 month'));

        $stmt = $this->db->prepare(
            "SELECT AVG(total) as avg_ticket, COUNT(*) as count FROM sales
             WHERE DATE(created_at) >= :start AND status != 'Anulado'"
        );
        $stmt->execute([':start' => $startMonth]);
        $mes = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT AVG(total) as avg_ticket FROM sales
             WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Anulado'"
        );
        $stmt2->execute([':start' => $prevStart, ':end' => $prevEnd]);
        $prevMes = $stmt2->fetch(PDO::FETCH_ASSOC);

        $avg      = (float)($mes['avg_ticket'] ?? 0);
        $prevAvg  = (float)($prevMes['avg_ticket'] ?? 0);
        $variacion = ($prevAvg > 0)
            ? round((($avg - $prevAvg) / $prevAvg) * 100, 1)
            : ($avg > 0 ? 100 : 0);

        return ['avg' => $avg, 'count' => (int)($mes['count'] ?? 0), 'variacion' => $variacion];
    }

    // =============================================
    // DASHBOARD GENERAL — Resúmenes
    // =============================================

    public function getResumenSemanal(): array
    {
        $startWeek = date('Y-m-d', strtotime('monday this week'));
        $endWeek   = date('Y-m-d', strtotime('sunday this week'));

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as ventas, COALESCE(SUM(total), 0) as ingresos FROM sales
             WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Anulado'"
        );
        $stmt->execute([':start' => $startWeek, ':end' => $endWeek]);
        $ventas = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT COUNT(*) as pedidos FROM orders
             WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Cancelado'"
        );
        $stmt2->execute([':start' => $startWeek, ':end' => $endWeek]);
        $pedidos = $stmt2->fetch(PDO::FETCH_ASSOC);

        return [
            'ventas_pos'       => (int)($ventas['ventas'] ?? 0),
            'pedidos_online'   => (int)($pedidos['pedidos'] ?? 0),
            'ingresos_totales' => (float)($ventas['ingresos'] ?? 0),
        ];
    }

    public function getResumenMensual(): array
    {
        $startMonth = date('Y-m-01');
        $endMonth   = date('Y-m-t');

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as ventas, COALESCE(SUM(total), 0) as ingresos FROM sales
             WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Anulado'"
        );
        $stmt->execute([':start' => $startMonth, ':end' => $endMonth]);
        $ventas = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->db->prepare(
            "SELECT COUNT(*) as pedidos FROM orders
             WHERE DATE(created_at) BETWEEN :start AND :end AND status != 'Cancelado'"
        );
        $stmt2->execute([':start' => $startMonth, ':end' => $endMonth]);
        $pedidos = $stmt2->fetch(PDO::FETCH_ASSOC);

        $stmt3 = $this->db->prepare(
            "SELECT COUNT(*) as clientes FROM customers
             WHERE DATE(created_at) BETWEEN :start AND :end"
        );
        $stmt3->execute([':start' => $startMonth, ':end' => $endMonth]);
        $clientes = $stmt3->fetch(PDO::FETCH_ASSOC);

        return [
            'ventas_pos'      => (int)($ventas['ventas'] ?? 0),
            'pedidos_online'  => (int)($pedidos['pedidos'] ?? 0),
            'clientes_nuevos' => (int)($clientes['clientes'] ?? 0),
            'ingresos'        => (float)($ventas['ingresos'] ?? 0),
        ];
    }

    // =============================================
    // DASHBOARD GENERAL — Gráficos y listas
    // =============================================

    public function getTopProductosMesCount(): int
    {
        $startMonth = date('Y-m-01');
        $endMonth   = date('Y-m-t');

        $stmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT p.id)
             FROM sale_details sd
             JOIN products p ON p.id = sd.product_id
             JOIN sales s ON s.id = sd.sale_id
             WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado'"
        );
        $stmt->execute([':start' => $startMonth, ':end' => $endMonth]);
        return (int)$stmt->fetchColumn();
    }

    public function getTopProductosMes(int $limit = 5, int $offset = 0): array
    {
        $startMonth = date('Y-m-01');
        $endMonth   = date('Y-m-t');

        $stmt = $this->db->prepare(
            "SELECT p.name, p.sku,
                    SUM(sd.qty) as total_uds,
                    SUM(sd.subtotal) as total_ingresos,
                    COUNT(DISTINCT sd.sale_id) as num_ventas
             FROM sale_details sd
             JOIN products p ON p.id = sd.product_id
             JOIN sales s ON s.id = sd.sale_id
             WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado'
             GROUP BY p.id, p.name, p.sku
             ORDER BY total_uds DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':start', $startMonth);
        $stmt->bindValue(':end', $endMonth);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStockBajoCount(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM (
                SELECT p.id
                FROM products p
                JOIN product_stock ps ON ps.product_id = p.id
                JOIN branches b ON b.id = ps.branch_id
                WHERE ps.stock <= p.min_stock AND p.status = 'Activo' AND p.min_stock > 0
                GROUP BY p.id, b.id
            ) as sub"
        );
        return (int)$stmt->fetchColumn();
    }

    public function getStockBajo(int $limit = 5, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.name, p.sku, p.min_stock,
                    COALESCE(SUM(ps.stock), 0) as stock_actual,
                    b.name as sucursal
             FROM products p
             JOIN product_stock ps ON ps.product_id = p.id
             JOIN branches b ON b.id = ps.branch_id
             WHERE ps.stock <= p.min_stock AND p.status = 'Activo' AND p.min_stock > 0
             GROUP BY p.id, p.name, p.sku, p.min_stock, b.name
             ORDER BY stock_actual ASC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVentasSemana(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date    = date('Y-m-d', strtotime("-$i days"));
            $dayName = [
                'Mon' => 'Lun', 'Tue' => 'Mar', 'Wed' => 'Mié',
                'Thu' => 'Jue', 'Fri' => 'Vie', 'Sat' => 'Sáb', 'Sun' => 'Dom'
            ][date('D', strtotime($date))] ?? date('D', strtotime($date));

            $stmt = $this->db->prepare(
                "SELECT COALESCE(SUM(total), 0) as total, COUNT(*) as count
                 FROM sales WHERE DATE(created_at) = :date AND status != 'Anulado'"
            );
            $stmt->execute([':date' => $date]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            $data[] = [
                'date'  => $date,
                'label' => $dayName,
                'total' => (float)($row['total'] ?? 0),
                'count' => (int)($row['count'] ?? 0),
            ];
        }

        $maxVal = max(array_column($data, 'total'));
        foreach ($data as &$d) {
            $d['pct'] = $maxVal > 0 ? round(($d['total'] / $maxVal) * 100) : 0;
        }
        return $data;
    }

    public function getVentasPorCategoria(): array
    {
        $startMonth = date('Y-m-01');
        $endMonth   = date('Y-m-t');

        $stmt = $this->db->prepare(
            "SELECT cat.name as categoria, COALESCE(SUM(sd.subtotal), 0) as total
             FROM sale_details sd
             JOIN products p ON p.id = sd.product_id
             JOIN categories cat ON cat.id = p.category_id
             JOIN sales s ON s.id = sd.sale_id
             WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado'
             GROUP BY cat.id, cat.name
             ORDER BY total DESC LIMIT 5"
        );
        $stmt->execute([':start' => $startMonth, ':end' => $endMonth]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) return [];
        $maxVal = max(array_column($rows, 'total'));
        $colors = ['#A30D2D', '#2563eb', '#10b981', '#f59e0b', '#8b5cf6'];
        foreach ($rows as $i => &$row) {
            $row['pct']   = $maxVal > 0 ? round(($row['total'] / $maxVal) * 100) : 0;
            $row['color'] = $colors[$i] ?? '#6b7280';
        }
        return $rows;
    }

    // =============================================
    // REPORTE DE VENTAS — KPIs con rango de fechas
    // =============================================

    public function getKPIsVentas(string $start, string $end): array
    {
        $stmtPos = $this->db->prepare(
            "SELECT COUNT(*) as cnt, COALESCE(SUM(total), 0) as total FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'"
        );
        $stmtPos->execute([':s' => $start, ':e' => $end]);
        $pos = $stmtPos->fetch(PDO::FETCH_ASSOC);

        $stmtOnline = $this->db->prepare(
            "SELECT COUNT(*) as cnt, COALESCE(SUM(total), 0) as total FROM orders
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Cancelado'"
        );
        $stmtOnline->execute([':s' => $start, ':e' => $end]);
        $online = $stmtOnline->fetch(PDO::FETCH_ASSOC);

        $cntPos     = (int)($pos['cnt'] ?? 0);
        $cntOnline  = (int)($online['cnt'] ?? 0);
        $totalTrans = $cntPos + $cntOnline;
        $ingresos   = (float)($pos['total'] ?? 0) + (float)($online['total'] ?? 0);
        $days       = max(1, (int)((strtotime($end) - strtotime($start)) / 86400) + 1);

        // Mejor día
        $stmtMejor = $this->db->prepare(
            "SELECT DATE(created_at) as dia, COALESCE(SUM(total), 0) as total FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY DATE(created_at) ORDER BY total DESC LIMIT 1"
        );
        $stmtMejor->execute([':s' => $start, ':e' => $end]);
        $mejorRow = $stmtMejor->fetch(PDO::FETCH_ASSOC);

        $mejorDia = $mejorDiaTotal = '';
        if ($mejorRow) {
            $ts       = strtotime($mejorRow['dia']);
            $dias_es  = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
            $meses_es = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            $mejorDia      = $dias_es[date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $meses_es[(int)date('n', $ts)] . '.';
            $mejorDiaTotal = (float)$mejorRow['total'];
        }

        // Hora pico
        $stmtHora = $this->db->prepare(
            "SELECT HOUR(created_at) as hora, COUNT(*) as cnt FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY HOUR(created_at) ORDER BY cnt DESC LIMIT 1"
        );
        $stmtHora->execute([':s' => $start, ':e' => $end]);
        $horaRow = $stmtHora->fetch(PDO::FETCH_ASSOC);

        return [
            'total_trans'     => $totalTrans,
            'cnt_pos'         => $cntPos,
            'cnt_online'      => $cntOnline,
            'pct_pos'         => $totalTrans > 0 ? round(($cntPos    / $totalTrans) * 100, 1) : 0,
            'pct_online'      => $totalTrans > 0 ? round(($cntOnline / $totalTrans) * 100, 1) : 0,
            'ingresos'        => $ingresos,
            'promedio_diario' => round($ingresos / $days, 2),
            'mejor_dia'       => $mejorDia,
            'mejor_dia_total' => $mejorDiaTotal,
            'hora_pico'       => $horaRow ? sprintf('%02d:00', (int)$horaRow['hora']) : '—',
            'hora_pico_cnt'   => $horaRow ? (int)$horaRow['cnt'] : 0,
        ];
    }

    public function getTendenciaIngresos(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE(created_at) as dia,
                    COALESCE(SUM(total), 0) as ingresos,
                    COALESCE(AVG(total), 0) as ticket_prom,
                    COUNT(*) as cnt
             FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY DATE(created_at) ORDER BY dia ASC"
        );
        $stmt->execute([':s' => $start, ':e' => $end]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $byDay  = array_column($rows, null, 'dia');
        $data   = [];
        $cursor = strtotime($start);
        $endTs  = strtotime($end);
        while ($cursor <= $endTs) {
            $d      = date('Y-m-d', $cursor);
            $r      = $byDay[$d] ?? ['ingresos' => 0, 'ticket_prom' => 0, 'cnt' => 0];
            $data[] = [
                'date'        => $d,
                'label'       => date('j/n', $cursor),
                'ingresos'    => (float)$r['ingresos'],
                'ticket_prom' => (float)$r['ticket_prom'],
                'cnt'         => (int)$r['cnt'],
            ];
            $cursor = strtotime('+1 day', $cursor);
        }
        return $data;
    }

    public function getPosVsOnlinePorDia(string $start, string $end): array
    {
        $stmtPos = $this->db->prepare(
            "SELECT DATE(created_at) as dia, COUNT(*) as cnt FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY DATE(created_at)"
        );
        $stmtPos->execute([':s' => $start, ':e' => $end]);
        $posByDay = array_column($stmtPos->fetchAll(PDO::FETCH_ASSOC), 'cnt', 'dia');

        $stmtOnl = $this->db->prepare(
            "SELECT DATE(created_at) as dia, COUNT(*) as cnt FROM orders
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Cancelado'
             GROUP BY DATE(created_at)"
        );
        $stmtOnl->execute([':s' => $start, ':e' => $end]);
        $onlByDay = array_column($stmtOnl->fetchAll(PDO::FETCH_ASSOC), 'cnt', 'dia');

        $data   = [];
        $cursor = strtotime($start);
        $endTs  = strtotime($end);
        while ($cursor <= $endTs) {
            $d      = date('Y-m-d', $cursor);
            $data[] = ['label' => date('j/n', $cursor), 'pos' => (int)($posByDay[$d] ?? 0), 'online' => (int)($onlByDay[$d] ?? 0)];
            $cursor = strtotime('+1 day', $cursor);
        }
        return $data;
    }

    public function getMetodosPago(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(payment_method_id, 0) as metodo_id,
                    COUNT(*) as cnt, COALESCE(SUM(total), 0) as total
             FROM sales WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY payment_method_id ORDER BY total DESC"
        );
        $stmt->execute([':s' => $start, ':e' => $end]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) return [];
        $totalGlobal = array_sum(array_column($rows, 'total'));
        $colors      = ['#10b981', '#3b82f6', '#8b5cf6', '#f59e0b', '#ef4444', '#ec4899'];
        $labels      = ['Efectivo', 'Tarjeta', 'Yape/Plin', 'Transferencia', 'Otro'];
        foreach ($rows as $i => &$row) {
            $row['metodo'] = $labels[$i] ?? 'Método ' . ($i + 1);
            $row['pct']    = $totalGlobal > 0 ? round(($row['total'] / $totalGlobal) * 100, 1) : 0;
            $row['color']  = $colors[$i] ?? '#6b7280';
        }
        return $rows;
    }

    public function getIngresosPorSucursal(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.name as sucursal, COALESCE(SUM(s.total), 0) as total, COUNT(*) as cnt
             FROM sales s JOIN branches b ON b.id = s.branch_id
             WHERE DATE(s.created_at) BETWEEN :s AND :e AND s.status != 'Anulado'
             GROUP BY b.id, b.name ORDER BY total DESC"
        );
        $stmt->execute([':s' => $start, ':e' => $end]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) return [];
        $maxVal = max(array_column($rows, 'total'));
        foreach ($rows as &$row) {
            $row['pct'] = $maxVal > 0 ? round(($row['total'] / $maxVal) * 100) : 0;
        }
        return $rows;
    }

    public function getTipoComprobante(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(voucher_type, 'BOLETA') as tipo,
                    COUNT(*) as cnt, COALESCE(SUM(total), 0) as total
             FROM sales WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY voucher_type ORDER BY total DESC"
        );
        $stmt->execute([':s' => $start, ':e' => $end]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) return [];
        $totalGlobal = array_sum(array_column($rows, 'total'));
        $colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'];
        foreach ($rows as $i => &$row) {
            $row['pct']   = $totalGlobal > 0 ? round(($row['total'] / $totalGlobal) * 100, 1) : 0;
            $row['color'] = $colors[$i] ?? '#6b7280';
        }
        return $rows;
    }

    public function getSunatVsInternos(string $start, string $end): array
    {
        $stmtSunat = $this->db->prepare(
            "SELECT COUNT(*) as cnt, COALESCE(SUM(total), 0) as total FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
               AND voucher_type IN ('BOLETA','FACTURA')"
        );
        $stmtSunat->execute([':s' => $start, ':e' => $end]);
        $sunat = $stmtSunat->fetch(PDO::FETCH_ASSOC);

        $stmtInt = $this->db->prepare(
            "SELECT COUNT(*) as cnt, COALESCE(SUM(total), 0) as total FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
               AND voucher_type = 'NOTA DE VENTA'"
        );
        $stmtInt->execute([':s' => $start, ':e' => $end]);
        $internos = $stmtInt->fetch(PDO::FETCH_ASSOC);

        $totalGlobal = (float)$sunat['total'] + (float)$internos['total'];
        return [
            'sunat'      => ['cnt' => (int)$sunat['cnt'],    'total' => (float)$sunat['total'],    'pct' => $totalGlobal > 0 ? round((float)$sunat['total']    / $totalGlobal * 100, 1) : 0],
            'internos'   => ['cnt' => (int)$internos['cnt'], 'total' => (float)$internos['total'], 'pct' => $totalGlobal > 0 ? round((float)$internos['total'] / $totalGlobal * 100, 1) : 0],
            'total'      => $totalGlobal,
            'total_docs' => (int)$sunat['cnt'] + (int)$internos['cnt'],
        ];
    }

    public function getVentasPorDia(string $start, string $end, int $page = 1, int $perPage = 10): array
    {
        // Generar todos los días en el rango
        $allDays = [];
        $cursor  = strtotime($start);
        $endTs   = strtotime($end);
        while ($cursor <= $endTs) {
            $allDays[] = date('Y-m-d', $cursor);
            $cursor = strtotime('+1 day', $cursor);
        }

        // Datos POS y Online
        $stmtPos = $this->db->prepare(
            "SELECT DATE(created_at) as dia, COUNT(*) as cnt, COALESCE(SUM(total), 0) as total
             FROM sales WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY DATE(created_at)"
        );
        $stmtPos->execute([':s' => $start, ':e' => $end]);
        $posByDay = array_column($stmtPos->fetchAll(PDO::FETCH_ASSOC), null, 'dia');

        $stmtOnl = $this->db->prepare(
            "SELECT DATE(created_at) as dia, COUNT(*) as cnt, COALESCE(SUM(total), 0) as total
             FROM orders WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Cancelado'
             GROUP BY DATE(created_at)"
        );
        $stmtOnl->execute([':s' => $start, ':e' => $end]);
        $onlByDay = array_column($stmtOnl->fetchAll(PDO::FETCH_ASSOC), null, 'dia');

        $totalIngresos = 0;
        foreach ($posByDay as $r) $totalIngresos += (float)$r['total'];
        foreach ($onlByDay  as $r) $totalIngresos += (float)$r['total'];

        // Paginar (más reciente primero)
        $allDays  = array_reverse($allDays);
        $pageDays = array_slice($allDays, ($page - 1) * $perPage, $perPage);

        $meses_es = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
        $dias_es  = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

        $rows = [];
        foreach ($pageDays as $d) {
            $ts      = strtotime($d);
            $posData = $posByDay[$d] ?? ['cnt' => 0, 'total' => 0];
            $onlData = $onlByDay[$d] ?? ['cnt' => 0, 'total' => 0];
            $diaTot  = (float)$posData['total'] + (float)$onlData['total'];
            $rows[]  = [
                'fecha'       => $dias_es[date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $meses_es[(int)date('n', $ts)] . '.',
                'ventas_pos'  => (int)$posData['cnt'],
                'pedidos'     => (int)$onlData['cnt'],
                'total_trans' => (int)$posData['cnt'] + (int)$onlData['cnt'],
                'ingresos'    => $diaTot,
                'pct'         => $totalIngresos > 0 ? round(($diaTot / $totalIngresos) * 100, 1) : 0,
            ];
        }

        return [
            'rows'        => $rows,
            'total'       => count($allDays),
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil(count($allDays) / $perPage),
        ];
    }

    public function getActividadPorHora(string $start, string $end): array
    {
        $stmt = $this->db->prepare(
            "SELECT HOUR(created_at) as hora, COUNT(*) as cnt FROM sales
             WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado'
             GROUP BY HOUR(created_at)"
        );
        $stmt->execute([':s' => $start, ':e' => $end]);
        $byHour = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'cnt', 'hora');

        $data = [];
        for ($h = 0; $h < 24; $h++) {
            $data[] = ['hora' => sprintf('%02d', $h), 'cnt' => (int)($byHour[$h] ?? 0)];
        }
        $maxCnt = max(array_column($data, 'cnt'));
        foreach ($data as &$d) {
            $d['pct'] = $maxCnt > 0 ? round(($d['cnt'] / $maxCnt) * 100) : 0;
        }
        return $data;
    }

    public function getTopVendedores(string $start, string $end, int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT u.name as vendedor,
                    COUNT(s.id) as ventas,
                    COALESCE(SUM(s.total), 0) as total,
                    COALESCE(AVG(s.total), 0) as ticket_prom
             FROM sales s JOIN users u ON u.id = s.user_id
             WHERE DATE(s.created_at) BETWEEN :s AND :e AND s.status != 'Anulado'
             GROUP BY u.id, u.name ORDER BY total DESC LIMIT :lim"
        );
        $stmt->bindValue(':s',   $start);
        $stmt->bindValue(':e',   $end);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) return [];
        $maxVal = max(array_column($rows, 'total'));
        foreach ($rows as &$row) {
            $row['pct'] = $maxVal > 0 ? round(($row['total'] / $maxVal) * 100) : 0;
        }
        return $rows;
    }

    public function getDetailedTransactions(string $start, string $end, string $branch = 'all'): array
    {
        $sql = "SELECT 
                    COALESCE(s.voucher_number, s.id) as numero,
                    DATE(s.created_at) as fecha,
                    TIME(s.created_at) as hora,
                    COALESCE(b.name, 'Principal') as ubicacion,
                    COALESCE(u.name, 'Vendedor') as vendedor,
                    c.name as cliente,
                    c.document_number as documento,
                    s.payment_method_id,
                    s.total,
                    COALESCE(s.voucher_type, 'Nota') as comprobante
                FROM sales s
                LEFT JOIN branches b ON s.branch_id = b.id
                LEFT JOIN users u ON s.user_id = u.id
                LEFT JOIN customers c ON s.customer_id = c.id
                WHERE DATE(s.created_at) BETWEEN :s AND :e
                AND s.status != 'Anulado'";
                
        $params = [':s' => $start, ':e' => $end];

        if ($branch !== 'all') {
            $sql .= " AND s.branch_id = :b";
            $params[':b'] = $branch;
        }

        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $metodos = [
            1 => 'Efectivo', 
            2 => 'Tarjeta', 
            3 => 'Yape/Plin', 
            4 => 'Transferencia'
        ];

        foreach ($rows as &$r) {
            $r['subtotal'] = round($r['total'] / 1.18, 2);
            $r['igv']      = round($r['total'] - $r['subtotal'], 2);
            $r['metodo_pago'] = $metodos[$r['payment_method_id']] ?? 'Efectivo';
        }
        return $rows;
    }

    // =============================================
    // REPORTE DE PRODUCTOS (CLON)
    // =============================================

    public function getProductsKPIs($start, $end, $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND s.branch_id = :branch" : "";
        $params = [':start' => $start, ':end' => $end];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        $sql = "SELECT COALESCE(SUM(sd.qty), 0) as total_qty, COALESCE(SUM(sd.subtotal), 0) as total_revenue
                FROM sale_details sd
                JOIN sales s ON sd.sale_id = s.id
                WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado' $branchQuery";
        $stmt1 = $this->db->prepare($sql);
        $stmt1->execute($params);
        $totals = $stmt1->fetch(PDO::FETCH_ASSOC);

        $sqlStar = "SELECT p.name, COALESCE(SUM(sd.qty), 0) as qty
                    FROM sale_details sd
                    JOIN sales s ON sd.sale_id = s.id
                    JOIN products p ON sd.product_id = p.id
                    WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado' $branchQuery
                    GROUP BY p.id
                    ORDER BY qty DESC LIMIT 1";
        $stmt2 = $this->db->prepare($sqlStar);
        $stmt2->execute($params);
        $star = $stmt2->fetch(PDO::FETCH_ASSOC);

        $sqlCats = "SELECT COUNT(DISTINCT p.category_id) as active_cats
                    FROM sale_details sd
                    JOIN sales s ON sd.sale_id = s.id
                    JOIN products p ON sd.product_id = p.id
                    WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado' $branchQuery";
        $stmt3 = $this->db->prepare($sqlCats);
        $stmt3->execute($params);
        $cats = $stmt3->fetch(PDO::FETCH_ASSOC);

        return [
            'total_qty'     => (int)($totals['total_qty'] ?? 0),
            'total_revenue' => (float)($totals['total_revenue'] ?? 0),
            'star_product'  => $star ? $star['name'] : '—',
            'star_qty'      => $star ? (int)$star['qty'] : 0,
            'active_cats'   => (int)($cats['active_cats'] ?? 0),
        ];
    }

    public function getTopProductsDetailed($start, $end, $limit = 20, $branch = 'all', $category = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND s.branch_id = :branch" : "";
        $catQuery = ($category !== 'all') ? "AND p.category_id = :category" : "";
        
        $params = [':start' => $start, ':end' => $end];
        if ($branch !== 'all') { $params[':branch'] = $branch; }
        if ($category !== 'all') { $params[':category'] = $category; }

        $sql = "SELECT p.name, p.sku, c.name as category, 
                       COALESCE(SUM(sd.qty), 0) as qty, 
                       COALESCE(SUM(sd.subtotal), 0) as revenue
                FROM sale_details sd
                JOIN sales s ON sd.sale_id = s.id
                JOIN products p ON sd.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE DATE(s.created_at) BETWEEN :start AND :end 
                  AND s.status != 'Anulado' $branchQuery $catQuery
                GROUP BY p.id
                ORDER BY qty DESC LIMIT " . (int)$limit;
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $r['average'] = ($r['qty'] > 0) ? round($r['revenue'] / $r['qty'], 2) : 0;
            $r['category'] = $r['category'] ?: 'Sin Categoría';
        }
        return $rows;
    }

    public function getCategoryStats($start, $end, $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND s.branch_id = :branch" : "";
        $params = [':start' => $start, ':end' => $end];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        $sql = "SELECT c.name as category, 
                       COUNT(DISTINCT p.id) as items_count,
                       COALESCE(SUM(sd.qty), 0) as qty, 
                       COALESCE(SUM(sd.subtotal), 0) as revenue
                FROM sale_details sd
                JOIN sales s ON sd.sale_id = s.id
                JOIN products p ON sd.product_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado' $branchQuery
                GROUP BY c.id
                ORDER BY revenue DESC";
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalRevenue = 0;
        foreach ($rows as $r) {
            $totalRevenue += (float)$r['revenue'];
        }

        $colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#f43f5e', '#64748b'];
        
        $stats = [];
        foreach ($rows as $i => $r) {
            $catName = $r['category'] ?: 'Sin Categoría';
            $rev = (float)$r['revenue'];
            $pct = ($totalRevenue > 0) ? round(($rev / $totalRevenue) * 100, 1) : 0;
            $stats[] = [
                'category' => $catName,
                'qty'      => (int)$r['qty'],
                'revenue'  => $rev,
                'pct'      => $pct,
                'color'    => $colors[$i % count($colors)]
            ];
        }

        return $stats;
    }

    public function getTopProductsByQty($start, $end, $limit = 8, $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND s.branch_id = :branch" : "";
        $params = [':start' => $start, ':end' => $end];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        $sql = "SELECT p.name, COALESCE(SUM(sd.qty), 0) as qty
                FROM sale_details sd
                JOIN sales s ON sd.sale_id = s.id
                JOIN products p ON sd.product_id = p.id
                WHERE DATE(s.created_at) BETWEEN :start AND :end AND s.status != 'Anulado' $branchQuery
                GROUP BY p.id
                ORDER BY qty DESC LIMIT " . (int)$limit;
                
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $colors = ['#10b981', '#3b82f6', '#f59e0b', '#ec4899', '#8b5cf6', '#06b6d4', '#475569', '#f43f5e'];
        foreach ($rows as $i => &$r) {
            $r['color'] = $colors[$i % count($colors)];
        }
        
        return $rows;
    }

    // =============================================
    // INVENTORY REPORT METHODS
    // =============================================

    public function getInventoryKPIs(string $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND ps.branch_id = :branch" : "";
        $params = [];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        // Total unique products (Catalog)
        $stmt1 = $this->db->query("SELECT COUNT(*) FROM products WHERE status = 'Activo'");
        $totalProducts = (int)$stmt1->fetchColumn();

        // Inventory Value (Costo Total)
        $sqlValue = "SELECT COALESCE(SUM(ps.stock * p.purchase_price), 0) as total_value 
                     FROM product_stock ps 
                     JOIN products p ON ps.product_id = p.id 
                     WHERE p.status = 'Activo' $branchQuery";
        $stmt2 = $this->db->prepare($sqlValue);
        $stmt2->execute($params);
        $totalValue = (float)$stmt2->fetchColumn();

        // Low Stock Count
        $sqlLow = "SELECT COUNT(*) FROM product_stock ps 
                   JOIN products p ON ps.product_id = p.id 
                   WHERE p.status = 'Activo' AND p.min_stock > 0 AND ps.stock <= p.min_stock AND ps.stock > 0 $branchQuery";
        $stmt3 = $this->db->prepare($sqlLow);
        $stmt3->execute($params);
        $lowStock = (int)$stmt3->fetchColumn();

        // Out of Stock Count
        $sqlOut = "SELECT COUNT(*) FROM product_stock ps 
                   JOIN products p ON ps.product_id = p.id 
                   WHERE p.status = 'Activo' AND ps.stock <= 0 $branchQuery";
        $stmt4 = $this->db->prepare($sqlOut);
        $stmt4->execute($params);
        $outOfStock = (int)$stmt4->fetchColumn();

        return [
            'total_products' => $totalProducts,
            'total_value'    => $totalValue,
            'low_stock'      => $lowStock,
            'out_of_stock'   => $outOfStock
        ];
    }

    public function getInventoryDistribution(string $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND ps.branch_id = :branch" : "";
        $params = [];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        $sql = "SELECT 
                    SUM(CASE WHEN stock > min_stock THEN 1 ELSE 0 END) as healthy,
                    SUM(CASE WHEN stock <= min_stock AND stock > 0 THEN 1 ELSE 0 END) as low,
                    SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) as out_of_stock,
                    COUNT(*) as total
                FROM (
                    SELECT ps.stock, p.min_stock 
                    FROM products p 
                    JOIN product_stock ps ON ps.product_id = p.id 
                    WHERE p.status = 'Activo' $branchQuery
                ) as t";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);

        $total = (int)($res['total'] ?? 0);
        if ($total === 0) {
            return ['healthy' => 0, 'low' => 0, 'out_of_stock' => 0, 'healthy_pct' => 0];
        }

        return [
            'healthy'      => (int)$res['healthy'],
            'low'          => (int)$res['low'],
            'out_of_stock' => (int)$res['out_of_stock'],
            'healthy_pct'  => round(((int)$res['healthy'] / $total) * 100, 1)
        ];
    }

    public function getInventoryAlerts(string $branch = 'all', int $limit = 20): array
    {
        $branchQuery = ($branch !== 'all') ? "AND ps.branch_id = :branch" : "";
        $params = [];
        if ($branch !== 'all') { $params[':branch'] = $branch; }

        $sql = "SELECT p.name, p.sku, ps.stock, p.min_stock 
                FROM products p 
                JOIN product_stock ps ON ps.product_id = p.id 
                WHERE p.status = 'Activo' AND ps.stock <= p.min_stock $branchQuery
                ORDER BY ps.stock ASC 
                LIMIT " . (int)$limit;
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $r['status'] = ($r['stock'] <= 0) ? 'AGOTADO' : 'BAJO';
            $r['color']  = ($r['stock'] <= 0) ? 'rose'    : 'orange';
        }

        return $rows;
    }

    // =============================================
    // CUSTOMER REPORT METHODS
    // =============================================

    public function getCustomerKPIs(string $start, string $end): array
    {
        // Total customers (cumulative until end date)
        $stmt1 = $this->db->prepare("SELECT COUNT(*) FROM customers WHERE DATE(created_at) <= :end");
        $stmt1->execute([':end' => $end]);
        $total = (int)$stmt1->fetchColumn();

        // Verified (Active) (cumulative until end date)
        $stmt2 = $this->db->prepare("SELECT COUNT(*) FROM customers WHERE status = 'Activo' AND DATE(created_at) <= :end");
        $stmt2->execute([':end' => $end]);
        $active = (int)$stmt2->fetchColumn();

        // Newsletter (with email) (cumulative until end date)
        $stmt3 = $this->db->prepare("SELECT COUNT(*) FROM customers WHERE email IS NOT NULL AND email != '' AND DATE(created_at) <= :end");
        $stmt3->execute([':end' => $end]);
        $withEmail = (int)$stmt3->fetchColumn();

        // New in range
        $stmt4 = $this->db->prepare("SELECT COUNT(*) FROM customers WHERE DATE(created_at) BETWEEN :start AND :end");
        $stmt4->execute([':start' => $start, ':end' => $end]);
        $newInRange = (int)$stmt4->fetchColumn();

        return [
            'total'          => $total,
            'active'         => $active,
            'active_pct'     => $total > 0 ? round(($active / $total) * 100) : 0,
            'with_email'     => $withEmail,
            'new_this_month' => $newInRange
        ];
    }

    public function getTopCustomersCount(string $start, string $end): int
    {
        $sql = "SELECT COUNT(DISTINCT c.id) 
                FROM customers c
                INNER JOIN sales s ON c.id = s.customer_id 
                WHERE s.status != 'Anulado' 
                AND DATE(s.created_at) BETWEEN :start AND :end";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':start' => $start, ':end' => $end]);
        return (int)$stmt->fetchColumn();
    }

    public function getTopCustomers(string $start, string $end, int $limit = 10, int $offset = 0): array
    {
        $sql = "SELECT c.id, c.name, c.phone, c.document_number,
                       COUNT(s.id) as purchases,
                       COALESCE(SUM(s.total), 0) as total_spent
                FROM customers c
                LEFT JOIN sales s ON c.id = s.customer_id 
                    AND s.status != 'Anulado' 
                    AND DATE(s.created_at) BETWEEN :start AND :end
                GROUP BY c.id, c.name, c.phone, c.document_number
                ORDER BY total_spent DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':start',  $start);
        $stmt->bindValue(':end',    $end);
        $stmt->bindValue(':limit',  $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =============================================
    // CASH FLOW REPORT METHODS (CLONE)
    // =============================================

    public function getKPIsFlujoCaja(string $start, string $end, string $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND branch_id = :branch" : "";
        $params = [':s' => $start, ':e' => $end];
        if ($branch !== 'all') $params[':branch'] = $branch;

        // 1. Total Ingresos (Sales + Orders)
        $stmtIng = $this->db->prepare("
            SELECT COALESCE(SUM(total), 0) FROM (
                SELECT total FROM sales WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado' $branchQuery
                UNION ALL
                SELECT total FROM orders WHERE DATE(created_at) BETWEEN :s AND :e AND status NOT IN ('Cancelado') $branchQuery
            ) AS t
        ");
        $stmtIng->execute($params);
        $totalIngresos = (float)$stmtIng->fetchColumn();

        // 2. Total Egresos (Purchases + Expenses)
        $stmtEgr = $this->db->prepare("
            SELECT COALESCE(SUM(total), 0) FROM (
                SELECT total FROM purchases WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado' $branchQuery
                UNION ALL
                SELECT amount as total FROM expenses WHERE DATE(date) BETWEEN :s AND :e $branchQuery
            ) AS t
        ");
        $stmtEgr->execute($params);
        $totalEgresos = (float)$stmtEgr->fetchColumn();

        $saldoNeto = $totalIngresos - $totalEgresos;
        $days      = max(1, (int)((strtotime($end) - strtotime($start)) / 86400) + 1);

        // Balance de Días (Positivos vs Negativos)
        // Necesitamos agrupar por día para ver el saldo diario
        $daily = $this->getDailyDataInternal($start, $end, $branch);
        $posDays = 0; $negDays = 0;
        foreach($daily as $d) {
            if ($d['neto'] > 0) $posDays++;
            elseif ($d['neto'] < 0) $negDays++;
        }

        // Mejor y Peor Día
        $sorted = $daily;
        usort($sorted, fn($a, $b) => $b['neto'] <=> $a['neto']);
        $mejor = !empty($sorted) ? $sorted[0] : null;
        $peor  = !empty($sorted) ? end($sorted) : null;

        return [
            'total_ingresos'  => $totalIngresos,
            'total_egresos'   => $totalEgresos,
            'saldo_neto'      => $saldoNeto,
            'avg_ingresos'    => $totalIngresos / $days,
            'avg_egresos'     => $totalEgresos / $days,
            'pos_days'        => $posDays,
            'neg_days'        => $negDays,
            'mejor_dia'       => $mejor ? $this->formatDateEs($mejor['date']) : '—',
            'mejor_dia_val'   => $mejor ? $mejor['neto'] : 0,
            'peor_dia'        => $peor ? $this->formatDateEs($peor['date']) : '—',
            'peor_dia_val'    => $peor ? $peor['neto'] : 0,
        ];
    }

    public function getFlujoCajaDiario(string $start, string $end, string $branch = 'all'): array
    {
        $daily = $this->getDailyDataInternal($start, $end, $branch);
        
        // Saldo Inicial (acumulado antes de la fecha de inicio)
        $saldoAcumulado = $this->getSaldoInicial($start, $branch);
        
        $rows = [];
        foreach ($daily as $d) {
            $saldoAcumulado += $d['neto'];
            $rows[] = array_merge($d, [
                'label'     => $this->formatDateEsShort($d['date']),
                'acumulado' => $saldoAcumulado
            ]);
        }
        
        return array_reverse($rows); // Más reciente primero para la tabla
    }

    private function getDailyDataInternal(string $start, string $end, string $branch = 'all'): array
    {
        $branchQuery = ($branch !== 'all') ? "AND branch_id = :branch" : "";
        $params = [':s' => $start, ':e' => $end];
        if ($branch !== 'all') $params[':branch'] = $branch;

        // Obtener Ingresos POS
        $stmtPos = $this->db->prepare("SELECT DATE(created_at) as d, SUM(total) as t FROM sales WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado' $branchQuery GROUP BY d");
        $stmtPos->execute($params);
        $pos = array_column($stmtPos->fetchAll(PDO::FETCH_ASSOC), 't', 'd');

        // Obtener Pedidos
        $stmtOrd = $this->db->prepare("SELECT DATE(created_at) as d, SUM(total) as t FROM orders WHERE DATE(created_at) BETWEEN :s AND :e AND status NOT IN ('Cancelado') $branchQuery GROUP BY d");
        $stmtOrd->execute($params);
        $ord = array_column($stmtOrd->fetchAll(PDO::FETCH_ASSOC), 't', 'd');

        // Obtener Compras
        $stmtCom = $this->db->prepare("SELECT DATE(created_at) as d, SUM(total) as t FROM purchases WHERE DATE(created_at) BETWEEN :s AND :e AND status != 'Anulado' $branchQuery GROUP BY d");
        $stmtCom->execute($params);
        $com = array_column($stmtCom->fetchAll(PDO::FETCH_ASSOC), 't', 'd');

        // Obtener Gastos
        $stmtExp = $this->db->prepare("SELECT DATE(date) as d, SUM(amount) as t FROM expenses WHERE DATE(date) BETWEEN :s AND :e $branchQuery GROUP BY d");
        $stmtExp->execute($params);
        $exp = array_column($stmtExp->fetchAll(PDO::FETCH_ASSOC), 't', 'd');

        $data = [];
        $cursor = strtotime($start);
        $endTs  = strtotime($end);
        while ($cursor <= $endTs) {
            $d = date('Y-m-d', $cursor);
            $vPos = (float)($pos[$d] ?? 0);
            $vOrd = (float)($ord[$d] ?? 0);
            $vCom = (float)($com[$d] ?? 0);
            $vExp = (float)($exp[$d] ?? 0);
            
            $ingresos = $vPos + $vOrd;
            $egresos  = $vCom + $vExp;
            
            $data[] = [
                'date'     => $d,
                'pos'      => $vPos,
                'pedidos'  => $vOrd,
                'ingresos' => $ingresos,
                'compras'  => $vCom,
                'gastos'   => $vExp,
                'egresos'  => $egresos,
                'neto'     => $ingresos - $egresos
            ];
            $cursor = strtotime('+1 day', $cursor);
        }
        return $data;
    }

    private function getSaldoInicial(string $start, string $branch = 'all'): float
    {
        $branchQuery = ($branch !== 'all') ? "AND branch_id = :branch" : "";
        $params = [':s' => $start];
        if ($branch !== 'all') $params[':branch'] = $branch;

        $stmtIng = $this->db->prepare("
            SELECT COALESCE(SUM(total), 0) FROM (
                SELECT total FROM sales WHERE DATE(created_at) < :s AND status != 'Anulado' $branchQuery
                UNION ALL
                SELECT total FROM orders WHERE DATE(created_at) < :s AND status NOT IN ('Cancelado') $branchQuery
            ) AS t
        ");
        $stmtIng->execute($params);
        $ing = (float)$stmtIng->fetchColumn();

        $stmtEgr = $this->db->prepare("
            SELECT COALESCE(SUM(total), 0) FROM (
                SELECT total FROM purchases WHERE DATE(created_at) < :s AND status != 'Anulado' $branchQuery
                UNION ALL
                SELECT amount as total FROM expenses WHERE DATE(date) < :s $branchQuery
            ) AS t
        ");
        $stmtEgr->execute($params);
        $egr = (float)$stmtEgr->fetchColumn();

        return $ing - $egr;
    }

    private function formatDateEs(string $date): string
    {
        if (!$date) return '—';
        $ts = strtotime($date);
        $dias = ['dom', 'lun', 'mar', 'mie', 'jue', 'vie', 'sab'];
        $meses = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
        return $dias[date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $meses[(int)date('n', $ts)] . '.';
    }

    private function formatDateEsShort(string $date): string
    {
        return date('j/n', strtotime($date));
    }
}
