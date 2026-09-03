<?php

class Factura
{
    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    /**
     * Obtener cabecera de una venta
     * que será utilizada para generar
     * una factura.
     */
    public function obtenerVentaParaFacturar(
        $venta_id
    ) {
        $sql = "
            SELECT
                v.*
            FROM ventas v
            WHERE v.venta_id = :venta_id
            LIMIT 1
        ";


        $stmt =
            $this->pdo->prepare($sql);


        $stmt->execute([
            ':venta_id' => $venta_id
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Obtener detalle de productos
     * de la venta.
     */
    public function obtenerDetalleVenta(
        $venta_id
    ) {
        $sql = "
            SELECT
                vd.venta_id,
                vd.pro_cod,
                vd.cantidad,
                vd.precio_unitario,
                vd.subtotal,

                p.codigo,
                p.codigo_barra,
                p.descripcion,
                 p.tasa_iva

            FROM venta_detalle vd

            INNER JOIN productos p
                ON p.pro_cod = vd.pro_cod

            WHERE vd.venta_id = :venta_id

            ORDER BY vd.pro_cod
        ";


        $stmt =
            $this->pdo->prepare($sql);


        $stmt->execute([
            ':venta_id' => $venta_id
        ]);


        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
    /**
     * Verificar si una venta ya tiene factura.
     */
    public function ventaYaFacturada(
        $venta_id
    ) {
        $sql = "
        SELECT factura_id
        FROM facturas
        WHERE venta_id = :venta_id
          AND estado = 'A'
        LIMIT 1";

        $stmt =
            $this->pdo->prepare($sql);

        $stmt->execute([
            ':venta_id' => $venta_id
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }
    /**
     * Guardar factura y su detalle.
     */
    public function guardarFactura(
        $datos,
        $configuracion
    ) {

        try {

            /* ======================================
           INICIAR TRANSACCIÓN
        ======================================= */

            $this->pdo->beginTransaction();

            /* ======================================
           DATOS RECIBIDOS
        ======================================= */

            $venta_id =
                (int) $datos['venta_id'];

            $cliente_documento =
                trim(
                    $datos['cliente_documento']
                );

            $cliente_nombre =
                trim(
                    $datos['cliente_nombre']
                );

            /* ======================================
           VALIDAR VENTA
        ======================================= */

            $venta =
                $this->obtenerVentaParaFacturar(
                    $venta_id
                );

            if (!$venta) {

                throw new Exception(
                    'No se encontró la venta.'
                );
            }

            /* ======================================
           VERIFICAR FACTURA EXISTENTE
        ======================================= */

            $facturaExistente =
                $this->ventaYaFacturada(
                    $venta_id
                );

            if ($facturaExistente) {

                throw new Exception(
                    'Esta venta ya fue facturada.'
                );
            }

            /* ======================================
           OBTENER DETALLE
        ======================================= */

            $detalle =
                $this->obtenerDetalleVenta(
                    $venta_id
                );

            if (!$detalle) {

                throw new Exception(
                    'La venta no tiene productos.'
                );
            }

            /* ======================================
           INICIALIZAR TOTALES
        ======================================= */

            $total_exenta = 0;

            $total_iva_5 = 0;

            $total_iva_10 = 0;

            $total_iva = 0;

            $total_factura = 0;

            $detalleFactura = [];

            /* ======================================
           RECORRER PRODUCTOS
        ======================================= */

            foreach ($detalle as $item) {

                $subtotal =
                    (int) $item['subtotal'];

                $tasa_iva =
                    $item['tasa_iva'];

                $exenta = 0;

                $gravada_5 = 0;

                $gravada_10 = 0;

                /* ==================================
               EXENTA
            =================================== */

                if ($tasa_iva === 'E') {

                    $exenta =
                        $subtotal;

                    $total_exenta +=
                        $subtotal;
                }

                /* ==================================
               IVA 5%
            =================================== */ elseif ($tasa_iva === '5') {

                    $gravada_5 =
                        $subtotal;

                    /*
                 * IVA incluido:
                 * IVA = Total / 21
                 */

                    $iva_5 =
                        round(
                            $subtotal / 21
                        );

                    $total_iva_5 +=
                        $iva_5;
                }

                /* ==================================
               IVA 10%
            =================================== */ elseif ($tasa_iva === '10') {

                    $gravada_10 =
                        $subtotal;

                    /*
                 * IVA incluido:
                 * IVA = Total / 11
                 */

                    $iva_10 =
                        round(
                            $subtotal / 11
                        );

                    $total_iva_10 +=
                        $iva_10;
                } else {

                    throw new Exception(
                        'La tasa de IVA del producto no es válida.'
                    );
                }

                $total_factura +=
                    $subtotal;

                $detalleFactura[] = [

                    'pro_cod' =>
                    $item['pro_cod'],

                    'descripcion' =>
                    $item['descripcion'],

                    'cantidad' =>
                    $item['cantidad'],

                    'precio_unitario' =>
                    $item['precio_unitario'],

                    'exenta' =>
                    $exenta,

                    'gravada_5' =>
                    $gravada_5,

                    'gravada_10' =>
                    $gravada_10,

                    'subtotal' =>
                    $subtotal
                ];
            }

            /* ======================================
           TOTAL IVA
        ======================================= */

            $total_iva =
                $total_iva_5 +
                $total_iva_10;

            /* ======================================
           VALIDAR TOTAL
        ======================================= */

            if (
                $total_factura !=
                (int) $venta['total']
            ) {

                throw new Exception(
                    'El total de la factura no coincide con el total de la venta.'
                );
            }

          /* ======================================
   OBTENER PRÓXIMO NÚMERO DE FACTURA
====================================== */

$ultimoNumero =
    (int) (
        $configuracion[
            'ultimo_numero_factura'
        ] ?? 0
    );

$numeroFactura =
    $ultimoNumero + 1;
            /* ======================================
           INSERTAR CABECERA
        ======================================= */

            $sqlFactura = "
            INSERT INTO facturas (
                venta_id,
                numero_factura,
                establecimiento,
                punto_expedicion,
                timbrado,
                cliente_nombre,
                cliente_documento,
                condicion_venta,
                total,
                total_exenta,
                total_iva_5,
                total_iva_10,
                total_iva
            )
            VALUES (
                :venta_id,
                :numero_factura,
                :establecimiento,
                :punto_expedicion,
                :timbrado,
                :cliente_nombre,
                :cliente_documento,
                'C',
                :total,
                :total_exenta,
                :total_iva_5,
                :total_iva_10,
                :total_iva
            )
            RETURNING factura_id
        ";

            $stmtFactura =
                $this->pdo->prepare(
                    $sqlFactura
                );

            $stmtFactura->execute([

                ':venta_id' =>
                $venta_id,

                ':numero_factura' =>
                $numeroFactura,

                ':establecimiento' =>
                $configuracion['establecimiento'],

                ':punto_expedicion' =>
                $configuracion['punto_expedicion'],

                ':timbrado' =>
                $configuracion['timbrado'],

                ':cliente_nombre' =>
                $cliente_nombre,

                ':cliente_documento' =>
                $cliente_documento,

                ':total' =>
                $total_factura,

                ':total_exenta' =>
                $total_exenta,

                ':total_iva_5' =>
                $total_iva_5,

                ':total_iva_10' =>
                $total_iva_10,

                ':total_iva' =>
                $total_iva

            ]);

            $factura_id =
                $stmtFactura
                ->fetchColumn();

            /* ======================================
           INSERTAR DETALLE
        ======================================= */

            $sqlDetalle = "
            INSERT INTO factura_detalle (
                factura_id,
                pro_cod,
                descripcion,
                cantidad,
                precio_unitario,
                exenta,
                gravada_5,
                gravada_10,
                subtotal
            )
            VALUES (
                :factura_id,
                :pro_cod,
                :descripcion,
                :cantidad,
                :precio_unitario,
                :exenta,
                :gravada_5,
                :gravada_10,
                :subtotal
            )
        ";

            $stmtDetalle =
                $this->pdo->prepare(
                    $sqlDetalle
                );

            foreach (
                $detalleFactura as $item
            ) {

                $stmtDetalle->execute([

                    ':factura_id' =>
                    $factura_id,

                    ':pro_cod' =>
                    $item['pro_cod'],

                    ':descripcion' =>
                    $item['descripcion'],

                    ':cantidad' =>
                    $item['cantidad'],

                    ':precio_unitario' =>
                    $item['precio_unitario'],

                    ':exenta' =>
                    $item['exenta'],

                    ':gravada_5' =>
                    $item['gravada_5'],

                    ':gravada_10' =>
                    $item['gravada_10'],

                    ':subtotal' =>
                    $item['subtotal']
                ]);
            }


/* ======================================
   ACTUALIZAR ÚLTIMO NÚMERO UTILIZADO
====================================== */

$sqlActualizarNumero = "
    UPDATE facturacion_config
    SET ultimo_numero_factura =
        :ultimo_numero_factura
    WHERE config_id =
        :config_id
";

$stmtActualizarNumero =
    $this->pdo->prepare(
        $sqlActualizarNumero
    );

$stmtActualizarNumero->execute([

    ':ultimo_numero_factura' =>
        $numeroFactura,

    ':config_id' =>
        $configuracion['config_id']

]);
            /* ======================================
           CONFIRMAR TRANSACCIÓN
        ======================================= */

            $this->pdo->commit();

            /* ======================================
           RETORNAR RESULTADO
        ======================================= */

            return [

                'success' => true,

                'factura_id' =>
                $factura_id,

                'numero_factura' =>
                $numeroFactura,

                'total' =>
                $total_factura

            ];
        } catch (Exception $e) {

            /* ======================================
           DESHACER TRANSACCIÓN
        ======================================= */

            if (
                $this->pdo->inTransaction()
            ) {

                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
    
    /**
     * Calcular los totales de IVA
     * de una factura.
     *
     * Los precios de venta ya incluyen IVA.
     */
    public function calcularTotalesFactura(
        $detalle
    ) {
        $total_exenta = 0;

        $total_gravada_5 = 0;
        $total_gravada_10 = 0;

        $total_iva_5 = 0;
        $total_iva_10 = 0;

        $total = 0;

        foreach ($detalle as $item) {

            $subtotal =
                (int) $item['subtotal'];

            $tasa_iva =
                $item['tasa_iva'];

            /*
         * ==============================
         * TOTAL GENERAL
         * ==============================
         */
            $total += $subtotal;

            /*
         * ==============================
         * EXENTA
         * ==============================
         */
            if ($tasa_iva === 'E') {

                $total_exenta +=
                    $subtotal;

                continue;
            }

            /*
         * ==============================
         * IVA 5%
         *
         * El precio ya incluye IVA.
         *
         * IVA = Total / 21
         * Gravada = Total - IVA
         * ==============================
         */
            if ($tasa_iva === '5') {

                $iva =
                    (int) round(
                        $subtotal / 21
                    );

                $gravada =
                    $subtotal - $iva;

                $total_gravada_5 +=
                    $gravada;

                $total_iva_5 +=
                    $iva;

                continue;
            }

            /*
         * ==============================
         * IVA 10%
         *
         * El precio ya incluye IVA.
         *
         * IVA = Total / 11
         * Gravada = Total - IVA
         * ==============================
         */
            if ($tasa_iva === '10') {

                $iva =
                    (int) round(
                        $subtotal / 11
                    );

                $gravada =
                    $subtotal - $iva;

                $total_gravada_10 +=
                    $gravada;

                $total_iva_10 +=
                    $iva;
            }
        }

        /*
     * ==============================
     * TOTAL IVA
     * ==============================
     */
        $total_iva =
            $total_iva_5 +
            $total_iva_10;

        return [
            'total_exenta' =>
            $total_exenta,

            'total_gravada_5' =>
            $total_gravada_5,

            'total_gravada_10' =>
            $total_gravada_10,

            'total_iva_5' =>
            $total_iva_5,

            'total_iva_10' =>
            $total_iva_10,

            'total_iva' =>
            $total_iva,

            'total' =>
            $total
        ];
    }

    /**
     * Obtener una factura por su ID.
     */
    public function obtenerFactura(
        $factura_id
    ) {
        $sql = "
        SELECT
            f.*
        FROM facturas f
        WHERE f.factura_id = :factura_id
        LIMIT 1
    ";

        $stmt =
            $this->pdo->prepare(
                $sql
            );

        $stmt->execute([
            ':factura_id' =>
            $factura_id
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }
    /**
 * Obtener el detalle de una factura.
 */
public function obtenerDetalleFactura(
    $factura_id
) {
    $sql = "
        SELECT
            fd.*
        FROM factura_detalle fd
        WHERE fd.factura_id = :factura_id
        ORDER BY fd.factura_detalle_id
    ";

    $stmt =
        $this->pdo->prepare(
            $sql
        );

    $stmt->execute([
        ':factura_id' =>
            $factura_id
    ]);

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}

/**
 * Listar facturas emitidas.
 *
 * Devuelve la cabecera de cada factura
 * junto con datos del cliente y numeración,
 * ordenadas desde la más reciente.
 */
public function listar()
{
    $sql = "
        SELECT
            f.factura_id,
            f.venta_id,
            f.numero_factura,
            f.establecimiento,
            f.punto_expedicion,
            f.timbrado,
            f.cliente_nombre,
            f.cliente_documento,
            f.condicion_venta,
            f.total,
            f.total_exenta,
            f.total_iva,
            f.fecha_emision,
            f.estado
        FROM facturas f
        ORDER BY f.fecha_emision DESC,
                 f.factura_id DESC
    ";

    $stmt =
        $this->pdo->prepare(
            $sql
        );

    $stmt->execute();

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}
}
