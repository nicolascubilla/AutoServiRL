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

    <div class="d-flex align-items-center topbar-left">
        <button id="toggleMenu" class="menu-toggle" aria-label="Abrir menú">
            <i class="fas fa-bars"></i>
        </button>
        <a href="index.php?page=dashboard" class="topbar-brand">
            <span class="topbar-logo">🛒</span>
            <span class="topbar-title">AutoServiRL</span>
        </a>
    </div>

    <div class="d-flex align-items-center topbar-actions">

        <span class="topbar-user">
            <i class="fas fa-user-circle user-icon"></i>
            <span class="user-name"><?= htmlspecialchars($_SESSION['nombre']); ?></span>
        </span>

        <a href="index.php?page=cambiar_contrasena" class="btn btn-outline-secondary btn-sm me-1">
            <i class="fas fa-key d-md-none"></i>
            <span class="d-none d-md-inline">Cambiar contraseña</span>
        </a>

        <a href="logout.php" class="btn btn-danger btn-sm">
            <i class="fas fa-sign-out-alt d-md-none"></i>
            <span class="d-none d-md-inline">Salir</span>
        </a>

    </div>

</header>
