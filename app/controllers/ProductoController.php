<?php

require_once 'app/models/Producto.php';

class ProductoController
{
    private $model;

    public function __construct($pdo)
    {
        $this->model = new Producto($pdo);
    }

    public function listar()
    {
        return $this->model->listar();
    }
    public function guardar($datos)
{
    if (empty($datos["pro_cod"])) {

        $this->model->insertar($datos);
        $_SESSION["success"] = "Producto registrado correctamente.";

    } else {

        $this->model->actualizar($datos);
        $_SESSION["success"] = "Producto actualizado correctamente.";

    }
    header("Location: index.php?page=productos");
    exit;
}
    public function cambiarEstado($pro_cod)
    {
        $this->model->cambiarEstado($pro_cod);

        $_SESSION["success"] = "Estado del producto actualizado correctamente.";

        header("Location: index.php?page=productos");
        exit;
    }
}
