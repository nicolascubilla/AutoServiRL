<?php

require_once 'app/models/Caja.php';

class CajaController
{
    private $model;
    public function __construct($pdo)
    {
        $this->model = new Caja($pdo);
    }
    /**
     * Mostrar caja actual y resumen
     */
    public function index()
    {
        $usuario_id = $_SESSION['user_id'];
        // Obtener caja abierta
        $cajaActual = $this->model->obtenerCajaAbierta(
            $usuario_id
        );
        // Inicializar resumen
        $resumenCaja = null;
        // Si existe una caja abierta,
        // obtener su resumen
        if ($cajaActual) {
            $resumenCaja =
                $this->model->obtenerResumenCaja(
                    $cajaActual['caja_id']
                );
        }
        /*
         * Devolvemos ambos datos
         *
         * cajaActual = información de la caja
         * resumenCaja = movimientos y totales
         */
        return [
            'cajaActual' => $cajaActual,
            'resumenCaja' => $resumenCaja
        ];
    }
    /**
     * Abrir caja
     */
    public function abrir($datos)
    {
        $usuario_id = $_SESSION['user_id'];
        $monto_inicial =
            $datos['monto_inicial'] ?? 0;
        // Solo números
        $monto_inicial = preg_replace(
            '/[^0-9]/',
            '',
            $monto_inicial
        );
        $monto_inicial = (int) $monto_inicial;
        // Verificar si ya existe una caja abierta
        $caja = $this->model->obtenerCajaAbierta(
            $usuario_id
        );
        if ($caja) {
            $_SESSION['error'] =
                "Ya existe una caja abierta para este usuario.";
            header(
                "Location: index.php?page=caja"
            );
            exit;
        }
        // Abrir caja
        $this->model->abrir(
            $usuario_id,
            $monto_inicial
        );
        $_SESSION['success'] =
            "Caja abierta correctamente.";
        header(
            "Location: index.php?page=caja"
        );
        exit;
    }
    /**
     * Cerrar caja
     */
    public function cerrar($datos)
    {
        $usuario_id = $_SESSION['user_id'];
        $caja_id = (int) (
            $datos['caja_id'] ?? 0
        );
        $monto_cierre =
            $datos['monto_cierre'] ?? 0;
        $monto_cierre = preg_replace(
            '/[^0-9]/',
            '',
            $monto_cierre
        );
        $monto_cierre = (int) $monto_cierre;
        $observacion = trim(
            $datos['observacion'] ?? ''
        );
        $resultado = $this->model->cerrar(
            $caja_id,
            $usuario_id,
            $monto_cierre,
            $observacion !== ''
                ? $observacion
                : null
        );
        if ($resultado) {
            $_SESSION['success'] =
                "Caja cerrada correctamente.";
        } else {
            $_SESSION['error'] =
                "No fue posible cerrar la caja.";
        }
        header(
            "Location: index.php?page=caja"
        );
        exit;
    }
    /**
     * Historial de cajas cerradas
     */
    public function historial()
    {
        return $this->model->obtenerHistorial();
    }
    /**
     * Obtener detalle de una caja cerrada
     */
    public function detalle($caja_id)
    {
        return $this->model->obtenerDetalle(
            $caja_id
        );
    }
}
