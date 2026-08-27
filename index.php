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
require_once 'app/controllers/FacturacionController.php';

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

    case 'caja_historial':

        $controller =
            new CajaController($pdo);

        $historialCajas =
            $controller->historial();

        break;
    case 'caja_detalle':

        $controller =
            new CajaController($pdo);

        $detalleCaja =
            $controller->detalle(
                (int) ($_GET['caja_id'] ?? 0)
            );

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

    case 'facturacion_config':

        $controller =
            new FacturacionController($pdo);

        $configuracion =
            $controller->index();

        break;


    case 'facturacion_config_actualizar':

        $controller =
            new FacturacionController($pdo);

        $controller->actualizar($_POST);

        break;

    case 'cliente_buscar_ruc':

        $controller =
            new FacturacionController($pdo);

        $controller->buscarRuc();

        break;

    case 'facturacion':

        $controller =
            new FacturacionController($pdo);

        $datosFacturacion =
            $controller->facturarVenta(
                $_GET['venta_id'] ?? 0
            );


        if (
            isset($datosFacturacion['error'])
        ) {

            $_SESSION['error'] =
                $datosFacturacion['error'];

            header(
                'Location: index.php?page=ventas'
            );

            exit;
        }


        $venta =
            $datosFacturacion['venta'];

        $detalle =
            $datosFacturacion['detalle'];

        $configuracion =
            $datosFacturacion['configuracion'];
             /* ==========================================
       TOTALES DE IVA
    =========================================== */

    $totales =
        $datosFacturacion['totales'];


        break;

        case 'factura_emitir':

    $controller =
        new FacturacionController($pdo);

    $controller->emitirFactura();

    break;
    case 'factura_ver':

    $controller =
        new FacturacionController($pdo);

    $datosFactura =
        $controller->verFactura(
            $_GET['factura_id'] ?? 0
        );

    if (
        isset($datosFactura['error'])
    ) {

        $_SESSION['error'] =
            $datosFactura['error'];

        header(
            'Location: index.php?page=ventas'
        );

        exit;
    }

    $factura =
        $datosFactura['factura'];

    $detalle =
        $datosFactura['detalle'];

    break;

    case 'factura_imprimir':

    $controller =
        new FacturacionController($pdo);

    $datosFactura =
        $controller->imprimirFactura(
            $_GET['factura_id'] ?? 0
        );

    if (
        isset($datosFactura['error'])
    ) {

        $_SESSION['error'] =
            $datosFactura['error'];

        header(
            'Location: index.php?page=ventas'
        );
        exit;
    }

    $factura =
        $datosFactura['factura'];
    $detalle =
        $datosFactura['detalle'];
        $configuracion =
    $datosFactura['configuracion'];
    break;
}

$viewPath = "app/views/{$page}.php";

if (!file_exists($viewPath)) {
    $viewPath = "app/views/404.php";
}
/* ==========================================
   VISTA ESPECIAL PARA IMPRESIÓN
========================================== */

if ($page === 'factura_imprimir') {

    include $viewPath;

    exit;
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