<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
require_once 'app/controllers/DashboardController.php';
require_once 'app/controllers/ProductoController.php';
require_once 'app/controllers/StockController.php';
require_once 'app/controllers/CajaController.php';
require_once 'app/controllers/VentaController.php';
require_once 'app/controllers/TicketController.php';
require_once 'app/controllers/FacturacionController.php';
require_once 'app/controllers/InformeController.php';
require_once 'app/controllers/UsuarioController.php';

$page = $_GET['page'] ?? 'dashboard';

$productos = null;


switch ($page) {

    case 'dashboard':
        $controller = new DashboardController($pdo);
        $dashboard = $controller->index();
        break;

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

    case 'stock':
        $controller = new StockController($pdo);
        $productos = $controller->index();
        break;

    case 'stock_entrada':
        $controller = new StockController($pdo);
        $controller->movimiento('entrada', $_POST);
        break;

    case 'stock_salida':
        $controller = new StockController($pdo);
        $controller->movimiento('salida', $_POST);
        break;

    case 'stock_minimo':
        $controller = new StockController($pdo);
        $controller->minimo($_POST);
        break;

    case 'stock_consultar':
        $controller = new StockController($pdo);
        $controller->consultar();
        break;

    case 'stock_historial':
        $controller = new StockController($pdo);
        $controller->historialAction();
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

    case 'ventas_historial':
        $controller = new VentaController($pdo);
        $historialVentas = $controller->listar();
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

    case 'venta_anular':
        $controller = new VentaController($pdo);
        $controller->anular();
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

    $configuracion =
        $datosFactura['configuracion'] ?? [];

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

    case 'factura_historial':

    $controller =
        new FacturacionController($pdo);

    $facturas =
        $controller->listarFacturas();

    break;

    case 'informes':

    $controller =
        new InformeController($pdo);

    $informes =
        $controller->index();

    $desde = $informes['desde'];
    $hasta = $informes['hasta'];
    $informeVentas =
        $informes['ventas'];
    $ventasPorDia =
        $informes['ventasPorDia'];
    $informeFacturacion =
        $informes['facturacion'];
    $topProductos =
        $informes['topProductos'];

    break;

    case 'informes_exportar':

    $controller =
        new InformeController($pdo);

    $controller->exportarCsv(
        $_GET['tipo'] ?? 'ventas'
    );

    break;

    case 'informes_imprimir':

    $controller =
        new InformeController($pdo);

    $datosImpresion =
        $controller->imprimir();

    $desde = $datosImpresion['desde'];
    $hasta = $datosImpresion['hasta'];
    $informeVentas =
        $datosImpresion['ventas'];
    $ventasPorDia =
        $datosImpresion['ventasPorDia'];
    $informeFacturacion =
        $datosImpresion['facturacion'];
    $topProductos =
        $datosImpresion['topProductos'];
    $configuracion =
        $datosImpresion['configuracion'];

    break;

    case 'cotizacion':

    $configModel =
        new FacturacionConfig($pdo);

    $configuracion =
        $configModel->obtener();

    break;

    case 'cambiar_contrasena':

    break;

    case 'cambiar_contrasena_guardar':

    $usuarioController =
        new UsuarioController($pdo);

    $usuarioController->cambiarContrasena();

    break;
}

$viewPath = "app/views/{$page}.php";

if (!file_exists($viewPath)) {
    $viewPath = "app/views/404.php";
}
/* ==========================================
   VISTA ESPECIAL PARA IMPRESIÓN
========================================== */

if ($page === 'factura_imprimir' ||
    $page === 'informes_imprimir' ||
    $page === 'cotizacion') {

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