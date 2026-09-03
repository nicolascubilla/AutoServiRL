<?php
class Producto
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    public function listar()
    {
        $sql = "
            SELECT
                p.*,
                COALESCE(s.cantidad, 0)     AS cantidad,
                COALESCE(s.stock_minimo, 0) AS stock_minimo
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
     * Inserta el producto y crea/actualiza su fila de stock inicial.
     * Retorna el pro_cod del producto recién creado.
     */
    public function insertar($data)
    {
        $cantidad = (float) ($data['cantidad'] ?? 0);
        $stock_minimo = (float) ($data['stock_minimo'] ?? 0);

        $this->pdo->beginTransaction();
        try {
            $sql = "
            INSERT INTO productos
            (
                codigo,
                codigo_barra,
                descripcion,
                precio,
                tasa_iva,
                activo
            )
            VALUES
            (
                :codigo,
                :codigo_barra,
                :descripcion,
                :precio,
                :tasa_iva,
                'S'
            )
            RETURNING pro_cod
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':codigo', $data['codigo']);
            $stmt->bindParam(':codigo_barra', $data['codigo_barra']);
            $stmt->bindParam(':descripcion', $data['descripcion']);
            $stmt->bindParam(':precio', $data['precio']);
            $stmt->bindParam(':tasa_iva', $data['tasa_iva']);
            $stmt->execute();

            $pro_cod = (int) $stmt->fetchColumn();

            $this->upsertStock($pro_cod, $cantidad, $stock_minimo);

            $this->pdo->commit();
            return $pro_cod;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Actualiza el producto y su stock mínimo.
     * La cantidad no se modifica aquí (se gestiona en el módulo de Stock).
     */
    public function actualizar($data)
    {
        $pro_cod = (int) $data['pro_cod'];
        $stock_minimo = (float) ($data['stock_minimo'] ?? 0);

        $this->pdo->beginTransaction();
        try {
            $sql = "
            UPDATE productos
               SET codigo = :codigo,
                   codigo_barra = :codigo_barra,
                   descripcion = :descripcion,
                   precio = :precio,
                   tasa_iva = :tasa_iva
             WHERE pro_cod = :pro_cod
        ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':codigo', $data['codigo']);
            $stmt->bindParam(':codigo_barra', $data['codigo_barra']);
            $stmt->bindParam(':descripcion', $data['descripcion']);
            $stmt->bindParam(':precio', $data['precio']);
            $stmt->bindParam(':tasa_iva', $data['tasa_iva']);
            $stmt->bindParam(':pro_cod', $data['pro_cod']);
            $stmt->execute();

            $this->upsertStock($pro_cod, null, $stock_minimo);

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
     * Inserta o actualiza la fila de stock del producto.
     * Si $cantidad es null, no se toca la cantidad existente.
     */
    private function upsertStock($pro_cod, $cantidad, $stock_minimo)
    {
        $sql = "
            INSERT INTO stock (pro_cod, cantidad, stock_minimo)
            VALUES (:pro_cod, COALESCE(:cantidad, 0), :stock_minimo)
            ON CONFLICT (pro_cod) DO UPDATE SET
                stock_minimo = EXCLUDED.stock_minimo
                " . ($cantidad !== null ? ", cantidad = EXCLUDED.cantidad" : "") . "
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':pro_cod', $pro_cod, PDO::PARAM_INT);
        $stmt->bindValue(':cantidad', $cantidad, PDO::PARAM_STR);
        $stmt->bindValue(':stock_minimo', $stock_minimo, PDO::PARAM_STR);
        $stmt->execute();
    }
    public function cambiarEstado($pro_cod)
    {
        $sql = "UPDATE productos
               SET activo =
                    CASE
                        WHEN activo='S' THEN 'N'
                        ELSE 'S'
                    END
             WHERE pro_cod=:pro_cod";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(":pro_cod", $pro_cod);
        return $stmt->execute();
    }
}
