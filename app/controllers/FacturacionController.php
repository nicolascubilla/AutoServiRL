<?php

require_once
    'app/models/FacturacionConfig.php';
require_once 'app/models/ClienteRuc.php';
require_once 'app/models/Factura.php';



class FacturacionController
{
    private $model;
    private $clienteRucModel;
    private $facturaModel;



    public function __construct($pdo)
    {
        $this->model =
            new FacturacionConfig($pdo);
        $this->clienteRucModel =
            new ClienteRuc();
        $this->facturaModel =
            new Factura($pdo);
    }


    /**
     * Mostrar configuración de facturación
     */
    public function index()
    {
        return $this->model->obtener();
    }


    /**
     * Actualizar configuración
     */
    public function actualizar($datos)
    {
        $config_id =
            (int) (
                $datos['config_id'] ?? 0
            );


        if ($config_id <= 0) {

            $_SESSION['error'] =
                'Configuración no válida.';

            header(
                'Location: index.php?page=facturacion_config'
            );

            exit;
        }


        $resultado =
            $this->model->actualizar(
                $config_id,
                $datos
            );


        if ($resultado) {

            $_SESSION['success'] =
                'Configuración de facturación actualizada correctamente.';
        } else {

            $_SESSION['error'] =
                'No fue posible actualizar la configuración.';
        }


        header(
            'Location: index.php?page=facturacion_config'
        );

        exit;
    }

