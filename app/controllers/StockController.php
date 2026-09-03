<?php
require_once 'app/models/Stock.php';

class StockController
{
    private $model;

    public function __construct($pdo)
    {
        $this->model = new Stock($pdo);
    }

    /**
     * Pantalla principal: listado de stock con todos los productos.
     */
    public function index()
    {
        return $this->model->listar();
    }

    /**
     * Registrar entrada o salida de stock.
     * $tipo: 'entrada' o 'salida'
     */
    public function movimiento($tipo, $datos)
    {
        $pro_cod  = (int) ($datos['pro_cod'] ?? 0);
        $cantidad = (float) ($datos['cantidad'] ?? 0);
        $observacion = trim((string) ($datos['observacion'] ?? ''));
        $usuario_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        try {
            // Limpiar formato de moneda/miles para convertir a numérico
            $cantidad = (float) preg_replace('/[^0-9.,]/', '', $cantidad);
            $cantidad = (float) str_replace(',', '', $cantidad);

            $this->model->registrarMovimiento(
                $pro_cod,
                $tipo,
                $cantidad,
                $observacion !== '' ? $observacion : null,
                $usuario_id
            );
            $_SESSION['success'] = $tipo === 'entrada'
                ? "Entrada de stock registrada correctamente."
                : "Salida de stock registrada correctamente.";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: index.php?page=stock');
        exit;
    }

    /**
     * Historial de movimientos de un producto (AJAX JSON).
     */
    public function historialAction()
    {
        header('Content-Type: application/json; charset=utf-8');
        $pro_cod = (int) ($_GET['pro_cod'] ?? 0);
        $movimientos = $this->model->historial($pro_cod);
        echo json_encode([
            'success' => true,
            'movimientos' => $movimientos
        ]);
        exit;
    }

    /**
     * Consultar el stock actual de un producto (AJAX).
     */
    public function consultar()
    {
        header('Content-Type: application/json; charset=utf-8');
        $pro_cod = (int) ($_GET['pro_cod'] ?? 0);
        $stock = $this->model->obtener($pro_cod);
        echo json_encode([
            'success' => (bool) $stock,
            'reporte' => $stock
        ]);
        exit;
    }

    /**
     * Actualizar el stock mínimo de un producto.
     */
    public function minimo($datos)
    {
        $pro_cod = (int) ($datos['pro_cod'] ?? 0);
        $stock_minimo = (string) ($datos['stock_minimo'] ?? '0');
        $stock_minimo = (float) str_replace(',', '', preg_replace('/[^0-9.,]/', '', $stock_minimo));

        try {
            $this->model->actualizarMinimo($pro_cod, $stock_minimo);
            $_SESSION['success'] = "Stock mínimo actualizado correctamente.";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: index.php?page=stock');
        exit;
    }
}
