<?php

class DashboardController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        $usuario_id = $_SESSION['user_id'];

        return [
            'ventas_hoy'        => $this->ventasDelDia(),
            'cantidad_ventas'   => $this->cantidadVentas(),
            'estado_caja'       => $this->estadoCaja($usuario_id),
            'productos_total'   => $this->totalProductos(),
            'mejor_venta'       => $this->mejorVenta(),
        ];
    }

    private function ventasDelDia()
    {
        $sql = "
            SELECT COALESCE(SUM(total), 0) AS total
            FROM ventas
            WHERE DATE(fecha_venta) = CURRENT_DATE
              AND estado = 'P'
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function cantidadVentas()
    {
        $sql = "
            SELECT COUNT(*) AS cantidad
            FROM ventas
            WHERE DATE(fecha_venta) = CURRENT_DATE
              AND estado = 'P'
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function estadoCaja($usuario_id)
    {
        $sql = "
            SELECT
                caja_id,
                estado,
                monto_inicial,
                fecha_apertura
            FROM cajas
            WHERE usuario_apertura_id = :usuario_id
              AND estado = 'A'
            ORDER BY caja_id DESC
            LIMIT 1
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':usuario_id' => $usuario_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function totalProductos()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM productos
            WHERE activo = 'S'
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function mejorVenta()
    {
        $sql = "
            SELECT
                v.total,
                v.fecha_venta
            FROM ventas v
            WHERE DATE(v.fecha_venta) = CURRENT_DATE
              AND v.estado = 'P'
            ORDER BY v.total DESC
            LIMIT 1
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
