<?php

require_once 'app/models/Informe.php';

class InformeController
{
    private $model;
    private $pdo;

    public function __construct($pdo)
    {
        $this->model = new Informe($pdo);
        $this->pdo = $pdo;
    }

    /**
     * Calcular todos los reportes
     * del módulo de informes.
     *
     * Acepta un rango de fechas (GET desde/hasta)
     * y si no se envía, usa el mes actual.
     */
    public function index()
    {
        /*
         * ======================================
         * VALIDAR RANGO DE FECHAS
         * ======================================
         */
        $fechaDesde =
            trim($_GET['desde'] ?? '');
        $fechaHasta =
            trim($_GET['hasta'] ?? '');

        if (!self::esFechaValida($fechaDesde)) {
            $fechaDesde =
                date('Y-m-01');
        }

        if (!self::esFechaValida($fechaHasta)) {
            $fechaHasta =
                date('Y-m-d');
        }

        /*
         * Si desde es mayor que hasta,
         * intercambiar para evitar vacíos.
         */
        if ($fechaDesde > $fechaHasta) {
            $tmp = $fechaDesde;
            $fechaDesde = $fechaHasta;
            $fechaHasta = $tmp;
        }

        /*
         * ======================================
         * CALCULAR REPORTES
         * ======================================
         */
        $ventas =
            $this->model->resumenVentas(
                $fechaDesde,
                $fechaHasta
            );

        $ventasPorDia =
            $this->model->ventasPorDia(
                $fechaDesde,
                $fechaHasta
            );

        $facturacion =
            $this->model->resumenFacturacion(
                $fechaDesde,
                $fechaHasta
            );

        $topProductos =
            $this->model->topProductos(
                $fechaDesde,
                $fechaHasta
            );

        return [
            'desde' => $fechaDesde,
            'hasta' => $fechaHasta,

            'ventas' => $ventas,
            'ventasPorDia' => $ventasPorDia,

            'facturacion' => $facturacion,
            'topProductos' => $topProductos
        ];
    }

    /**
     * Exportar un informe a Excel (CSV).
     *
     * tipos: 'ventas' | 'productos'
     */
    public function exportarCsv($tipo)
    {
        /*
         * Rango de fechas
         */
        $fechaDesde =
            trim($_GET['desde'] ?? '');
        $fechaHasta =
            trim($_GET['hasta'] ?? '');

        if (!self::esFechaValida($fechaDesde)) {
            $fechaDesde = date('Y-m-01');
        }
        if (!self::esFechaValida($fechaHasta)) {
            $fechaHasta = date('Y-m-d');
        }

        $nombre =
            'informe_' . $tipo . '_' .
            str_replace('-', '', $fechaDesde) .
            '_' .
            str_replace('-', '', $fechaHasta) .
            '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header(
            'Content-Disposition: attachment; filename="' .
            $nombre . '"'
        );

        /*
         * BOM UTF-8 para que Excel
         * muestre bien los acentos.
         */
        echo "\xEF\xBB\xBF";

        $out = fopen('php://output', 'w');

        if ($tipo === 'ventas') {

            $filas =
                $this->model->ventasPorDia(
                    $fechaDesde,
                    $fechaHasta
                );

            fputcsv($out, [
                'Fecha',
                'Cantidad de ventas',
                'Total (Gs.)'
            ], ';', '"', '\\');

            $total = 0;
            foreach ($filas as $f) {
                $total += (int) $f['total'];
                fputcsv($out, [
                    date('d/m/Y', strtotime($f['fecha'])),
                    (int) $f['cantidad'],
                    (int) $f['total']
                ], ';', '"', '\\');
            }

            fputcsv($out, [
                'TOTAL',
                '',
                $total
            ], ';', '"', '\\');
        } else {

            $filas =
                $this->model->topProductos(
                    $fechaDesde,
                    $fechaHasta
                );

            fputcsv($out, [
                'Producto',
                'Cantidad',
                'Total (Gs.)'
            ], ';', '"', '\\');

            foreach ($filas as $p) {
                fputcsv($out, [
                    $p['descripcion'],
                    (float) $p['cantidad'],
                    (int) $p['total']
                ], ';', '"', '\\');
            }
        }

        fclose($out);
        exit;
    }

    /**
     * Preparar datos para la impresión
     * (reporte PDF).
     */
    public function imprimir()
    {
        $datos = $this->index();

        require_once
            'app/models/FacturacionConfig.php';

        $configModel =
            new FacturacionConfig($this->pdo);

        $datos['configuracion'] =
            $configModel->obtener();

        return $datos;
    }

    /**
     * Validar una fecha en formato Y-m-d.
     */
    private static function esFechaValida($fecha)
    {
        if ($fecha === '') {
            return false;
        }

        $d = DateTime::createFromFormat(
            'Y-m-d',
            $fecha
        );

        return $d &&
            $d->format('Y-m-d') === $fecha;
    }
}
