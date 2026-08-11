

    <div class="container-fluid">

        <div class="page-header">
            <div>
                <h2>Dashboard</h2>
                <p class="text-muted">Bienvenido <?= $_SESSION['nombre']; ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="index.php?page=ventas" class="btn btn-success">
                    <i class="fas fa-cash-register"></i> Nueva Venta
                </a>
                <a href="index.php?page=productos" class="btn btn-primary">
                    <i class="fas fa-box"></i> Productos
                </a>
                <a href="index.php?page=cajas" class="btn btn-warning text-dark">
                    <i class="fas fa-money-bill-wave"></i> Caja
                </a>
            </div>
        </div>

        <div class="row g-4">

            <!-- Ventas del día -->
            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card summary-card border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-dollar-sign text-success"></i>
                        <h6 class="mt-3">Ventas del Día</h6>
                        <h3>₲ 0</h3>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card summary-card border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-shopping-cart text-primary"></i>
                        <h6 class="mt-3">Cantidad Ventas</h6>
                        <h3>0</h3>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card summary-card border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-cash-register text-warning"></i>
                        <h6 class="mt-3">Estado Caja</h6>
                        <h3 class="text-danger">CERRADA</h3>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3 mb-3">
                <div class="card summary-card border-0">
                    <div class="card-body text-center">
                        <i class="fas fa-box text-info"></i>
                        <h6 class="mt-3">Productos Registrados</h6>
                        <h3>0</h3>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="section-title">Resumen rápido</h5>
                        <p class="text-muted">Usa este espacio para agregar widgets, enlaces directos o métricas de cualquier proyecto. Mantén este archivo genérico y reutilizable.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

