<?php
class Stock
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Lista todos los productos (activos e inactivos) con su stock actual.
     */
    public function listar()
    {
        $sql = "
            SELECT
                p.pro_cod,
                p.codigo,
                p.codigo_barra,
                p.descripcion,
                p.precio,
                p.activo,
                COALESCE(s.cantidad, 0)     AS cantidad,
                COALESCE(s.stock_minimo, 0) AS stock_minimo,
                COALESCE(s.fecha_actualizacion, NULL) AS fecha_actualizacion
            FROM productos p
            LEFT JOIN stock s
                ON s.pro_cod = p.pro_cod
            ORDER BY p.pro_cod DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene el stock actual de un producto.
     */
    public function obtener($pro_cod)
    {
        $sql = "
            SELECT s.pro_cod, s.cantidad, s.stock_minimo
            FROM stock s
            WHERE s.pro_cod = :pro_cod
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pro_cod' => $pro_cod]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Registra una entrada o salida de stock y lo guarda en el historial.
     *
     * $tipo = 'entrada' suma; 'salida' resta (validando stock suficiente).
     * $observacion es opcional.
     */
    public function registrarMovimiento($pro_cod, $tipo, $cantidad, $observacion = null, $usuario_id = null)
    {
        $pro_cod = (int) $pro_cod;
        $cantidad = (float) $cantidad;

        if ($pro_cod <= 0 || $cantidad <= 0) {
            throw new Exception('Datos de movimiento inválidos.');
        }
        if (!in_array($tipo, ['entrada', 'salida'], true)) {
            throw new Exception('Tipo de movimiento inválido.');
        }

        $this->pdo->beginTransaction();
        try {
            $stock_resultante = null;

            if ($tipo === 'salida') {
                // Verificar stock suficiente
                $sqlChk = "
                    SELECT cantidad FROM stock
                    WHERE pro_cod = :pro_cod
                    FOR UPDATE
                ";
                $stmtChk = $this->pdo->prepare($sqlChk);
                $stmtChk->execute([':pro_cod' => $pro_cod]);
                $actual = $stmtChk->fetchColumn();

                if ($actual === false) {
                    // No existe fila de stock
                    throw new Exception('El producto no tiene stock registrado.');
                }
                $actual = (float) $actual;
                if ($actual < $cantidad) {
                    throw new Exception(
                        'Stock insuficiente. Disponible: ' . $actual
                    );
                }

                $sql = "
                    UPDATE stock
                       SET cantidad = cantidad - :cantidad,
                           fecha_actualizacion = CURRENT_TIMESTAMP
                     WHERE pro_cod = :pro_cod
                ";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    ':cantidad' => $cantidad,
                    ':pro_cod'  => $pro_cod
                ]);
                $stock_resultante = $actual - $cantidad;
            } else {
                // Entrada: si existe, suma; si no, crea la fila.
                $sql = "
                    INSERT INTO stock (pro_cod, cantidad, fecha_actualizacion)
                    VALUES (:pro_cod, :cantidad, CURRENT_TIMESTAMP)
                    ON CONFLICT (pro_cod) DO UPDATE SET
                        cantidad = stock.cantidad + EXCLUDED.cantidad,
                        fecha_actualizacion = CURRENT_TIMESTAMP
                    RETURNING cantidad
                ";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    ':pro_cod'  => $pro_cod,
                    ':cantidad' => $cantidad
                ]);
                $stock_resultante = (float) $stmt->fetchColumn();
            }

            // Registrar en el historial de movimientos
            $sqlHist = "
                INSERT INTO stock_movimientos
                    (pro_cod, tipo, cantidad, stock_resultante, observacion, usuario_id)
                VALUES
                    (:pro_cod, :tipo, :cantidad, :stock_resultante, :observacion, :usuario_id)
            ";
            $stmtHist = $this->pdo->prepare($sqlHist);
            $stmtHist->execute([
                ':pro_cod'          => $pro_cod,
                ':tipo'             => $tipo,
                ':cantidad'         => $cantidad,
                ':stock_resultante' => $stock_resultante,
                ':observacion'      => $observacion,
                ':usuario_id'       => $usuario_id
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

    /**
     * Devuelve el historial de movimientos de un producto.
     */
    public function historial($pro_cod)
    {
        $sql = "
            SELECT
                m.mov_id,
                m.tipo,
                m.cantidad,
                m.stock_resultante,
                m.observacion,
                m.fecha_movimiento,
                COALESCE(u.nombre_completo, 'Sistema') AS usuario
            FROM stock_movimientos m
            LEFT JOIN usuarios u ON u.id_usuario = m.usuario_id
            WHERE m.pro_cod = :pro_cod
            ORDER BY m.fecha_movimiento DESC, m.mov_id DESC
            LIMIT 100
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':pro_cod' => (int) $pro_cod]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Actualiza el stock mínimo de un producto.
     */
    public function actualizarMinimo($pro_cod, $stock_minimo)
    {
        $pro_cod = (int) $pro_cod;
        $stock_minimo = (float) $stock_minimo;

        if ($pro_cod <= 0 || $stock_minimo < 0) {
            throw new Exception('Datos de stock mínimo inválidos.');
        }

        $sql = "
            INSERT INTO stock (pro_cod, cantidad, stock_minimo)
            VALUES (:pro_cod, 0, :stock_minimo)
            ON CONFLICT (pro_cod) DO UPDATE SET
                stock_minimo = EXCLUDED.stock_minimo
        ";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':pro_cod'      => $pro_cod,
            ':stock_minimo' => $stock_minimo
        ]);
    }
}
