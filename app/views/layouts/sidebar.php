<aside id="left-panel" class="left-panel">
    <div class="sidebar-menu">
        <nav class="nav-menu">

            <div class="nav-item">
                <a href="index.php?page=dashboard" class="nav-link">
                    <i class="nav-icon fas fa-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="index.php?page=ventas" class="nav-link">
                    <i class="nav-icon fas fa-cash-register"></i>
                    <span class="nav-text">Ventas</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="index.php?page=productos" class="nav-link">
                    <i class="nav-icon fas fa-box"></i>
                    <span class="nav-text">Productos</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="index.php?page=caja" class="nav-link">
                    <i class="nav-icon fas fa-money-bill-wave"></i>
                    <span class="nav-text">Caja</span>
                </a>
            </div>

            <div class="nav-item"> 
    <a href="index.php?page=caja_historial" class="nav-link"> 
        <i class="nav-icon fas fa-history"></i> 
        <span class="nav-text">Historial de Cajas</span> 
    </a> 
</div>

<div class="nav-item">

    <a
        href="index.php?page=facturacion_config"
        class="nav-link">

        <i class="nav-icon fas fa-file-invoice"></i>

        <span class="nav-text">
            Facturación
        </span>

    </a>

</div>

            <div class="nav-item">
                <a href="index.php?page=informes" class="nav-link">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">Informes</span>
                </a>
            </div>

        </nav>
    </div>
</aside>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('left-panel');
    const overlay = document.getElementById('overlay');

    function abrirSidebar() {

        document.body.classList.add('sidebar-open-mobile');
        overlay.classList.add('show');

    }

    function cerrarSidebar() {

        document.body.classList.remove('sidebar-open-mobile');
        overlay.classList.remove('show');

    }

    menuToggle.addEventListener('click', function () {

        if (document.body.classList.contains('sidebar-open-mobile')) {

            cerrarSidebar();

        } else {

            abrirSidebar();

        }

    });

    overlay.addEventListener('click', function () {

        cerrarSidebar();

    });

});

</script>