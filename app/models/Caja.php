<?php

class Caja
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Obtener la caja abierta del usuario actual
     */
    public function obtenerCajaAbierta($usuario_id)
    {
        $sql = "
            SELECT
                c.caja_id,
                c.usuario_apertura_id,
                c.fecha_apertura,
                c.monto_inicial,
                c.fecha_cierre,
                c.usuario_cierre_id,
                c.monto_cierre,
                c.monto_esperado,
                c.diferencia,
                c.estado,
                c.observacion,
                u.nombre_completo
            FROM cajas c
            INNER JOIN usuarios u
                ON u.id_usuario = c.usuario_apertura_id
            WHERE c.usuario_apertura_id = :usuario_id
              AND c.estado = 'A'
            ORDER BY c.caja_id DESC
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':usuario_id' => $usuario_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Abrir una nueva caja
     */
    public function abrir($usuario_id, $monto_inicial)
    {
        $sql = "
            INSERT INTO cajas
            (
                usuario_apertura_id,
                monto_inicial
            )
            VALUES
            (
                :usuario_id,
                :monto_inicial
            )
            RETURNING caja_id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':usuario_id' => $usuario_id,
            ':monto_inicial' => $monto_inicial
        ]);

        return $stmt->fetchColumn();
    }


    /**
     * Obtener resumen de la caja
     */
    public function obtenerResumenCaja($caja_id)
    {
        $sql = "
            SELECT

                /* EFECTIVO INICIAL */
                c.monto_inicial,

                /* INGRESOS EN EFECTIVO */
                COALESCE(
                    SUM(
                        CASE
                            WHEN mc.tipo = 'I'
                             AND mc.forma_pago = 'E'
                            THEN mc.monto
                            ELSE 0
                        END
                    ),
                    0
                ) AS ingresos_efectivo,

                /* INGRESOS POR TRANSFERENCIA */
                COALESCE(
                    SUM(
                        CASE
                            WHEN mc.tipo = 'I'
                             AND mc.forma_pago = 'T'
                            THEN mc.monto
                            ELSE 0
                        END
                    ),
                    0
                ) AS ingresos_transferencia,

                /* EGRESOS */
                COALESCE(
                    SUM(
                        CASE
                            WHEN mc.tipo = 'E'
                            THEN mc.monto
                            ELSE 0
                        END
                    ),
                    0
                ) AS egresos

            FROM cajas c

            LEFT JOIN movimientos_caja mc
                ON mc.caja_id = c.caja_id

            WHERE c.caja_id = :caja_id

            GROUP BY
                c.caja_id,
                c.monto_inicial
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':caja_id' => $caja_id
        ]);

        $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resumen) {
            return null;
        }

        /*
         * Convertir valores a enteros
         */
        $monto_inicial =
            (int) $resumen['monto_inicial'];

        $ingresos_efectivo =
            (int) $resumen['ingresos_efectivo'];

        $ingresos_transferencia =
            (int) $resumen['ingresos_transferencia'];

        $egresos =
            (int) $resumen['egresos'];


        /*
         * Calcular efectivo esperado
         *
         * Inicial
         * + ingresos efectivo
         * - egresos
         */
        $monto_esperado =
            $monto_inicial
            + $ingresos_efectivo
            - $egresos;


        /*
         * Agregar valores calculados
         */
        $resumen['monto_inicial'] =
            $monto_inicial;

        $resumen['ingresos_efectivo'] =
            $ingresos_efectivo;

        $resumen['ingresos_transferencia'] =
            $ingresos_transferencia;

        $resumen['egresos'] =
            $egresos;

        $resumen['monto_esperado'] =
            $monto_esperado;


        return $resumen;
    }


    /**
     * Cerrar caja
     */
    public function cerrar(
        $caja_id,
        $usuario_id,
        $monto_cierre,
        $observacion = null
    ) {
        $sql = "
            UPDATE cajas
               SET fecha_cierre = CURRENT_TIMESTAMP,
                   usuario_cierre_id = :usuario_id,
                   monto_cierre = :monto_cierre,
                   estado = 'C',
                   observacion = :observacion
             WHERE caja_id = :caja_id
               AND estado = 'A'
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':usuario_id' => $usuario_id,
            ':monto_cierre' => $monto_cierre,
            ':observacion' => $observacion,
            ':caja_id' => $caja_id
        ]);

        return $stmt->rowCount() > 0;
    }
    /**
 * Obtener historial de cajas cerradas
 */
