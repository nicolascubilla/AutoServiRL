<?php

class FacturacionConfig
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    /**
     * Obtener la configuración actual
     */
    public function obtener()
    {
        $sql = "
            SELECT
                config_id,
                nombre_negocio,
                actividad,
                propietario,
                ruc,
                direccion,
                telefono,
                ciudad,
                timbrado,
                fecha_inicio_vigencia,
                fecha_fin_vigencia,
                establecimiento,
                punto_expedicion,
                ultimo_numero_factura
            FROM facturacion_config
            ORDER BY config_id ASC
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    /**
     * Actualizar configuración
     */
    public function actualizar(
        $config_id,
        $datos
    ) {
        $sql = "
            UPDATE facturacion_config
               SET nombre_negocio = :nombre_negocio,
                   actividad = :actividad,
                   propietario = :propietario,
                   ruc = :ruc,
                   direccion = :direccion,
                   telefono = :telefono,
                   ciudad = :ciudad,
                   timbrado = :timbrado,
                   fecha_inicio_vigencia =
                       :fecha_inicio_vigencia,
                   fecha_fin_vigencia =
                       :fecha_fin_vigencia,
                   establecimiento = :establecimiento,
                   punto_expedicion =
                       :punto_expedicion,
                   ultimo_numero_factura =
                       :ultimo_numero_factura
             WHERE config_id = :config_id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nombre_negocio' =>
                trim($datos['nombre_negocio'] ?? ''),

            ':actividad' =>
                trim($datos['actividad'] ?? ''),

            ':propietario' =>
                trim($datos['propietario'] ?? ''),

            ':ruc' =>
                trim($datos['ruc'] ?? ''),

            ':direccion' =>
                trim($datos['direccion'] ?? ''),

            ':telefono' =>
                trim($datos['telefono'] ?? ''),

            ':ciudad' =>
                trim($datos['ciudad'] ?? ''),

            ':timbrado' =>
                trim($datos['timbrado'] ?? ''),

            ':fecha_inicio_vigencia' =>
                $datos['fecha_inicio_vigencia'] ?? null,

            ':fecha_fin_vigencia' =>
                $datos['fecha_fin_vigencia'] ?? null,

            ':establecimiento' =>
                trim($datos['establecimiento'] ?? ''),

            ':punto_expedicion' =>
                trim($datos['punto_expedicion'] ?? ''),

            ':ultimo_numero_factura' =>
                (int) (
                    $datos['ultimo_numero_factura']
                    ?? 0
                ),

            ':config_id' =>
                $config_id
        ]);
    }
}