<?php

namespace app\Models;

use app\Core\Model;
use PDO;

class Caja extends Model
{
    /**
     * Obtiene todas las cajas activas de una sucursal
     */
    public function getCajasByBranch($branchId)
    {
        $stmt = $this->db->prepare("SELECT * FROM cajas WHERE branch_id = ? AND estado = 'Activo'");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene una caja específica por su ID
     */
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM cajas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todas las cajas de una sucursal (activas e inactivas)
     */
    public function getAllCajasByBranch($branchId)
    {
        $stmt = $this->db->prepare("SELECT * FROM cajas WHERE branch_id = ?");
        $stmt->execute([$branchId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crea una nueva terminal de caja
     */
    public function createCaja($nombre, $branchId)
    {
        $stmt = $this->db->prepare("INSERT INTO cajas (nombre, branch_id, estado) VALUES (?, ?, 'Activo')");
        return $stmt->execute([$nombre, $branchId]);
    }

    /**
     * Actualiza una terminal de caja
     */
    public function updateCaja($id, $nombre, $estado)
    {
        $stmt = $this->db->prepare("UPDATE cajas SET nombre = ?, estado = ? WHERE id = ?");
        return $stmt->execute([$nombre, $estado, $id]);
    }

    /**
     * Elimina (o desactiva) una terminal de caja
     */
    public function deleteCaja($id)
    {
        // Por seguridad, solemos desactivar en lugar de borrar si hay historial
        $stmt = $this->db->prepare("UPDATE cajas SET estado = 'Inactivo' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Verifica si un usuario tiene una sesión de caja abierta (opcionalmente en una caja específica)
     */
    public function getSesionAbierta($userId, $cajaId = null)
    {
        $query = "
            SELECT s.*, c.nombre as caja_nombre 
            FROM caja_sesiones s
            JOIN cajas c ON s.caja_id = c.id
            WHERE s.user_id = ? AND s.estado_abierta = 1
        ";
        
        $params = [$userId];
        if ($cajaId !== null) {
            $query .= " AND s.caja_id = ?";
            $params[] = $cajaId;
        }

        $query .= " ORDER BY s.fecha_apertura DESC LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Abre una nueva sesión de caja
     */
    public function abrirCaja($cajaId, $userId, $monto)
    {
        $stmt = $this->db->prepare("
            INSERT INTO caja_sesiones (caja_id, user_id, monto_apertura, fecha_apertura, estado_abierta)
            VALUES (?, ?, ?, NOW(), 1)
        ");
        return $stmt->execute([$cajaId, $userId, $monto]);
    }

    /**
     * Cierra una sesión de caja con arqueo ciego
     */
    public function cerrarCaja($sesionId, $montoFisico, $notas = '')
    {
        $saldoSoftware = $this->getSaldoActual($sesionId);
        $diferencia = $montoFisico - $saldoSoftware;

        $stmt = $this->db->prepare("
            UPDATE caja_sesiones 
            SET monto_cierre_software = ?, 
                monto_cierre_fisico = ?, 
                diferencia = ?, 
                fecha_cierre = NOW(), 
                estado_abierta = 0,
                notas = ?
            WHERE id = ?
        ");
        return $stmt->execute([$saldoSoftware, $montoFisico, $diferencia, $notas, $sesionId]);
    }

    /**
     * Registra un movimiento en la sesión actual
     */
    public function registrarMovimiento($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO caja_movimientos (sesion_id, tipo, monto, metodo_pago, concepto, referencia_venta_id)
            VALUES (:sesion_id, :tipo, :monto, :metodo_pago, :concepto, :referencia_venta_id)
        ");
        return $stmt->execute([
            ':sesion_id' => $data['sesion_id'],
            ':tipo' => $data['tipo'], // 'Ingreso' or 'Egreso'
            ':monto' => $data['monto'],
            ':metodo_pago' => $data['metodo_pago'] ?? 'Efectivo',
            ':concepto' => $data['concepto'],
            ':referencia_venta_id' => $data['referencia_venta_id'] ?? null
        ]);
    }

    /**
     * Calcula el saldo actual de una sesión
     */
    public function getSaldoActual($sesionId)
    {
        // Monto apertura
        $stmt = $this->db->prepare("SELECT monto_apertura FROM caja_sesiones WHERE id = ?");
        $stmt->execute([$sesionId]);
        $apertura = (float)$stmt->fetchColumn();

        // Ingresos en efectivo (único que afecta saldo físico usualmente, pero sumaremos todos por ahora)
        $stmt = $this->db->prepare("
            SELECT SUM(monto) FROM caja_movimientos 
            WHERE sesion_id = ? AND tipo = 'Ingreso' AND metodo_pago = 'Efectivo'
        ");
        $stmt->execute([$sesionId]);
        $ingresos = (float)$stmt->fetchColumn();

        // Egresos en efectivo
        $stmt = $this->db->prepare("
            SELECT SUM(monto) FROM caja_movimientos 
            WHERE sesion_id = ? AND tipo = 'Egreso' AND metodo_pago = 'Efectivo'
        ");
        $stmt->execute([$sesionId]);
        $egresos = (float)$stmt->fetchColumn();

        return $apertura + $ingresos - $egresos;
    }

    /**
     * Obtiene el resumen de movimientos por método de pago para el reporte
     */
    public function getResumenMetodosPago($sesionId)
    {
        $stmt = $this->db->prepare("
            SELECT metodo_pago, tipo, SUM(monto) as total
            FROM caja_movimientos
            WHERE sesion_id = ?
            GROUP BY metodo_pago, tipo
        ");
        $stmt->execute([$sesionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene los últimos movimientos de una sesión con paginación
     */
    public function getMovimientosRecientes($sesionId, $limit = 20, $offset = 0)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM caja_movimientos 
            WHERE sesion_id = ? 
            ORDER BY fecha DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, (int)$sesionId, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(3, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cuenta el total de movimientos de una sesión
     */
    public function countMovimientos($sesionId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM caja_movimientos WHERE sesion_id = ?");
        $stmt->execute([$sesionId]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Cierra la sesión activa de un usuario en una caja específica (o cualquier caja)
     * Utiliza el saldo de software actual como monto físico para un cierre neutro.
     */
    public function cerrarSesionActiva($userId, $cajaId = null)
    {
        $sesion = $this->getSesionAbierta($userId, $cajaId);
        if ($sesion) {
            $saldoSoftware = $this->getSaldoActual($sesion['id']);
            return $this->cerrarCaja($sesion['id'], $saldoSoftware, 'Cierre automático por cambio de terminal');
        }
        return true;
    }
}
