<div class="container-fluid">

    <?php if (
        !isset($detalleCaja) ||
        !$detalleCaja
    ): ?>

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-triangle"></i>

            La caja solicitada no existe
            o no se encuentra cerrada.

        </div>


        <a
            href="index.php?page=caja_historial"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Volver al historial

        </a>

    <?php else: ?>


        <?php

        $caja =
            $detalleCaja['caja'];

        $resumen =
            $detalleCaja['resumen'];

        ?>


        <!-- ======================================
             ENCABEZADO
        ======================================= -->

        <div
            class="row align-items-center mb-4">

            <div class="col-md-8">

                <h2 class="mb-0">

                    <i class="fas fa-cash-register"></i>

                    Detalle de Caja
                    #<?= $caja['caja_id']; ?>

                </h2>

            </div>


            <div
                class="col-md-4 text-md-end mt-2 mt-md-0">

                <a
                    href="index.php?page=caja_historial"
                    class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>

                    Volver al historial

                </a>

            </div>

        </div>


        <!-- ======================================
             INFORMACIÓN GENERAL
        ======================================= -->

        <div class="row mb-4">


            <!-- APERTURA -->

            <div class="col-md-6 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-header">

                        <strong>

                            <i class="fas fa-lock-open"></i>

                            Apertura

                        </strong>

                    </div>


                    <div class="card-body">

                        <p>

                            <strong>
                                Usuario:
                            </strong>

                            <?= htmlspecialchars(
                                $caja['usuario_apertura']
                            ); ?>

                        </p>


                        <p>

                            <strong>
                                Fecha:
                            </strong>

                            <?= date(
                                'd/m/Y H:i',
                                strtotime(
                                    $caja['fecha_apertura']
                                )
                            ); ?>

                        </p>


                        <p class="mb-0">

                            <strong>
                                Monto inicial:
                            </strong>

                            <span class="fs-5">

                                Gs.

                                <?= number_format(
                                    $caja['monto_inicial'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </span>

                        </p>

                    </div>

                </div>

            </div>


            <!-- CIERRE -->

            <div class="col-md-6 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-header">

                        <strong>

                            <i class="fas fa-lock"></i>

                            Cierre

                        </strong>

                    </div>


                    <div class="card-body">

                        <p>

                            <strong>
                                Usuario:
                            </strong>

                            <?= htmlspecialchars(
                                $caja['usuario_cierre']
                            ); ?>

                        </p>


                        <p>

                            <strong>
                                Fecha:
                            </strong>

                            <?= date(
                                'd/m/Y H:i',
                                strtotime(
                                    $caja['fecha_cierre']
                                )
                            ); ?>

                        </p>


                        <p class="mb-0">

                            <strong>
                                Efectivo contado:
                            </strong>

                            <span class="fs-5">

                                Gs.

                                <?= number_format(
                                    $caja['monto_cierre'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </span>

                        </p>

                    </div>

                </div>

            </div>

        </div>


        <!-- ======================================
             RESUMEN DE CAJA
        ======================================= -->

        <div class="row">

            <div class="col-lg-8">

                <div class="card shadow-sm">

                    <div class="card-header">

                        <strong>

                            <i class="fas fa-chart-bar"></i>

                            Resumen de Caja

                        </strong>

                    </div>


                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table mb-0">

                                <tbody>


                                    <tr>

                                        <td>

                                            Efectivo inicial

                                        </td>

                                        <td class="text-end">

                                            Gs.

                                            <?= number_format(
                                                $resumen['monto_inicial'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>

                                        </td>

                                    </tr>


                                    <tr>

                                        <td>

                                            Ingresos en efectivo

                                        </td>

                                        <td class="text-end">

                                            Gs.

                                            <?= number_format(
                                                $resumen['ingresos_efectivo'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>

                                        </td>

                                    </tr>


                                    <tr>

                                        <td>

                                            Ingresos por transferencia

                                        </td>

                                        <td class="text-end">

                                            Gs.

                                            <?= number_format(
                                                $resumen['ingresos_transferencia'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>

                                        </td>

                                    </tr>


                                    <tr>

                                        <td>

                                            Egresos

                                        </td>

                                        <td class="text-end">

                                            Gs.

                                            <?= number_format(
                                                $resumen['egresos'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>

                                        </td>

                                    </tr>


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
                                                    $resumen['monto_esperado'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>

                                            </strong>

                                        </td>

                                    </tr>


                                    <tr>

                                        <td>

                                            <strong>

                                                EFECTIVO CONTADO

                                            </strong>

                                        </td>

                                        <td class="text-end">

                                            <strong>

                                                Gs.

                                                <?= number_format(
                                                    $resumen['monto_cierre'],
                                                    0,
                                                    ',',
                                                    '.'
                                                ); ?>

                                            </strong>

                                        </td>

                                    </tr>


                                    <tr class="table-light">

                                        <td>

                                            <strong>

                                                DIFERENCIA

                                            </strong>

                                        </td>

                                        <td class="text-end">

                                            <?php

                                            $diferencia =
                                                $resumen['diferencia'];

                                            ?>

                                            <strong
                                                class="
                                                    <?= $diferencia == 0
                                                        ? 'text-success'
                                                        : (
                                                            $diferencia < 0
                                                                ? 'text-danger'
                                                                : 'text-primary'
                                                        );
                                                    ?>
                                                ">

                                                Gs.

                                                <?= number_format(
                                                    $diferencia,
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

                    </div>

                </div>

            </div>


            <!-- ==================================
                 OBSERVACIÓN
            =================================== -->

            <div class="col-lg-4">

                <div class="card shadow-sm">

                    <div class="card-header">

                        <strong>

                            <i class="fas fa-comment"></i>

                            Observación

                        </strong>

                    </div>


                    <div class="card-body">

                        <?php if (
                            !empty(
                                $caja['observacion']
                            )
                        ): ?>

                            <?= nl2br(
                                htmlspecialchars(
                                    $caja['observacion']
                                )
                            ); ?>

                        <?php else: ?>

                            <span class="text-muted">

                                Sin observación.

                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>