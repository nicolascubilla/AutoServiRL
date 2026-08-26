<?php

$factura = $factura ?? [];

$detalle = $detalle ?? [];

/* ==========================================
   NÚMERO COMPLETO DE FACTURA
========================================== */

$numeroFactura =
    str_pad(
        $factura['establecimiento'] ?? '0',
        3,
        '0',
        STR_PAD_LEFT
    )
    . '-'
    .
    str_pad(
        $factura['punto_expedicion'] ?? '0',
        3,
        '0',
        STR_PAD_LEFT
    )
    . '-'
    .
    str_pad(
        $factura['numero_factura'] ?? 0,
        7,
        '0',
        STR_PAD_LEFT
    );

?>

<div class="container-fluid">

    <!-- ======================================
         ENCABEZADO
    ======================================= -->

    <div
        class="d-flex justify-content-between
               align-items-center mb-4">

        <div>

            <h2 class="mb-1">

                <i
                    class="fas fa-file-invoice">
                </i>

                Factura

            </h2>

            <small class="text-muted">

                Factura generada correctamente

            </small>

        </div>

        <div class="d-flex justify-content-end gap-2">
             <a
    href="index.php?page=factura_imprimir&factura_id=<?= $factura['factura_id']; ?>"
    target="_blank"
    class="btn btn-primary">

    <i class="fas fa-print"></i>
    Imprimir Factura

</a>


            <a
                href="index.php?page=ventas"
                class="btn btn-secondary">

                <i
                    class="fas fa-arrow-left">
                </i>

                Volver a Ventas

            </a>

        </div>

    </div>


    <!-- ======================================
         FACTURA
    ======================================= -->

    <div
        class="card shadow-sm">

        <div
            class="card-body">

            <!-- ==================================
                 CABECERA
            =================================== -->

            <div class="row mb-4">

                <!-- IZQUIERDA -->

                <div
                    class="col-md-6">

                    <h4 class="mb-3">

                        Factura

                    </h4>

                    <p class="mb-1">

                        <strong>
                            Timbrado:
                        </strong>

                        <?= htmlspecialchars(
                            $factura['timbrado'] ?? ''
                        ); ?>

                    </p>

                    <p class="mb-1">

                        <strong>
                            Fecha de emisión:
                        </strong>

                        <?php

                        if (
                            !empty(
                                $factura[
                                    'fecha_emision'
                                ]
                            )
                        ) {

                            echo date(
                                'd/m/Y H:i',
                                strtotime(
                                    $factura[
                                        'fecha_emision'
                                    ]
                                )
                            );

                        }

                        ?>

                    </p>

                </div>


                <!-- DERECHA -->

                <div
                    class="col-md-6 text-md-end">

                    <h3>

                        <?= $numeroFactura; ?>

                    </h3>

                    <p
                        class="text-muted">

                        Factura N.º

                    </p>

                </div>

            </div>


            <hr>


            <!-- ==================================
                 CLIENTE
            =================================== -->

            <div
                class="row mb-4">

                <div
                    class="col-md-6">

                    <strong>

                        Cliente / Razón Social

                    </strong>

                    <div>

                        <?= htmlspecialchars(
                            $factura[
                                'cliente_nombre'
                            ] ?? ''
                        ); ?>

                    </div>

                </div>


                <div
                    class="col-md-6">

                    <strong>

                        RUC / C.I.

                    </strong>

                    <div>

                        <?= htmlspecialchars(
                            $factura[
                                'cliente_documento'
                            ] ?? ''
                        ); ?>

                    </div>

                </div>

            </div>


            <!-- ==================================
                 DETALLE
            =================================== -->

            <div
                class="table-responsive">

                <table
                    class="table table-bordered
                           align-middle">

                    <thead>

                        <tr>

                            <th
                                class="text-center">

                                Cant.

                            </th>

                            <th>

                                Descripción

                            </th>

                            <th
                                class="text-end">

                                Precio Unit.

                            </th>

                            <th
                                class="text-end">

                                Exenta
                            </th>
                            <th
                                class="text-end">
                                IVA 5%
                            </th>
                            <th
                                class="text-end">
                                IVA 10%
                            </th>
                            <th
                                class="text-end">
                                Subtotal
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (
                            $detalle as $item
                        ): ?>
                            <tr>
                                <td
                                    class="text-center">
                                    <?= number_format(
                                        $item[
                                            'cantidad'
                                        ],
                                        2,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $item[
                                            'descripcion'
                                        ]
                                    ); ?>
                                </td>
                                <td
                                    class="text-end">
                                    Gs.
                                    <?= number_format(
                                        $item[
                                            'precio_unitario'
                                        ],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                                <td
                                    class="text-end">
                                    <?= number_format(
                                        $item[
                                            'exenta'
                                        ],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                                <td
                                    class="text-end">

                                    <?= number_format(
                                        $item[
                                            'gravada_5'
                                        ],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                                <td
                                    class="text-end">
                                    <?= number_format(
                                        $item[
                                            'gravada_10'
                                        ],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>
                                <td
                                    class="text-end">
                                    <strong>
                                        Gs.
                                        <?= number_format(
                                            $item[
                                                'subtotal'
                                            ],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>
                                    </strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- ==================================
                 TOTALES
            =================================== -->
            <div
                class="row justify-content-end mt-4">
                <div
                    class="col-md-5">
                    <table
                        class="table">
                        <tr>
                            <th>
                                Total Exenta
                            </th>
                            <td
                                class="text-end">
                                Gs.
                                <?= number_format(
                                    $factura[
                                        'total_exenta'
                                    ] ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                IVA 5%
                            </th>
                            <td
                                class="text-end">
                                Gs.
                                <?= number_format(
                                    $factura[
                                        'total_iva_5'
                                    ] ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                IVA 10%
                            </th>
                            <td
                                class="text-end">
                                Gs.
                                <?= number_format(
                                    $factura[
                                        'total_iva_10'
                                    ] ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Total IVA
                            </th>
                            <td
                                class="text-end">
                                Gs.
                                <?= number_format(
                                    $factura[
                                        'total_iva'
                                    ] ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                        </tr>
                        <tr
                            class="table-success">
                            <th
                                class="fs-5">
                                TOTAL FACTURA
                            </th>
                            <td
                                class="text-end fs-5">
                                <strong>
                                    Gs.
                                    <?= number_format(
                                        $factura[
                                            'total'
                                        ] ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>