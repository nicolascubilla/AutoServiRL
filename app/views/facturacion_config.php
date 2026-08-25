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

                <i class="fas fa-file-invoice"></i>

                Configuración de Facturación

            </h2>

            <small class="text-muted">

                Configure los datos que serán utilizados
                para la emisión de facturas.

            </small>

        </div>

    </div>


    <?php if (empty($configuracion)): ?>

        <div class="alert alert-warning">

            <i class="fas fa-exclamation-triangle"></i>

            No existe una configuración de facturación.

        </div>

    <?php else: ?>


        <!-- ==========================================
             FORMULARIO
        =========================================== -->
        <form
            method="POST"
            action="index.php?page=facturacion_config_actualizar">

            <input
                type="hidden"
                name="config_id"
                value="<?= $configuracion['config_id']; ?>">


            <!-- ======================================
                 DATOS DEL NEGOCIO
            ======================================= -->
            <div class="card shadow-sm mb-4">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="fas fa-store"></i>

                        Datos del Negocio

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">


                        <!-- NOMBRE NEGOCIO -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Nombre del negocio

                            </label>

                            <input
                                type="text"
                                name="nombre_negocio"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion['nombre_negocio']
                                ); ?>">

                        </div>


                        <!-- PROPIETARIO -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Propietario / Razón social

                            </label>

                            <input
                                type="text"
                                name="propietario"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $configuracion['propietario']
                                    ?? ''
                                ); ?>">

                        </div>


                        <!-- ACTIVIDAD -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">

                                Actividad comercial

                            </label>

                            <input
                                type="text"
                                name="actividad"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $configuracion['actividad']
                                    ?? ''
                                ); ?>">

                        </div>


                        <!-- RUC -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                RUC

                            </label>

                            <input
                                type="text"
                                name="ruc"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion['ruc']
                                ); ?>">

                        </div>


                        <!-- TELEFONO -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Teléfono

                            </label>

                            <input
                                type="text"
                                name="telefono"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $configuracion['telefono']
                                    ?? ''
                                ); ?>">

                        </div>


                        <!-- CIUDAD -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Ciudad

                            </label>

                            <input
                                type="text"
                                name="ciudad"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $configuracion['ciudad']
                                    ?? ''
                                ); ?>">

                        </div>


                        <!-- DIRECCION -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">

                                Dirección

                            </label>

                            <input
                                type="text"
                                name="direccion"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $configuracion['direccion']
                                    ?? ''
                                ); ?>">

                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================
                 TIMBRADO
            ======================================= -->
            <div class="card shadow-sm mb-4">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="fas fa-file-contract"></i>

                        Datos del Timbrado

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">


                        <!-- TIMBRADO -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Número de timbrado

                            </label>

                            <input
                                type="text"
                                name="timbrado"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion['timbrado']
                                ); ?>">

                        </div>


                        <!-- FECHA INICIO -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Fecha inicio de vigencia

                            </label>

                            <input
                                type="date"
                                name="fecha_inicio_vigencia"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion[
                                        'fecha_inicio_vigencia'
                                    ]
                                ); ?>">

                        </div>


                        <!-- FECHA FIN -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Fecha fin de vigencia

                            </label>

                            <input
                                type="date"
                                name="fecha_fin_vigencia"
                                class="form-control"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion[
                                        'fecha_fin_vigencia'
                                    ]
                                ); ?>">

                        </div>

                    </div>

                </div>

            </div>


            <!-- ======================================
                 NUMERACIÓN
            ======================================= -->
            <div class="card shadow-sm mb-4">

                <div class="card-header">

                    <h5 class="mb-0">

                        <i class="fas fa-hashtag"></i>

                        Numeración de Factura

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">


                        <!-- ESTABLECIMIENTO -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Establecimiento

                            </label>

                            <input
                                type="text"
                                name="establecimiento"
                                class="form-control"
                                maxlength="3"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion[
                                        'establecimiento'
                                    ]
                                ); ?>">

                            <small class="text-muted">

                                Ejemplo: 001

                            </small>

                        </div>


                        <!-- PUNTO EXPEDICION -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Punto de expedición

                            </label>

                            <input
                                type="text"
                                name="punto_expedicion"
                                class="form-control"
                                maxlength="3"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion[
                                        'punto_expedicion'
                                    ]
                                ); ?>">

                            <small class="text-muted">

                                Ejemplo: 002

                            </small>

                        </div>


                        <!-- ULTIMO NUMERO -->
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Último número utilizado

                            </label>

                            <input
                                type="number"
                                name="ultimo_numero_factura"
                                class="form-control"
                                min="0"
                                required
                                value="<?= htmlspecialchars(
                                    $configuracion[
                                        'ultimo_numero_factura'
                                    ]
                                ); ?>">

                            <small class="text-muted">

                                El sistema generará automáticamente
                                el siguiente número.

                            </small>

                        </div>

                    </div>


                    <!-- ==================================
                         VISTA PREVIA
                    =================================== -->
                    <?php

                    $siguienteNumero =
                        (
                            (int) $configuracion[
                                'ultimo_numero_factura'
                            ]
                        ) + 1;

                    $numeroFacturaPreview =
                        str_pad(
                            $configuracion[
                                'establecimiento'
                            ],
                            3,
                            '0',
                            STR_PAD_LEFT
                        )
                        . '-'
                        .
                        str_pad(
                            $configuracion[
                                'punto_expedicion'
                            ],
                            3,
                            '0',
                            STR_PAD_LEFT
                        )
                        . '-'
                        .
                        str_pad(
                            $siguienteNumero,
                            7,
                            '0',
                            STR_PAD_LEFT
                        );

                    ?>


                    <div class="alert alert-info mb-0">

                        <i class="fas fa-info-circle"></i>

                        Próximo número de factura:

                        <strong>

                            <?= $numeroFacturaPreview; ?>

                        </strong>

                    </div>

                </div>

            </div>


            <!-- ======================================
                 BOTÓN GUARDAR
            ======================================= -->
            <div class="d-flex justify-content-end mb-4">

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Guardar Configuración

                </button>

            </div>

        </form>

    <?php endif; ?>

</div>


<script>

    /* ======================================================
       ALERTAS AUTOMÁTICAS
    ====================================================== */

    document.addEventListener(
        'DOMContentLoaded',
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