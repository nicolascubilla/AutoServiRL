<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config/database.php';
require_once 'app/controllers/ProductoController.php';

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