<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AutoServiRL</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="/AutoServiRL/public/assets/css/main-QHWFdn9T.css">
  <link rel="stylesheet" href="/AutoServiRL/public/assets/css/style.css">
  <link href="https://unpkg.com/tabulator-tables@6.3.0/dist/css/tabulator_bootstrap5.min.css" rel="stylesheet">
  <script src="https://unpkg.com/tabulator-tables@6.3.0/dist/js/tabulator.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.5"></script>
</head>


    <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">

<header class="topbar">

    <div class="d-flex align-items-center">

        <button id="toggleMenu" class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>

        <h4>🛒 AutoServiRL</h4>

    </div>

    <div class="d-flex align-items-center gap-3">

        <span>
            <i class="fas fa-user"></i>
            <?= $_SESSION['nombre']; ?>
        </span>

        <a href="logout.php" class="btn btn-danger btn-sm">
            Salir
        </a>

    </div>

</header>