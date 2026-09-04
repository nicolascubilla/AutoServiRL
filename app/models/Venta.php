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
                 * Resta del stock y devuelve el valor
                 * resultante para registrarlo en el
                 * historial de movimientos.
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
                     RETURNING cantidad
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
                $stockResultante =
                    $stmtStock->fetchColumn();
                if (
                    $stockResultante === false
                ) {
                    throw new Exception(
                        'No fue posible actualizar el stock de: ' .
                        $producto['descripcion']
                    );
                }
                /*
                 * ======================================
                 * REGISTRAR EN HISTORIAL DE MOVIMIENTOS
                 * ======================================
                 */
                $stmtMov =
                    $this->pdo->prepare(
                        "INSERT INTO stock_movimientos
                            (pro_cod, tipo, cantidad,
                             stock_resultante, observacion,
                             usuario_id)
                         VALUES
                            (:pro_cod, 'salida', :cantidad,
                             :stock_resultante, :observacion,
                             :usuario_id)"
                    );
                $stmtMov->execute([
                    ':pro_cod' =>
                        $pro_cod,
                    ':cantidad' =>
                        $cantidad,
                    ':stock_resultante' =>
                        (float) $stockResultante,
                    ':observacion' =>
                        'Venta',
                    ':usuario_id' =>
                        isset($usuario_id)
                            ? (int) $usuario_id
                            : null
                ]);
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
    /**
     * Listar ventas con su estado
     * de facturación.
     *
     * Incluye fecha, cajero, forma de pago,
     * total y si la venta ya fue facturada.
     */
    public function listarConFacturacion()
    {
        $sql = "
            SELECT
                v.venta_id,
                v.fecha_venta,
                v.total,
                v.estado,
                v.caja_id,

                u.nombre_completo AS cajero,

                vp.forma_pago,
                vp.monto AS monto_pagado,

                f.factura_id AS factura_id,
                f.numero_factura,
                f.establecimiento,
                f.punto_expedicion
            FROM ventas v

            INNER JOIN usuarios u
                ON u.id_usuario = v.usuario_id

            LEFT JOIN venta_pagos vp
                ON vp.venta_id = v.venta_id

            LEFT JOIN facturas f
                ON f.venta_id = v.venta_id
               AND f.estado = 'A'

            ORDER BY v.fecha_venta DESC,
                     v.venta_id DESC
        ";

        $stmt =
            $this->pdo->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    /**
     * Anular una venta (reversa completa).
     *
     * Reintegra el stock, registra un movimiento de
     * salida (egreso) en caja para descontar el ingreso
     * de la venta y marca la venta como anulada.
     *
     * Anula una venta. Reintegra el stock, revierte el
     * movimiento de caja y, si la venta tenía factura,
     * anula también esa factura (facturación interna).
     */
    public function anular($venta_id, $usuario_id, $motivo = null)
    {
        $venta_id = (int) $venta_id;

        $this->pdo->beginTransaction();
        try {
            /*
             * 1. OBTENER VENTA
             */
            $sqlVenta = "
                SELECT venta_id, caja_id, total, estado
                FROM ventas
                WHERE venta_id = :venta_id
                FOR UPDATE
            ";
            $stmt = $this->pdo->prepare($sqlVenta);
            $stmt->execute([':venta_id' => $venta_id]);
            $venta = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$venta) {
                throw new Exception('La venta no existe.');
            }
            if ($venta['estado'] === 'A') {
                throw new Exception('La venta ya fue anulada.');
            }

            /*
             * 2. ANULAR TAMBIÉN LAS FACTURAS DE LA VENTA.
             *    La facturación es interna (no se emite a SIFEN),
             *    por lo que al anular la venta se anula su factura
             *    en la misma operación. En la tabla facturas el
             *    estado 'A' significa activa y 'N' significa anulada.
             */
            $sqlFact = "
                UPDATE facturas
                   SET estado = 'N'
                 WHERE venta_id = :venta_id
                   AND estado = 'A'
            ";
            $stmtF = $this->pdo->prepare($sqlFact);
            $stmtF->execute([':venta_id' => $venta_id]);

            /*
             * 3. OBTENER DETALLE
             */
            $sqlDet = "
                SELECT pro_cod, cantidad
                FROM venta_detalle
                WHERE venta_id = :venta_id
            ";
            $stmtD = $this->pdo->prepare($sqlDet);
            $stmtD->execute([':venta_id' => $venta_id]);
            $detalle = $stmtD->fetchAll(PDO::FETCH_ASSOC);

            /*
             * 4. REINTEGRAR STOCK + HISTORIAL
             */
            $sqlStock = "
                UPDATE stock
                   SET cantidad = cantidad + :cant,
                       fecha_actualizacion = CURRENT_TIMESTAMP
                 WHERE pro_cod = :pro_cod
                 RETURNING cantidad
            ";
            $stmtS = $this->pdo->prepare($sqlStock);

            $sqlMov = "
                INSERT INTO stock_movimientos
                    (pro_cod, tipo, cantidad, stock_resultante, observacion, usuario_id)
                VALUES
                    (:pro_cod, 'entrada', :cant, :stock_resultante, :obs, :usuario_id)
            ";
            $stmtMov = $this->pdo->prepare($sqlMov);

            foreach ($detalle as $item) {
                $stmtS->execute([
                    ':cant'    => $item['cantidad'],
                    ':pro_cod' => $item['pro_cod']
                ]);
                $stockResultante = $stmtS->fetchColumn();

                $stmtMov->execute([
                    ':pro_cod'          => $item['pro_cod'],
                    ':cant'             => $item['cantidad'],
                    ':stock_resultante' => $stockResultante,
                    ':obs'              => 'Anulación de venta #' . $venta_id,
                    ':usuario_id'       => $usuario_id
                ]);
            }

            /*
             * 5. FORMA DE PAGO Y MONTO
             */
            $sqlPago = "
                SELECT forma_pago, monto
                FROM venta_pagos
                WHERE venta_id = :venta_id
                LIMIT 1
            ";
            $stmtP = $this->pdo->prepare($sqlPago);
            $stmtP->execute([':venta_id' => $venta_id]);
            $pago = $stmtP->fetch(PDO::FETCH_ASSOC);

            /*
             * 6. MOVIMIENTO DE CAJA (EGRESO) PARA
             *    REVERSAR EL INGRESO DE LA VENTA
             */
            if ($pago && !empty($venta['caja_id'])) {
                $sqlCaja = "
                    INSERT INTO movimientos_caja
                        (caja_id, usuario_id, venta_id, tipo, forma_pago, monto, descripcion)
                    VALUES
                        (:caja_id, :usuario_id, :venta_id, 'E', :forma_pago, :monto, :descripcion)
                ";
                $stmtC = $this->pdo->prepare($sqlCaja);
                $stmtC->execute([
                    ':caja_id'    => $venta['caja_id'],
                    ':usuario_id' => $usuario_id,
                    ':venta_id'   => $venta_id,
                    ':forma_pago' => $pago['forma_pago'],
                    ':monto'      => $pago['monto'],
                    ':descripcion'=> 'Anulación de venta #' . $venta_id
                ]);
            }

            /*
             * 7. MARCAR VENTA ANULADA
             */
            $obs = trim((string) $motivo) !== ''
                ? 'Anulada: ' . trim((string) $motivo)
                : 'Venta anulada';
            $sqlUpd = "
                UPDATE ventas
                   SET estado = 'A',
                       observacion = :obs
                 WHERE venta_id = :venta_id
            ";
            $stmtU = $this->pdo->prepare($sqlUpd);
            $stmtU->execute([
                ':obs'      => $obs,
                ':venta_id' => $venta_id
            ]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}