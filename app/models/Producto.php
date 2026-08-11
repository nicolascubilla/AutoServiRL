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
        $sql = "SELECT * FROM productos ORDER BY pro_cod DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertar($data)
    {
        $sql = "INSERT INTO productos (codigo, codigo_barra, descripcion, precio, activo)
            VALUES (:codigo, :codigo_barra, :descripcion, :precio, 'S')";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindParam(':codigo', $data['codigo']);
        $stmt->bindParam(':codigo_barra', $data['codigo_barra']);
        $stmt->bindParam(':descripcion', $data['descripcion']);
        $stmt->bindParam(':precio', $data['precio']);

        return $stmt->execute();
    }

    public function actualizar($data)
{
    $sql = "UPDATE productos
               SET codigo = :codigo,
                   codigo_barra = :codigo_barra,
                   descripcion = :descripcion,
                   precio = :precio
             WHERE pro_cod = :pro_cod";

    $stmt = $this->pdo->prepare($sql);

    $stmt->bindParam(':codigo', $data['codigo']);
    $stmt->bindParam(':codigo_barra', $data['codigo_barra']);
    $stmt->bindParam(':descripcion', $data['descripcion']);
    $stmt->bindParam(':precio', $data['precio']);
    $stmt->bindParam(':pro_cod', $data['pro_cod']);

    return $stmt->execute();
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

    $stmt->bindParam(":pro_cod",$pro_cod);

    return $stmt->execute();
}
}
