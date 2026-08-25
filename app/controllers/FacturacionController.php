<?php

require_once
    'app/models/FacturacionConfig.php';


class FacturacionController
{
    private $model;


    public function __construct($pdo)
    {
        $this->model =
            new FacturacionConfig($pdo);
    }


    /**
     * Mostrar configuración de facturación
     */
    public function index()
    {
        return $this->model->obtener();
    }


    /**
     * Actualizar configuración
     */
    public function actualizar($datos)
    {
        $config_id =
            (int) (
                $datos['config_id'] ?? 0
            );


        if ($config_id <= 0) {

            $_SESSION['error'] =
                'Configuración no válida.';

            header(
                'Location: index.php?page=facturacion_config'
            );

            exit;
        }


        $resultado =
            $this->model->actualizar(
                $config_id,
                $datos
            );


        if ($resultado) {

            $_SESSION['success'] =
                'Configuración de facturación actualizada correctamente.';

        } else {

            $_SESSION['error'] =
                'No fue posible actualizar la configuración.';

        }


        header(
            'Location: index.php?page=facturacion_config'
        );

        exit;
    }
}