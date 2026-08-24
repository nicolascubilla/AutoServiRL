<?php

class Ticket
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    public function obtenerVenta($venta_id)
    {
        $sql = "
            SELECT
                v.venta_id,
                v.fecha_venta,
                v.total,
                v.estado,

                u.nombre_completo AS cajero,

                vp.forma_pago,
                vp.monto AS monto_pagado

            FROM ventas v

            INNER JOIN usuarios u
                ON u.id_usuario = v.usuario_id

            LEFT JOIN venta_pagos vp
                ON vp.venta_id = v.venta_id

            WHERE v.venta_id = :venta_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':venta_id' => $venta_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function obtenerDetalle($venta_id)
    {
        $sql = "
            SELECT
                vd.venta_detalle_id,
                vd.pro_cod,
                p.descripcion,
                vd.cantidad,
                vd.precio_unitario,
                vd.subtotal

            FROM venta_detalle vd

            INNER JOIN productos p
                ON p.pro_cod = vd.pro_cod

            WHERE vd.venta_id = :venta_id

            ORDER BY vd.venta_detalle_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':venta_id' => $venta_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}