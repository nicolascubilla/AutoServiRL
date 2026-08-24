<?php

require_once 'app/models/Ticket.php';

class TicketController
{
    private $model;

    public function __construct($pdo)
    {
        $this->model = new Ticket($pdo);
    }


    public function mostrar($venta_id)
    {
        if (empty($venta_id)) {

            header("Location: index.php?page=ventas");
            exit;
        }

        $venta = $this->model->obtenerVenta($venta_id);

        if (!$venta) {

            $_SESSION['error'] =
                "No se encontró la venta solicitada.";

            header("Location: index.php?page=ventas");
            exit;
        }

        $detalle =
            $this->model->obtenerDetalle($venta_id);

        return [
            'venta' => $venta,
            'detalle' => $detalle
        ];
    }
}