<?php

$factura =
    $factura ?? [];

$detalle =
    $detalle ?? [];

$configuracion =
    $configuracion ?? [];


/* ==========================================
   NÚMERO COMPLETO DE FACTURA
========================================== */

$numeroFactura =
    str_pad(
        $factura['establecimiento']
            ?? $configuracion['establecimiento']
            ?? '001',
        3,
        '0',
        STR_PAD_LEFT
    )
    . '-'
    .
    str_pad(
        $factura['punto_expedicion']
            ?? $configuracion['punto_expedicion']
            ?? '001',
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


/* ==========================================
   FORMATEAR FECHAS
========================================== */

$fechaEmision = '';

if (
    !empty(
        $factura['fecha_emision']
    )
) {

    $fechaEmision =
        date(
            'd/m/Y H:i',
            strtotime(
                $factura['fecha_emision']
            )
        );
}


$fechaInicioVigencia = '';

if (
    !empty(
        $configuracion[
            'fecha_inicio_vigencia'
        ]
    )
) {

    $fechaInicioVigencia =
        date(
            'd/m/Y',
            strtotime(
                $configuracion[
                    'fecha_inicio_vigencia'
                ]
            )
        );
}


$fechaFinVigencia = '';

if (
    !empty(
        $configuracion[
            'fecha_fin_vigencia'
        ]
    )
) {

    $fechaFinVigencia =
        date(
            'd/m/Y',
            strtotime(
                $configuracion[
                    'fecha_fin_vigencia'
                ]
            )
        );
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>

        Factura <?= htmlspecialchars(
            $numeroFactura
        ); ?>

    </title>


    <style>

        * {

            box-sizing:
                border-box;

        }


        body {

            margin:
                0;

            padding:
                20px;

            font-family:
                Arial,
                sans-serif;

            font-size:
                12px;

            color:
                #000;

            background:
                #fff;

        }


        .factura {

            width:
                100%;

            max-width:
                950px;

            margin:
                0 auto;

        }


        /* ======================================
           ENCABEZADO
        ====================================== */

        .encabezado {

            display:
                grid;

            grid-template-columns:
                1fr 280px;

            gap:
                20px;

            border-bottom:
                2px solid #000;

            padding-bottom:
                15px;

        }


        .nombre-negocio {

            text-align:
                center;

            font-size:
                20px;

            font-weight:
                bold;

            text-transform:
                uppercase;

            margin-bottom:
                8px;

        }


        .actividad {

            text-align:
                center;

            font-size:
                11px;

            font-weight:
                bold;

            line-height:
                1.5;

        }


        .propietario {

            text-align:
                center;

            margin-top:
                5px;

            font-style:
                italic;

        }


        .direccion {

            text-align:
                center;

            margin-top:
                12px;

        }


        .telefono {

            text-align:
                center;

            margin-top:
                3px;

        }


        .ciudad {

            text-align:
                center;

            margin-top:
                3px;

        }


        .datos-legales {

            border-left:
                1px solid #000;

            padding-left:
                20px;

        }


        .titulo-factura {

            text-align:
                center;

            font-size:
                22px;

            font-weight:
                bold;

            border:
                1px solid #000;

            padding:
                8px;

            margin-bottom:
                10px;

        }


        .numero-factura {

            text-align:
                center;

            font-size:
                19px;

            font-weight:
                bold;

            margin-bottom:
                15px;

        }


        .datos-legales p {

            margin:
                6px 0;

        }


        /* ======================================
           DATOS DE LA FACTURA
        ====================================== */

        .datos-emision {

            margin-top:
                15px;

            border-bottom:
                1px solid #000;

            padding-bottom:
                12px;

        }


        .fila-emision {

            display:
                grid;

            grid-template-columns:
                1fr 1fr;

            gap:
                20px;

            margin-bottom:
                10px;

        }


        /* ======================================
           CLIENTE
        ====================================== */

        .cliente {

            margin-top:
                15px;

            border-bottom:
                1px solid #000;

            padding-bottom:
                15px;

        }


        .cliente-linea {

            margin-bottom:
                10px;

        }


        /* ======================================
           TABLA
        ====================================== */

        .tabla-detalle {

            width:
                100%;

            border-collapse:
                collapse;

            margin-top:
                20px;

        }


        .tabla-detalle th,

        .tabla-detalle td {

            border:
                1px solid #000;

            padding:
                7px;

        }


        .tabla-detalle th {

            text-align:
                center;

            font-weight:
                bold;

        }


        .cantidad {

            width:
                8%;

            text-align:
                center;

        }


        .descripcion {

            width:
                35%;

        }


        .precio {

            width:
                14%;

            text-align:
                right;

        }


        .importe {

            width:
                14%;

            text-align:
                right;

        }


        .derecha {

            text-align:
                right;

        }


        /* ======================================
           TOTALES
        ====================================== */

        .totales {

            width:
                100%;

            margin-top:
                20px;

        }


        .subtotal {

            display:
                flex;

            justify-content:
                flex-end;

            gap:
                30px;

            padding:
                10px 0;

            border-bottom:
                1px solid #000;

        }


        .total-pagar {

            display:
                flex;

            justify-content:
                space-between;

            align-items:
                center;

            font-size:
                16px;

            font-weight:
                bold;

            padding:
                15px 0;

            border-bottom:
                2px solid #000;

        }


        /* ======================================
           LIQUIDACIÓN IVA
        ====================================== */

        .liquidacion {

            margin-top:
                20px;

        }


        .liquidacion h4 {

            margin-bottom:
                10px;

        }


        .tabla-iva {

            width:
                55%;

            border-collapse:
                collapse;

        }


        .tabla-iva th,

        .tabla-iva td {

            border:
                1px solid #000;

            padding:
                7px;

        }


        /* ======================================
           BOTONES
        ====================================== */

        .botones {

            margin-top:
                30px;

            display:
                flex;

            justify-content:
                center;

            gap:
                10px;

        }


        button {

            padding:
                10px 25px;

            cursor:
                pointer;

        }


        /* ======================================
           IMPRESIÓN
        ====================================== */

        @media print {

            body {

                padding:
                    0;

            }


            .factura {

                max-width:
                    none;

            }


            .botones {

                display:
                    none;

            }

        }

    </style>

</head>


<body>

<div class="factura">


    <!-- ======================================
         ENCABEZADO
    ======================================= -->

    <div class="encabezado">


        <!-- ==================================
             DATOS DEL NEGOCIO
        =================================== -->

        <div>


            <div class="nombre-negocio">

                <?= htmlspecialchars(
                    $configuracion[
                        'nombre_negocio'
                    ] ?? ''
                ); ?>

            </div>


            <div class="actividad">

                <?= htmlspecialchars(
                    $configuracion[
                        'actividad'
                    ] ?? ''
                ); ?>

            </div>


            <div class="propietario">

                de <?= htmlspecialchars(
                    $configuracion[
                        'propietario'
                    ] ?? ''
                ); ?>

            </div>


            <div class="direccion">

                <?= htmlspecialchars(
                    $configuracion[
                        'direccion'
                    ] ?? ''
                ); ?>

            </div>


            <div class="telefono">

                Tel.:

                <?= htmlspecialchars(
                    $configuracion[
                        'telefono'
                    ] ?? ''
                ); ?>

            </div>


            <div class="ciudad">

                <?= htmlspecialchars(
                    $configuracion[
                        'ciudad'
                    ] ?? ''
                ); ?>

            </div>


        </div>


        <!-- ==================================
             DATOS LEGALES
        =================================== -->

        <div class="datos-legales">


            <div class="titulo-factura">

                FACTURA

            </div>


            <div class="numero-factura">

                <?= htmlspecialchars(
                    $numeroFactura
                ); ?>

            </div>


            <p>

                <strong>

                    Timbrado N.º:

                </strong>

                <?= htmlspecialchars(
                    $configuracion[
                        'timbrado'
                    ] ?? ''
                ); ?>

            </p>


            <p>

                <strong>

                    Inicio vigencia:

                </strong>

                <?= $fechaInicioVigencia; ?>

            </p>


            <p>

                <strong>

                    Fin vigencia:

                </strong>

                <?= $fechaFinVigencia; ?>

            </p>


            <p>

                <strong>

                    RUC:

                </strong>

                <?= htmlspecialchars(
                    $configuracion[
                        'ruc'
                    ] ?? ''
                ); ?>

            </p>


        </div>

    </div>


    <!-- ======================================
         FECHA Y CONDICIÓN
    ======================================= -->

    <div class="datos-emision">


        <div class="fila-emision">


            <div>

                <strong>

                    Fecha de Emisión:

                </strong>

                <?= $fechaEmision; ?>

            </div>


            <div>

                <strong>

                    Condición de Venta:

                </strong>

                [X] CONTADO

                &nbsp;&nbsp;&nbsp;

                [ ] CRÉDITO

            </div>


        </div>

    </div>


    <!-- ======================================
         CLIENTE
    ======================================= -->

    <div class="cliente">


        <div class="cliente-linea">

            <strong>

                Nombre o Razón Social:

            </strong>

            <?= htmlspecialchars(
                $factura[
                    'cliente_nombre'
                ] ?? ''
            ); ?>

        </div>


        <div class="cliente-linea">

            <strong>

                RUC o C.I.:

            </strong>

            <?= htmlspecialchars(
                $factura[
                    'cliente_documento'
                ] ?? ''
            ); ?>

        </div>


    </div>


    <!-- ======================================
         DETALLE
    ======================================= -->

    <table class="tabla-detalle">


        <thead>

            <tr>

                <th class="cantidad">

                    Cant.

                </th>


                <th class="descripcion">

                    Descripción

                </th>


                <th class="precio">

                    Precio Unit.

                </th>


                <th class="importe">

                    Exentas

                </th>


                <th class="importe">

                    5%

                </th>


                <th class="importe">

                    10%

                </th>

            </tr>

        </thead>


        <tbody>


        <?php foreach (
            $detalle as $item
        ): ?>


            <tr>


                <td class="cantidad">

                    <?= number_format(
                        $item[
                            'cantidad'
                        ] ?? 0,
                        2,
                        ',',
                        '.'
                    ); ?>

                </td>


                <td>

                    <?= htmlspecialchars(
                        $item[
                            'descripcion'
                        ] ?? ''
                    ); ?>

                </td>


                <td class="derecha">

                    Gs.

                    <?= number_format(
                        $item[
                            'precio_unitario'
                        ] ?? 0,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>


                <td class="derecha">

                    <?= number_format(
                        $item[
                            'exenta'
                        ] ?? 0,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>


                <td class="derecha">

                    <?= number_format(
                        $item[
                            'gravada_5'
                        ] ?? 0,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>


                <td class="derecha">

                    <?= number_format(
                        $item[
                            'gravada_10'
                        ] ?? 0,
                        0,
                        ',',
                        '.'
                    ); ?>

                </td>


            </tr>


        <?php endforeach; ?>


        </tbody>


    </table>


    <!-- ======================================
         TOTALES
    ======================================= -->

    <div class="totales">


        <div class="subtotal">

            <strong>

                SUBTOTAL

            </strong>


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

        </div>


        <div class="total-pagar">


            <div>

                TOTAL A PAGAR

            </div>


            <div>

                Gs.

                <?= number_format(
                    $factura[
                        'total'
                    ] ?? 0,
                    0,
                    ',',
                    '.'
                ); ?>

            </div>


        </div>

    </div>


    <!-- ======================================
         LIQUIDACIÓN IVA
    ======================================= -->

    <div class="liquidacion">


        <h4>

            Liquidación del IVA

        </h4>


        <table class="tabla-iva">


            <tr>

                <th>

                    IVA 5%

                </th>

                <th>

                    IVA 10%

                </th>

                <th>

                    TOTAL IVA

                </th>

            </tr>


            <tr>


                <td class="derecha">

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


                <td class="derecha">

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


                <td class="derecha">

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


        </table>


    </div>


    <!-- ======================================
         BOTONES
    ======================================= -->

    <div class="botones">


        <button
            type="button"
            onclick="window.print()">

            🖨 Imprimir

        </button>


        <button
            type="button"
            onclick="window.close()">

            Cerrar

        </button>


    </div>


</div>

</body>

</html>