public function obtenerHistorial()
{
    $sql = "
        SELECT
            c.caja_id,
            c.fecha_apertura,
            c.fecha_cierre,
            c.monto_inicial,
            c.monto_cierre,
            c.estado,
            c.observacion,

            ua.nombre_completo AS usuario_apertura,

            uc.nombre_completo AS usuario_cierre

        FROM cajas c

        INNER JOIN usuarios ua
            ON ua.id_usuario =
                c.usuario_apertura_id

        LEFT JOIN usuarios uc
            ON uc.id_usuario =
                c.usuario_cierre_id

        WHERE c.estado = 'C'

        ORDER BY
            c.fecha_cierre DESC,
            c.caja_id DESC
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll(
        PDO::FETCH_ASSOC
    );
}
/**
 * Obtener detalle de una caja cerrada
 */
public function obtenerDetalle($caja_id)
{
    /*
     * ==========================================
     * 1. DATOS GENERALES DE LA CAJA
     * ==========================================
     */

    $sqlCaja = "
        SELECT
            c.caja_id,
            c.fecha_apertura,
            c.fecha_cierre,
            c.monto_inicial,
            c.monto_cierre,
            c.estado,
            c.observacion,

            ua.nombre_completo AS usuario_apertura,

            uc.nombre_completo AS usuario_cierre

        FROM cajas c

        INNER JOIN usuarios ua
            ON ua.id_usuario =
                c.usuario_apertura_id

        LEFT JOIN usuarios uc
            ON uc.id_usuario =
                c.usuario_cierre_id

        WHERE c.caja_id = :caja_id
          AND c.estado = 'C'

        LIMIT 1
    ";

    $stmtCaja = $this->pdo->prepare(
        $sqlCaja
    );

    $stmtCaja->execute([
        ':caja_id' => $caja_id
    ]);

    $caja = $stmtCaja->fetch(
        PDO::FETCH_ASSOC
    );

    /*
     * Si la caja no existe
     * o no está cerrada
     */
    if (!$caja) {
        return null;
    }


    /*
     * ==========================================
     * 2. RESUMEN DE MOVIMIENTOS
     * ==========================================
     */

    $sqlResumen = "
        SELECT

            COALESCE(
                SUM(
                    CASE
                        WHEN tipo = 'I'
                         AND forma_pago = 'E'
                        THEN monto
                        ELSE 0
                    END
                ),
                0
            ) AS ingresos_efectivo,


            COALESCE(
                SUM(
                    CASE
                        WHEN tipo = 'I'
                         AND forma_pago = 'T'
                        THEN monto
                        ELSE 0
                    END
                ),
                0
            ) AS ingresos_transferencia,


            COALESCE(
                SUM(
                    CASE
                        WHEN tipo = 'E'
                        THEN monto
                        ELSE 0
                    END
                ),
                0
            ) AS egresos

        FROM movimientos_caja

        WHERE caja_id = :caja_id
    ";

    $stmtResumen = $this->pdo->prepare(
        $sqlResumen
    );

    $stmtResumen->execute([
        ':caja_id' => $caja_id
    ]);

    $resumen = $stmtResumen->fetch(
        PDO::FETCH_ASSOC
    );


    /*
     * ==========================================
     * 3. CALCULAR EFECTIVO ESPERADO
     * ==========================================
     */

    $montoEsperado =
        (int) $caja['monto_inicial']
        +
        (int) $resumen['ingresos_efectivo']
        -
        (int) $resumen['egresos'];


    /*
     * ==========================================
     * 4. CALCULAR DIFERENCIA
     * ==========================================
     */

    $diferencia =
        (int) $caja['monto_cierre']
        -
        $montoEsperado;


    /*
     * ==========================================
     * 5. DEVOLVER TODO
     * ==========================================
     */

    return [
        'caja' => $caja,

        'resumen' => [
            'monto_inicial' =>
                (int) $caja['monto_inicial'],

            'ingresos_efectivo' =>
                (int) $resumen['ingresos_efectivo'],

            'ingresos_transferencia' =>
                (int) $resumen['ingresos_transferencia'],

            'egresos' =>
                (int) $resumen['egresos'],

            'monto_esperado' =>
                $montoEsperado,

            'monto_cierre' =>
                (int) $caja['monto_cierre'],

            'diferencia' =>
                $diferencia
        ]
    ];
}
}