    /**
     * Buscar datos de un contribuyente
     * mediante el RUC
     */
    public function buscarRuc()
    {
        // ==========================================
        // OBTENER RUC
        // ==========================================

        $ruc =
            trim(
                $_GET['ruc'] ?? ''
            );


        // ==========================================
        // VALIDAR
        // ==========================================

        if ($ruc === '') {

            header(
                'Content-Type: application/json'
            );

            echo json_encode([
                'success' => false,
                'mensaje' =>
                'Debe ingresar un RUC.'
            ]);

            exit;
        }


        // ==========================================
        // CONSULTAR API
        // ==========================================

        $resultado =
            $this->clienteRucModel
            ->buscarPorRuc($ruc);


        // ==========================================
        // DEVOLVER JSON
        // ==========================================

        header(
            'Content-Type: application/json'
        );

        echo json_encode(
            $resultado
        );

        exit;
    }
    /**
     * Preparar una venta para facturación
     */
    public function facturarVenta($venta_id)
    {
        $venta_id =
            (int) $venta_id;


        if ($venta_id <= 0) {

            return [
                'error' =>
                'Venta inválida.'
            ];
        }


        // ==========================================
        // OBTENER VENTA
        // ==========================================

        $venta =
            $this->facturaModel
            ->obtenerVentaParaFacturar(
                $venta_id
            );


        if (!$venta) {

            return [
                'error' =>
                'No se encontró la venta solicitada.'
            ];
        }


        // ==========================================
        // OBTENER DETALLE
        // ==========================================

        $detalle =
            $this->facturaModel
            ->obtenerDetalleVenta(
                $venta_id
            );


        if (!$detalle) {

            return [
                'error' =>
                'La venta no tiene productos registrados.'
            ];
        }
        // ==========================================
        // CALCULAR IMPORTES DE FACTURACIÓN
        // ==========================================

        $calculos =
            $this->calcularTotalesFactura(
                $detalle
            );


        // ==========================================
        // OBTENER CONFIGURACIÓN
        // ==========================================

        $configuracion =
            $this->model->obtener();
        // ==========================================
        // CALCULAR TOTALES DE IVA
        // ==========================================

        $totales =
            $this->facturaModel
            ->calcularTotalesFactura(
                $detalle
            );


        return [
            'venta' =>
            $venta,

            'detalle' =>
            $detalle,

            'configuracion' =>
            $configuracion,

            'totales' =>
            [
                'total_exenta' =>
                $calculos['total_exenta'],

                'total_gravada_5' =>
                $calculos['total_gravada_5'],

                'total_gravada_10' =>
                $calculos['total_gravada_10'],

                'total_iva_5' =>
                $calculos['total_iva_5'],

                'total_iva_10' =>
                $calculos['total_iva_10'],

                'total_iva' =>
                $calculos['total_iva'],

                'total' =>
                $calculos['total']
            ]
        ];
    }
    /**
     * Calcular importes de facturación
     * según la tasa de IVA de cada producto.
     */
    private function calcularTotalesFactura(
        $detalle
    ) {
        $totalExenta = 0;
        $totalGravada5 = 0;
        $totalGravada10 = 0;

        $totalIva5 = 0;
        $totalIva10 = 0;

        $detalleCalculado = [];

        foreach ($detalle as $item) {

            $subtotal =
                (int) $item['subtotal'];

            $tasaIva =
                $item['tasa_iva'];

            $exenta = 0;
            $gravada5 = 0;
            $gravada10 = 0;

            /*
         * ==============================
         * PRODUCTO EXENTO
         * ==============================
         */
            if ($tasaIva === 'E') {

                $exenta = $subtotal;

                $totalExenta +=
                    $exenta;
            }

            /*
         * ==============================
         * IVA 5%
         * ==============================
         */ elseif ($tasaIva === '5') {

                $gravada5 = $subtotal;

                /*
             * El precio ya incluye IVA.
             *
             * IVA 5% = Gravada / 21
             */
                $iva5 =
                    (int) round(
                        $gravada5 / 21
                    );

                $totalGravada5 +=
                    $gravada5;

                $totalIva5 +=
                    $iva5;
            }

            /*
         * ==============================
         * IVA 10%
         * ==============================
         */ elseif ($tasaIva === '10') {

                $gravada10 = $subtotal;

                /*
             * El precio ya incluye IVA.
             *
             * IVA 10% = Gravada / 11
             */
                $iva10 =
                    (int) round(
                        $gravada10 / 11
                    );

                $totalGravada10 +=
                    $gravada10;

                $totalIva10 +=
                    $iva10;
            }

            /*
         * ==============================
         * AGREGAR IMPORTES CALCULADOS
         * ==============================
         */
            $item['exenta'] =
                $exenta;

            $item['gravada_5'] =
                $gravada5;

            $item['gravada_10'] =
                $gravada10;

            $detalleCalculado[] =
                $item;
        }

        /*
     * ==============================
     * TOTAL GENERAL
     * ==============================
     */
        $total =
            $totalExenta +
            $totalGravada5 +
            $totalGravada10;

        /*
     * ==============================
     * TOTAL IVA
     * ==============================
     */
        $totalIva =
            $totalIva5 +
            $totalIva10;

        return [
            'detalle' =>
            $detalleCalculado,

            'total_exenta' =>
            $totalExenta,

            'total_gravada_5' =>
            $totalGravada5,

            'total_gravada_10' =>
            $totalGravada10,

            'total_iva_5' =>
            $totalIva5,

            'total_iva_10' =>
            $totalIva10,

            'total_iva' =>
            $totalIva,

            'total' =>
            $total
        ];
    }
    /**
     * Emitir factura
     */
    public function emitirFactura()
    {
        header(
            'Content-Type: application/json'
        );

        try {

            /* ======================================
           OBTENER JSON
        ======================================= */

            $input =
                json_decode(
                    file_get_contents(
                        'php://input'
                    ),
                    true
                );

            /* ======================================
           DATOS
        ======================================= */

            $venta_id =
                (int) (
                    $input['venta_id'] ?? 0
                );

            $cliente_documento =
                trim(
                    $input['cliente_documento'] ?? ''
                );

            $cliente_nombre =
                trim(
                    $input['cliente_nombre'] ?? ''
                );

            /* ======================================
           VALIDACIONES
        ======================================= */

            if ($venta_id <= 0) {

                throw new Exception(
                    'La venta indicada no es válida.'
                );
            }

            if ($cliente_documento === '') {

                throw new Exception(
                    'Debe ingresar el RUC o documento del cliente.'
                );
            }

            if ($cliente_nombre === '') {

                throw new Exception(
                    'Debe ingresar el nombre o razón social.'
                );
            }

            /* ======================================
   OBTENER CONFIGURACIÓN
====================================== */

            $configuracion =
                $this->model->obtener();

            if (!$configuracion) {

                throw new Exception(
                    'No existe una configuración de facturación.'
                );
            }

            /* ======================================
   GUARDAR FACTURA
====================================== */

            $resultado =
                $this->facturaModel
                ->guardarFactura(
                    [
                        'venta_id' =>
                        $venta_id,

                        'cliente_documento' =>
                        $cliente_documento,

                        'cliente_nombre' =>
                        $cliente_nombre
                    ],

                    $configuracion
                );

            /* ======================================
   RESPUESTA
====================================== */

            echo json_encode(
                $resultado
            );

            /* ======================================
           RESPUESTA TEMPORAL
        ======================================= */
        } catch (Exception $e) {

            http_response_code(400);

            echo json_encode([
                'success' => false,

                'mensaje' =>
                $e->getMessage()
            ]);
        }

        exit;
    }
    /**
     * Obtener una factura completa
     * para visualizarla.
     */
    public function verFactura(
        $factura_id
    ) {
        $factura_id =
            (int) $factura_id;

        /* ======================================
       VALIDAR ID
    ======================================= */

        if ($factura_id <= 0) {

            return [
                'error' =>
                'Factura inválida.'
            ];
        }

        /* ======================================
       OBTENER CABECERA
    ======================================= */

        $factura =
            $this->facturaModel
            ->obtenerFactura(
                $factura_id
            );

        if (!$factura) {

            return [
                'error' =>
                'No se encontró la factura solicitada.'
            ];
        }

        /* ======================================
       OBTENER DETALLE
    ======================================= */

        $detalle =
            $this->facturaModel
            ->obtenerDetalleFactura(
                $factura_id
            );

        $configuracion =
            $this->model->obtener();

        /* ======================================
       RETORNAR DATOS
    ======================================= */

        return [
            'factura' =>
            $factura,

            'detalle' =>
            $detalle,

            'configuracion' =>
            $configuracion
        ];
    }
    /**
     * Preparar datos de una factura
     * para su impresión
     */
    public function imprimirFactura(
        $factura_id
    ) {

        $factura_id =
            (int) $factura_id;

        if ($factura_id <= 0) {

            return [
                'error' =>
                'Factura inválida.'
            ];
        }

        // ==========================================
        // OBTENER FACTURA
        // ==========================================

        $factura =
            $this->facturaModel
            ->obtenerFactura(
                $factura_id
            );

        if (!$factura) {

            return [
                'error' =>
                'No se encontró la factura solicitada.'
            ];
        }

        // ==========================================
        // OBTENER DETALLE
        // ==========================================

        $detalle =
            $this->facturaModel
            ->obtenerDetalleFactura(
                $factura_id
            );

        // ==========================================
        // OBTENER CONFIGURACIÓN DEL NEGOCIO
        // ==========================================

        $configuracion =
            $this->model->obtener();

        if (!$configuracion) {

            return [
                'error' =>
                'No existe una configuración de facturación.'
            ];
        }

        // ==========================================
        // RETORNAR DATOS
        // ==========================================

        return [

            'factura' =>
            $factura,

            'detalle' =>
            $detalle,

            'configuracion' =>
            $configuracion
        ];
    }
    /**
     * Listar facturas emitidas
     * para el historial.
     */
    public function listarFacturas()
    {
        return $this->facturaModel
            ->listar();
    }
}
