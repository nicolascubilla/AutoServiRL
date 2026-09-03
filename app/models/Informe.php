<?php

class Informe
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Resumen general de ventas en un rango.
     *
     * Devuelve cantidad, total y desglose
     * por forma de pago.
     */
    public function resumenVentas($desde, $hasta)
    {
        $sql = "
            SELECT
                COUNT(v.venta_id) AS cantidad,
                COALESCE(SUM(v.total), 0) AS total,
                COALESCE(SUM(
                    CASE WHEN vp.forma_pago = 'E'
                         THEN vp.monto ELSE 0 END
                ), 0) AS efectivo,
                COALESCE(SUM(
                    CASE WHEN vp.forma_pago = 'T'
                         THEN vp.monto ELSE 0 END
                ), 0) AS transferencia
            FROM ventas v
            LEFT JOIN venta_pagos vp
                ON vp.venta_id = v.venta_id
            WHERE v.fecha_venta::date
                BETWEEN :desde AND :hasta
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':desde' => $desde,
            ':hasta' => $hasta
        ]);

        $r = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'cantidad' => (int) $r['cantidad'],
            'total' => (int) $r['total'],
            'efectivo' => (int) $r['efectivo'],
            'transferencia' => (int) $r['transferencia']
        ];
    }

    /**
     * Ventas agrupadas por día.
     */
    public function ventasPorDia($desde, $hasta)
    {
        $sql = "
            SELECT
                v.fecha_venta::date AS fecha,
                COUNT(v.venta_id) AS cantidad,
                COALESCE(SUM(v.total), 0) AS total
            FROM ventas v
            WHERE v.fecha_venta::date
                BETWEEN :desde AND :hasta
            GROUP BY v.fecha_venta::date
            ORDER BY v.fecha_venta::date ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':desde' => $desde,
            ':hasta' => $hasta
        ]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    /**
     * Resumen de facturación en un rango.
     */
    public function resumenFacturacion($desde, $hasta)
    {
        $sql = "
            SELECT
                COUNT(f.factura_id) AS cantidad,
                COALESCE(SUM(f.total), 0) AS total,
                COALESCE(SUM(f.total_iva), 0) AS total_iva,
                COALESCE(SUM(f.total_exenta), 0) AS total_exenta
            FROM facturas f
            WHERE f.estado = 'A'
              AND f.fecha_emision::date
                BETWEEN :desde AND :hasta
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':desde' => $desde,
            ':hasta' => $hasta
        ]);

        $r = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'cantidad' => (int) $r['cantidad'],
            'total' => (int) $r['total'],
            'total_iva' => (int) $r['total_iva'],
            'total_exenta' => (int) $r['total_exenta']
        ];
    }

    /**
     * Productos más vendidos en un rango.
     */
    public function topProductos($desde, $hasta, $limite = 10)
    {
        $sql = "
            SELECT
                p.pro_cod,
                p.descripcion,
                COALESCE(SUM(vd.cantidad), 0) AS cantidad,
                COALESCE(SUM(vd.subtotal), 0) AS total
            FROM venta_detalle vd

            INNER JOIN ventas v
                ON v.venta_id = vd.venta_id

            INNER JOIN productos p
                ON p.pro_cod = vd.pro_cod

            WHERE v.fecha_venta::date
                BETWEEN :desde AND :hasta

            GROUP BY p.pro_cod, p.descripcion
            ORDER BY cantidad DESC
            LIMIT :limite
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':desde', $desde);
        $stmt->bindValue(':hasta', $hasta);
        $stmt->bindValue(
            ':limite',
            (int) $limite,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}
