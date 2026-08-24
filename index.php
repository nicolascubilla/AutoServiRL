<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
require_once 'app/controllers/ProductoController.php';
require_once 'app/controllers/CajaController.php';
require_once 'app/controllers/VentaController.php';
require_once 'app/controllers/TicketController.php';

$page = $_GET['page'] ?? 'dashboard';

$productos = null;


switch ($page) {

    case 'productos':
        $controller = new ProductoController($pdo);
        $productos = $controller->listar();
        break;

    case 'productos_guardar':
        $controller = new ProductoController($pdo);
        $controller->guardar($_POST);
        break;

    case 'productos_estado':
    $controller = new ProductoController($pdo);
    $controller->cambiarEstado($_POST['pro_cod']);
    break;

     case 'caja':
    $controller = new CajaController($pdo);

    $cajaData = $controller->index();

    $cajaActual = $cajaData['cajaActual'];
    $resumenCaja = $cajaData['resumenCaja'];

    break;

    case 'caja_abrir':
        $controller = new CajaController($pdo);
        $controller->abrir($_POST);
        break;

    case 'caja_cerrar':
        $controller = new CajaController($pdo);
        $controller->cerrar($_POST);
        break;

    case 'ventas':
    $controller = new VentaController($pdo);
    $ventaData = $controller->index();
    break;

    case 'producto_buscar_barra':
    $controller = new VentaController($pdo);
    $controller->buscarPorCodigoBarra(
        $_GET['codigo_barra'] ?? ''
    );
    break;

    case 'venta_guardar':
    $controller = new VentaController($pdo);
    $controller->guardar();
    break;

    case 'ticket':

    $controller = new TicketController($pdo);

    $datosTicket = $controller->mostrar(
        $_GET['venta_id'] ?? null
    );

    $venta = $datosTicket['venta'];

    $detalle = $datosTicket['detalle'];

    break;
 }

$viewPath = "app/views/{$page}.php";

if (!file_exists($viewPath)) {
    $viewPath = "app/views/404.php";
}

include 'app/views/layouts/header.php';
?>

<div class="app-layout">

    <?php include 'app/views/layouts/sidebar.php'; ?>
    <div id="overlay"></div>

    <div class="content-wrapper">

        <div class="app-main-content">

            <?php include $viewPath; ?>

        </div>

        <?php include 'app/views/layouts/footer.php'; ?>

    </div>

</div>