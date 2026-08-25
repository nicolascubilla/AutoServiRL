<div class="container-fluid">

    <div class="row align-items-center mb-4">

        <div class="col-md-8">

            <h2 class="mb-0">

                <i class="fas fa-history"></i>

                Historial de Cajas

            </h2>

        </div>


        <div class="col-md-4 text-md-end mt-2 mt-md-0">

            <a
                href="index.php?page=caja"
                class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Volver a Caja

            </a>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-body">

            <?php if (
                !isset($historialCajas) ||
                empty($historialCajas)
            ): ?>

                <div class="alert alert-info mb-0">

                    <i class="fas fa-info-circle"></i>

                    Todavía no existen cajas cerradas.

                </div>

            <?php else: ?>


                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>
                                    Caja
                                </th>

                                <th>
                                    Apertura
                                </th>

                                <th>
                                    Cierre
                                </th>

                                <th>
                                    Usuario Apertura
                                </th>

                                <th>
                                    Usuario Cierre
                                </th>

                                <th class="text-end">
                                    Monto Inicial
                                </th>

                                <th class="text-end">
                                    Monto Cierre
                                </th>

                                <th class="text-center">
                                    Estado
                                </th>

                                <th class="text-center">
                                    Acción
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach (
                                $historialCajas
                                as $caja
                            ): ?>

                                <tr>

                                    <td>

                                        <strong>

                                            #<?= htmlspecialchars(
                                                $caja['caja_id']
                                            ); ?>

                                        </strong>

                                    </td>


                                    <td>

                                        <?= date(
                                            'd/m/Y H:i',
                                            strtotime(
                                                $caja['fecha_apertura']
                                            )
                                        ); ?>

                                    </td>


                                    <td>

                                        <?= $caja['fecha_cierre']
                                            ? date(
                                                'd/m/Y H:i',
                                                strtotime(
                                                    $caja['fecha_cierre']
                                                )
                                            )
                                            : '-';
                                        ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $caja['usuario_apertura']
                                        ); ?>

                                    </td>


                                    <td>

                                        <?= $caja['usuario_cierre']
                                            ? htmlspecialchars(
                                                $caja['usuario_cierre']
                                            )
                                            : '-';
                                        ?>

                                    </td>


                                    <td class="text-end">

                                        Gs.

                                        <?= number_format(
                                            $caja['monto_inicial'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>

                                    </td>


                                    <td class="text-end">

                                        <strong>

                                            Gs.

                                            <?= number_format(
                                                $caja['monto_cierre'],
                                                0,
                                                ',',
                                                '.'
                                            ); ?>

                                        </strong>

                                    </td>


                                    <td class="text-center">

                                        <span
                                            class="badge bg-secondary">

                                            CERRADA

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <!--
                                            El detalle lo
                                            desarrollaremos
                                            en el siguiente paso
                                        -->

                                       <a
    href="index.php?page=caja_detalle&caja_id=<?= $caja['caja_id']; ?>"
    class="btn btn-sm btn-primary">

    <i class="fas fa-eye"></i>

    Ver

</a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>