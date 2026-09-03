<?php
require_once 'app/models/Venta.php';
class VentaController
{
    private $model;
    public function __construct($pdo)
    {
        $this->model = new Venta($pdo);
    }
    /**
     * Pantalla principal de ventas
     */
    public function index()
    {
        $usuario_id = $_SESSION['user_id'];
        $caja = $this->model->obtenerCajaAbierta(
            $usuario_id
        );
        return [
            'caja' => $caja
        ];
    }
    /**
     * Buscar producto por código de barras
     */
    public function buscarPorCodigoBarra($codigo_barra)
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );
        $codigo_barra = trim($codigo_barra);
        if ($codigo_barra === '') {
            echo json_encode([
                'success' => false,
                'mensaje' => 'Código de barras vacío.'
            ]);
            exit;
        }
        $producto =
            $this->model->buscarPorCodigoBarra(
                $codigo_barra
            );
        if (!$producto) {
            echo json_encode([
                'success' => false,
                'mensaje' => 'Producto no encontrado.'
            ]);
            exit;
        }
        echo json_encode([
            'success' => true,
            'producto' => $producto
        ]);

        exit;
    }
    /**
     * Registrar venta
     */
    public function guardar()
    {
        header(
            'Content-Type: application/json; charset=utf-8'
        );
        try {
            /*
             * Obtener JSON enviado por JavaScript
             */
            $json = file_get_contents(
                'php://input'
            );
            $datos = json_decode(
                $json,
                true
            );
            if (!is_array($datos)) {

                throw new Exception(
                    'Datos de venta inválidos.'
                );
            }
            /*
             * Usuario actual
             */
            $usuario_id =
                $_SESSION['user_id'];
            /*
             * Carrito
             */

            $carrito =
                $datos['carrito'] ?? [];
            if (
                !is_array($carrito) ||
                count($carrito) === 0
            ) {
                throw new Exception(
                    'La venta no contiene productos.'
                );
            }
            /*
             * Forma de pago
             */
            $forma_pago =
                $datos['forma_pago'] ?? '';
            if (
                !in_array(
                    $forma_pago,
                    ['E', 'T'],
                    true
                )
            ) {
                throw new Exception(
                    'Forma de pago inválida.'
                );
            }
            /*
             * Monto recibido
             *
             * Solo es necesario para efectivo.
             */
            $monto_recibido =
                $datos['monto_recibido'] ?? 0;
            $monto_recibido =
                (int) $monto_recibido;
            /*
             * Guardar venta
             */
            $resultado =
                $this->model->guardarVenta(
                    $usuario_id,
                    $carrito,
                    $forma_pago,
                    $monto_recibido
                );
            echo json_encode([
                'success' => true,
                'mensaje' =>
                    'Venta registrada correctamente.',
                'venta_id' =>
                    $resultado['venta_id'],
                'total' =>
                    $resultado['total'],
                'vuelto' =>
                    $resultado['vuelto']
            ]);
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'mensaje' => $e->getMessage()
            ]);
            exit;
        }
    }
    /**
     * Historial de ventas con estado
     * de facturación.
     */
    public function listar()
    {
        return $this->model
            ->listarConFacturacion();
    }
    /**
     * Anular una venta (reversa completa).
     */
    public function anular()
    {
        $venta_id =
            (int) (
                $_POST['venta_id'] ?? 0
            );
        $motivo =
            trim(
                (string) (
                    $_POST['motivo'] ?? ''
                )
            );
        $usuario_id =
            $_SESSION['user_id'];

        try {
            $this->model->anular(
                $venta_id,
                $usuario_id,
                $motivo !== ''
                    ? $motivo
                    : null
            );
            $_SESSION['success'] =
                'Venta anulada correctamente.';
        } catch (Exception $e) {
            $_SESSION['error'] =
                $e->getMessage();
        }

        header(
            'Location: index.php?page=ventas_historial'
        );
        exit;
    }
}