<?php

class Venta
{
    private $pdo;


    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    /**
     * Obtener caja abierta del usuario
     */
    public function obtenerCajaAbierta($usuario_id)
    {
        $sql = "
            SELECT
                caja_id,
                usuario_apertura_id,
                fecha_apertura,
                monto_inicial,
                estado
            FROM cajas
            WHERE usuario_apertura_id = :usuario_id
              AND estado = 'A'
            ORDER BY caja_id DESC
            LIMIT 1
        ";


        $stmt =
            $this->pdo->prepare($sql);


        $stmt->execute([
            ':usuario_id' => $usuario_id
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Buscar producto por código de barras
     */
    public function buscarPorCodigoBarra(
        $codigo_barra
    ) {
        $sql = "
            SELECT
                pro_cod,
                codigo,
                codigo_barra,
                descripcion,
                precio
            FROM productos
            WHERE codigo_barra = :codigo_barra
              AND activo = 'S'
            LIMIT 1
        ";


        $stmt =
            $this->pdo->prepare($sql);


        $stmt->execute([
            ':codigo_barra' =>
                trim($codigo_barra)
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Registrar venta completa
     */
    public function guardarVenta(
        $usuario_id,
        $carrito,
        $forma_pago,
        $monto_recibido
    ) {

        /*
         * ==========================================
         * INICIAR TRANSACCIÓN
         * ==========================================
         */

        $this->pdo->beginTransaction();


        try {

            /*
             * ==========================================
             * 1. OBTENER CAJA ABIERTA
             * ==========================================
             */

            $sqlCaja = "
                SELECT
                    caja_id
                FROM cajas
                WHERE caja_id = (
                    SELECT caja_id
                    FROM cajas
                    WHERE usuario_apertura_id = :usuario_id
                      AND estado = 'A'
                    ORDER BY caja_id DESC
                    LIMIT 1
                )
                FOR UPDATE
            ";


            $stmtCaja =
                $this->pdo->prepare($sqlCaja);


            $stmtCaja->execute([
                ':usuario_id' => $usuario_id
            ]);


            $caja =
                $stmtCaja->fetch(
                    PDO::FETCH_ASSOC
                );


            if (!$caja) {

                throw new Exception(
                    'No existe una caja abierta.'
                );
            }


            $caja_id =
                (int) $caja['caja_id'];


            /*
             * ==========================================
             * 2. INSERTAR CABECERA DE VENTA
             *
             * Todavía no conocemos el total.
             * Lo calcularemos con los precios reales
             * de la base de datos.
             * ==========================================
             */

            $sqlVenta = "
                INSERT INTO ventas
                (
                    caja_id,
                    usuario_id,
                    total,
                    estado
                )
                VALUES
                (
                    :caja_id,
                    :usuario_id,
                    0,
                    'P'
                )
                RETURNING venta_id
            ";


            $stmtVenta =
                $this->pdo->prepare(
                    $sqlVenta
                );


            $stmtVenta->execute([
                ':caja_id' =>
                    $caja_id,

                ':usuario_id' =>
                    $usuario_id
            ]);


            $venta_id =
                (int) $stmtVenta->fetchColumn();


            /*
             * ==========================================
             * 3. PREPARAR INSERT DETALLE
             * ==========================================
             */

            $sqlDetalle = "
                INSERT INTO venta_detalle
                (
                    venta_id,
                    pro_cod,
                    cantidad,
                    precio_unitario,
                    subtotal
                )
                VALUES
                (
                    :venta_id,
                    :pro_cod,
                    :cantidad,
                    :precio_unitario,
                    :subtotal
                )
            ";


            $stmtDetalle =
                $this->pdo->prepare(
                    $sqlDetalle
                );


            /*
             * ==========================================
             * 4. PROCESAR CADA PRODUCTO
             * ==========================================
             */

            $total = 0;


            foreach ($carrito as $item) {

                $pro_cod =
                    (int) (
                        $item['pro_cod'] ?? 0
                    );


                $cantidad =
                    (float) (
                        $item['cantidad'] ?? 0
                    );


                if (
                    $pro_cod <= 0 ||
                    $cantidad <= 0
                ) {

                    throw new Exception(
                        'Producto o cantidad inválida.'
                    );
                }


                /*
                 * ======================================
                 * BUSCAR PRODUCTO Y BLOQUEAR STOCK
                 *
                 * FOR UPDATE evita que dos ventas
                 * modifiquen simultáneamente el mismo
                 * stock.
                 * ======================================
                 */

 $sqlProducto = "
    SELECT
        p.pro_cod,
        p.descripcion,
        p.precio,
        s.cantidad AS stock
    FROM productos p
    INNER JOIN stock s
        ON s.pro_cod = p.pro_cod
    WHERE p.pro_cod = :pro_cod
      AND p.activo = 'S'
    FOR UPDATE OF s
";

                $stmtProducto =
                    $this->pdo->prepare(
                        $sqlProducto
                    );


                $stmtProducto->execute([
                    ':pro_cod' => $pro_cod
                ]);


                $producto =
                    $stmtProducto->fetch(
                        PDO::FETCH_ASSOC
                    );


                if (!$producto) {

                    throw new Exception(
                        'Uno de los productos ya no está disponible.'
                    );
                }


              /*
 * ======================================
 * VALIDACIÓN DE STOCK
 *
 * Actualmente el sistema no controla
 * existencias.
 *
 * Pendiente para futura implementación.
 * ======================================
 */
                $stock =
                    $producto['stock'] !== null
                        ? (float) $producto['stock']
                        : 0;


                if ($stock < $cantidad) {

                    throw new Exception(
                        'Stock insuficiente para: ' .
                        $producto['descripcion'] .
                        '. Disponible: ' .
                        $stock
                    );
                }


                /*
                 * ======================================
                 * PRECIO REAL DE BASE DE DATOS
                 * ======================================
                 */

                $precio =
                    (int) $producto['precio'];


                /*
                 * ======================================
                 * SUBTOTAL
                 * ======================================
                 */

                $subtotal =
                    $cantidad * $precio;


                $total += $subtotal;


                /*
                 * ======================================
                 * INSERTAR DETALLE
                 * ======================================
                 */

                $stmtDetalle->execute([

                    ':venta_id' =>
                        $venta_id,

                    ':pro_cod' =>
                        $pro_cod,

                    ':cantidad' =>
                        $cantidad,

                    ':precio_unitario' =>
                        $precio,

                    ':subtotal' =>
                        $subtotal
                ]);


              /*
 * ======================================
 * ACTUALIZACIÓN DE STOCK
 *
 * Actualmente deshabilitado.
 *
 * Se implementará cuando el negocio
 * necesite controlar existencias.
 * ======================================
 */

                $sqlStock = "
                    UPDATE stock
                       SET cantidad =
                           cantidad - :cantidad,
                           fecha_actualizacion =
                           CURRENT_TIMESTAMP
                     WHERE pro_cod = :pro_cod
                       AND cantidad >= :cantidad
                ";


                $stmtStock =
                    $this->pdo->prepare(
                        $sqlStock
                    );


                $stmtStock->execute([

                    ':cantidad' =>
                        $cantidad,

                    ':pro_cod' =>
                        $pro_cod
                ]);


                if (
                    $stmtStock->rowCount() === 0
                ) {

                    throw new Exception(
                        'No fue posible actualizar el stock de: ' .
                        $producto['descripcion']
                    );
                }
            }


            

            /*
             * ==========================================
             * 5. VALIDAR TOTAL
             * ==========================================
             */

            if ($total <= 0) {

                throw new Exception(
                    'El total de la venta debe ser mayor a cero.'
                );
            }


            /*
             * ==========================================
             * 6. ACTUALIZAR TOTAL DE VENTA
             * ==========================================
             */

            $sqlActualizarVenta = "
                UPDATE ventas
                   SET total = :total
                 WHERE venta_id = :venta_id
            ";


            $stmtActualizarVenta =
                $this->pdo->prepare(
                    $sqlActualizarVenta
                );


            $stmtActualizarVenta->execute([

                ':total' =>
                    $total,

                ':venta_id' =>
                    $venta_id
            ]);


            /*
             * ==========================================
             * 7. VALIDAR PAGO
             * ==========================================
             */

            if ($forma_pago === 'E') {

                if (
                    $monto_recibido < $total
                ) {

                    throw new Exception(
                        'El monto recibido es menor al total.'
                    );
                }


                $monto_pago =
                    $total;


                $vuelto =
                    $monto_recibido - $total;

            } else {

                /*
                 * Transferencia
                 *
                 * Debe cubrir exactamente el total.
                 */

                $monto_pago =
                    $total;

                $vuelto = 0;
            }


           /*
 * ==========================================
 * INSERTAR PAGO
 * ==========================================
 */

$sqlPago = "
    INSERT INTO venta_pagos
    (
        venta_id,
        forma_pago,
        monto
    )
    VALUES
    (
        :venta_id,
        :forma_pago,
        :monto
    )
";

$stmtPago = $this->pdo->prepare($sqlPago);

$stmtPago->execute([

    ':venta_id' => $venta_id,

    ':forma_pago' => $forma_pago,

    ':monto' => $monto_pago

]);

            /*
             * ==========================================
             * 9. REGISTRAR MOVIMIENTO DE CAJA
             *
             * I = Ingreso
             * ==========================================
             */

            $descripcionMovimiento =
                $forma_pago === 'E'
                    ? 'Venta en efectivo'
                    : 'Venta por transferencia';


            $sqlMovimiento = "
                INSERT INTO movimientos_caja
                (
                    caja_id,
                    usuario_id,
                    venta_id,
                    tipo,
                    forma_pago,
                    monto,
                    descripcion
                )
                VALUES
                (
                    :caja_id,
                    :usuario_id,
                    :venta_id,
                    'I',
                    :forma_pago,
                    :monto,
                    :descripcion
                )
            ";


            $stmtMovimiento =
                $this->pdo->prepare(
                    $sqlMovimiento
                );


            $stmtMovimiento->execute([

                ':caja_id' =>
                    $caja_id,

                ':usuario_id' =>
                    $usuario_id,

                ':venta_id' =>
                    $venta_id,

                ':forma_pago' =>
                    $forma_pago,

                ':monto' =>
                    $monto_pago,

                ':descripcion' =>
                    $descripcionMovimiento
            ]);


            /*
             * ==========================================
             * 10. CONFIRMAR TODO
             * ==========================================
             */

            $this->pdo->commit();


            return [

                'venta_id' =>
                    $venta_id,

                'total' =>
                    $total,

                'vuelto' =>
                    $vuelto
            ];


        } catch (Exception $e) {

            /*
             * ==========================================
             * DESHACER TODO
             * ==========================================
             */

            if (
                $this->pdo->inTransaction()
            ) {

                $this->pdo->rollBack();
            }


            throw $e;
        }
    }
}