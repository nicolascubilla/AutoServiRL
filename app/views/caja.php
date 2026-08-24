<div class="container-fluid">

    <!-- ==========================================
         MENSAJE SUCCESS
    =========================================== -->
    <?php if (isset($_SESSION['success'])): ?>

        <div
            id="mensajeSuccess"
            class="alert alert-success alert-dismissible fade show"
            role="alert">

            <?= htmlspecialchars($_SESSION['success']); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <!-- ==========================================
         MENSAJE ERROR
    =========================================== -->
    <?php if (isset($_SESSION['error'])): ?>

        <div
            id="mensajeError"
            class="alert alert-danger alert-dismissible fade show"
            role="alert">

            <?= htmlspecialchars($_SESSION['error']); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <!-- ==========================================
         ENCABEZADO
    =========================================== -->
    <div class="row align-items-center mb-4">

        <div class="col-md-8">

            <h2 class="mb-0">

                <i class="fas fa-cash-register"></i>

                Caja

            </h2>

        </div>

    </div>


    <?php if (!isset($cajaActual) || !$cajaActual): ?>


        <!-- ======================================
             CAJA CERRADA
        ======================================= -->
        <div class="row">

            <div class="col-md-6">

                <div class="card shadow-sm">

                    <div class="card-header">

                        <h5 class="mb-0">

                            <i class="fas fa-lock"></i>

                            Caja cerrada

                        </h5>

                    </div>


                    <div class="card-body">

                        <p class="text-muted">

                            Actualmente no existe una caja abierta
                            para el usuario.

                        </p>


                        <form
                            method="POST"
                            action="index.php?page=caja_abrir"
                            id="frmAbrirCaja">


                            <div class="mb-3">

                                <label class="form-label">

                                    Monto inicial

                                </label>


                                <input
                                    type="text"
                                    id="monto_inicial"
                                    name="monto_inicial"
                                    class="form-control"
                                    autocomplete="off"
                                    required>


                                <small class="text-muted">

                                    Dinero disponible al iniciar
                                    la jornada.

                                </small>

                            </div>


                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="fas fa-lock-open"></i>

                                Abrir Caja

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>


    <?php else: ?>


        <!-- ======================================
             CAJA ABIERTA
        ======================================= -->
        <div class="row">

            <div class="col-md-10 col-lg-8">

                <div class="card shadow-sm">


                    <!-- ==================================
                         HEADER
                    =================================== -->
                    <div class="card-header">

                        <div
                            class="d-flex justify-content-between align-items-center">

                            <h5 class="mb-0">

                                Caja
                                #<?= $cajaActual['caja_id']; ?>

                            </h5>


                            <span class="badge bg-success">

                                <i class="fas fa-circle"></i>

                                ABIERTA

                            </span>

                        </div>

                    </div>


                    <!-- ==================================
                         BODY
                    =================================== -->
                    <div class="card-body">


                        <!-- INFORMACIÓN GENERAL -->
                        <div class="row mb-3">

                            <div class="col-md-6">

                                <p>

                                    <strong>
                                        Usuario:
                                    </strong>

                                    <?= htmlspecialchars(
                                        $cajaActual['nombre_completo']
                                    ); ?>

                                </p>


                                <p>

                                    <strong>
                                        Fecha apertura:
                                    </strong>

                                    <?= date(
                                        'd/m/Y H:i',
                                        strtotime(
                                            $cajaActual['fecha_apertura']
                                        )
                                    ); ?>

                                </p>

                            </div>


                            <div class="col-md-6">

                                <p>

                                    <strong>
                                        Monto inicial:
                                    </strong>

                                    <span class="fs-5">

                                        Gs.

                                        <?= number_format(
                                            $cajaActual['monto_inicial'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>

                                    </span>

                                </p>

                            </div>

                        </div>


                        <hr>


                        <!-- ==================================
                             RESUMEN DE CAJA
                        =================================== -->
                        <?php if (isset($resumenCaja) && $resumenCaja): ?>


                            <h5 class="mb-3">

                                <i class="fas fa-chart-bar"></i>

                                Resumen de Caja

                            </h5>


                            <div class="table-responsive">

                                <table class="table table-sm">

                                    <tbody>


                                        <!-- EFECTIVO INICIAL -->
                                        <tr>

                                            <td>

                                                Efectivo inicial

                                            </td>

                                            <td class="text-end">

                                                <strong>

                                                    Gs.

                                                    <?= number_format(
                                                        $resumenCaja['monto_inicial'],
                                                        0,
                                                        ',',
                                                        '.'
                                                    ); ?>

                                                </strong>

                                            </td>

                                        </tr>


                                        <!-- INGRESOS EFECTIVO -->
                                        <tr>

                                            <td>

                                                Ingresos en efectivo

                                            </td>

                                            <td class="text-end">

                                                Gs.

                                                <?= number_format(
                                                    $resumenCaja['ingresos_efectivo'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>

                                            </td>

                                        </tr>


                                        <!-- TRANSFERENCIAS -->
                                        <tr>

                                            <td>

                                                Ingresos por transferencia

                                            </td>

                                            <td class="text-end">

                                                Gs.

                                                <?= number_format(
                                                    $resumenCaja['ingresos_transferencia'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>

                                            </td>

                                        </tr>


                                        <!-- EGRESOS -->
                                        <tr>

                                            <td>

                                                Egresos

                                            </td>

                                            <td class="text-end">

                                                Gs.

                                                <?= number_format(
                                                    $resumenCaja['egresos'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>

                                            </td>

                                        </tr>


                                        <!-- TOTAL ESPERADO -->
                                        <tr class="table-light">

                                            <td>

                                                <strong>

                                                    EFECTIVO ESPERADO

                                                </strong>

                                            </td>

                                            <td class="text-end">

                                                <strong class="fs-5">

                                                    Gs.

                                                    <?= number_format(
                                                        $resumenCaja['monto_esperado'],
                                                        0,
                                                        ',',
                                                        '.'
                                                    ); ?>

                                                </strong>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                            </div>


                        <?php endif; ?>


                        <hr>


                        <!-- ==================================
                             BOTONES
                        =================================== -->
                        <div class="d-flex gap-2">

                            <a
                                href="index.php?page=ventas"
                                class="btn btn-primary">

                                <i class="fas fa-shopping-cart"></i>

                                Nueva Venta

                            </a>


                            <button
                                type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#modalCerrarCaja">

                                <i class="fas fa-lock"></i>

                                Cerrar Caja

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    <?php endif; ?>

</div>


<!-- ==========================================
     MODAL CERRAR CAJA
========================================== -->
<?php if (isset($cajaActual) && $cajaActual): ?>

    <div
        class="modal fade"
        id="modalCerrarCaja"
        tabindex="-1">

        <div class="modal-dialog">

            <form
                method="POST"
                action="index.php?page=caja_cerrar"
                id="frmCerrarCaja"
                class="modal-content">


                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="fas fa-lock"></i>

                        Cerrar Caja

                    </h5>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>


                <div class="modal-body">


                    <input
                        type="hidden"
                        name="caja_id"
                        value="<?= $cajaActual['caja_id']; ?>">


                    <!-- RESUMEN DEL CIERRE -->
                    <div class="alert alert-info">

                        <strong>

                            Caja
                            #<?= $cajaActual['caja_id']; ?>

                        </strong>

                        <br>

                        Efectivo esperado:

                        <strong>

                            Gs.

                            <?= number_format(
                                $resumenCaja['monto_esperado'] ?? 0,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </strong>

                    </div>


                    <!-- MONTO CONTADO -->
                    <div class="mb-3">

                        <label class="form-label">

                            Efectivo contado

                        </label>


                        <input
                            type="text"
                            id="monto_cierre"
                            name="monto_cierre"
                            class="form-control"
                            autocomplete="off"
                            required>


                        <small class="text-muted">

                            Ingrese el dinero físico
                            contado al cerrar la caja.

                        </small>

                    </div>


                    <!-- OBSERVACIÓN -->
                    <div class="mb-3">

                        <label class="form-label">

                            Observación

                        </label>


                        <textarea
                            name="observacion"
                            class="form-control"
                            rows="3"
                            placeholder="Opcional"></textarea>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-danger">

                        <i class="fas fa-lock"></i>

                        Confirmar cierre

                    </button>

                </div>

            </form>

        </div>

    </div>

<?php endif; ?>


<script>

    /* ======================================================
       AUTONUMERIC
    ====================================================== */

    const montoInicial =
        document.getElementById('monto_inicial');


    if (montoInicial) {

        new AutoNumeric(
            '#monto_inicial',
            {
                digitGroupSeparator: '.',
                decimalCharacter: ',',
                decimalPlaces: 0,
                currencySymbol: 'Gs. ',
                currencySymbolPlacement: 'p',
                minimumValue: '0'
            }
        );

    }


    const montoCierre =
        document.getElementById('monto_cierre');


    if (montoCierre) {

        new AutoNumeric(
            '#monto_cierre',
            {
                digitGroupSeparator: '.',
                decimalCharacter: ',',
                decimalPlaces: 0,
                currencySymbol: 'Gs. ',
                currencySymbolPlacement: 'p',
                minimumValue: '0'
            }
        );

    }


    /* ======================================================
       CONVERTIR AUTONUMERIC A VALOR NUMERICO
    ====================================================== */

    const frmAbrirCaja =
        document.getElementById('frmAbrirCaja');


    if (frmAbrirCaja) {

        frmAbrirCaja.addEventListener(
            'submit',
            function() {

                const elemento =
                    AutoNumeric.getAutoNumericElement(
                        '#monto_inicial'
                    );


                if (elemento) {

                    document.getElementById(
                        'monto_inicial'
                    ).value =
                        elemento.getNumericString();

                }

            }
        );

    }


    const frmCerrarCaja =
        document.getElementById('frmCerrarCaja');


    if (frmCerrarCaja) {

        frmCerrarCaja.addEventListener(
            'submit',
            function() {

                const elemento =
                    AutoNumeric.getAutoNumericElement(
                        '#monto_cierre'
                    );


                if (elemento) {

                    document.getElementById(
                        'monto_cierre'
                    ).value =
                        elemento.getNumericString();

                }

            }
        );

    }


    /* ======================================================
       ALERTAS
    ====================================================== */

    document.addEventListener(
        "DOMContentLoaded",
        function() {

            const alertas =
                document.querySelectorAll(
                    '#mensajeSuccess, #mensajeError'
                );


            alertas.forEach(
                function(alerta) {

                    setTimeout(
                        function() {

                            const bsAlert =
                                bootstrap.Alert
                                .getOrCreateInstance(
                                    alerta
                                );

                            bsAlert.close();

                        },
                        3000
                    );

                }
            );

        }
    );

</script>