<?php
$venta = $venta ?? [
    'venta_id' => 0,
    'total' => 0,
];
$detalle = $detalle ?? [];
?>
<div class="container-fluid">
    <h2>
        <i class="fas fa-file-invoice"></i>
        Facturación
    </h2>
    <!-- ==========================================
         DATOS DEL CLIENTE
    =========================================== -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-user"></i>
                Datos del Cliente
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- RUC -->
                <div class="col-md-4">
                    <label class="form-label">
                        RUC / C.I.
                    </label>
                    <div class="input-group">
                        <input
                            type="text"
                            id="clienteRuc"
                            class="form-control"
                            placeholder="Ej: 6169646-3"
                            autocomplete="off">
                        <button
                            type="button"
                            id="btnBuscarRuc"
                            class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Buscar
                        </button>
                    </div>
                </div>
                <!-- NOMBRE -->
                <div class="col-md-8">
                    <label class="form-label">
                        Nombre o Razón Social
                    </label>
                    <input
                        type="text"
                        id="clienteNombre"
                        class="form-control"
                        placeholder="Nombre o razón social"
                        autocomplete="off">
                </div>
            </div>
            <!-- MENSAJE -->
            <div
                id="mensajeCliente"
                class="mt-3"
                style="display:none;">
            </div>
        </div>
    </div>
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5>
                Venta
                #<?= $venta['venta_id']; ?>
            </h5>
            <p>
                <strong>Total:</strong>
                Gs.
                <?= number_format(
                    $venta['total'],
                    0,
                    ',',
                    '.'
                ); ?>
            </p>
            <hr>
            <h5>
                Productos
            </h5>
            <?php
            $totales = $totales ?? [
                'total_exenta' => 0,
                'total_gravada_5' => 0,
                'total_gravada_10' => 0,
                'total_iva_5' => 0,
                'total_iva_10' => 0,
                'total_iva' => 0,
                'total' => 0
            ];
            ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>
                            Cantidad
                        </th>
                        <th>
                            Descripción
                        </th>
                        <th>
                            IVA
                        </th>
                        <th class="text-end">
                            Precio
                        </th>
                        <th class="text-end">
                            Subtotal
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalle as $item): ?>
                        <tr>
                            <td>
                                <?= $item['cantidad']; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars(
                                    $item['descripcion']
                                ); ?>
                            </td>
                            <td>
                                <?php
                                if ($item['tasa_iva'] === 'E') {
                                    echo 'Exenta';
                                } else {
                                    echo 'IVA ' .
                                        $item['tasa_iva'] .
                                        '%';
                                }
                                ?>
                            </td>
                            <td class="text-end">
                                Gs.
                                <?= number_format(
                                    $item['precio_unitario'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                            <td class="text-end">
                                Gs.
                                <?= number_format(
                                    $item['subtotal'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        Resumen de IVA
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <strong>
                                Total Exenta
                            </strong>
                            <div>
                                Gs.
                                <?= number_format(
                                    $totales['total_exenta'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>
                                Gravada 5%
                            </strong>
                            <div>
                                Gs.
                                <?= number_format(
                                    $totales['total_gravada_5'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                            <small>
                                IVA:
                                Gs.
                                <?= number_format(
                                    $totales['total_iva_5'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>
                                Gravada 10%
                            </strong>
                            <div>
                                Gs.
                                <?= number_format(
                                    $totales['total_gravada_10'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                            <small>
                                IVA:
                                Gs.
                                <?= number_format(
                                    $totales['total_iva_10'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </small>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <strong>
                                Total IVA
                            </strong>
                            <div class="fs-5">
                                Gs.
                                <?= number_format(
                                    $totales['total_iva'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <strong>
                                Total Factura
                            </strong>
                            <div class="fs-3">
                                Gs.
                                <?= number_format(
                                    $totales['total'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ==========================================
     ACCIONES DE FACTURACIÓN
========================================== -->
            <div>

                <a
                    href="index.php?page=ventas"
                    class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>
                    Volver

                </a>

                <button
                    type="button"
                    id="btnEmitirFactura"
                    class="btn btn-success">

                    <i class="fas fa-file-invoice"></i>
                    Emitir Factura

                </button>

            </div>
        </div>
    </div>
</div>
<script>
    /* ==========================================
       ELEMENTOS
    =========================================== */
    const clienteRuc =
        document.getElementById(
            'clienteRuc'
        );
    const clienteNombre =
        document.getElementById(
            'clienteNombre'
        );
    const btnBuscarRuc =
        document.getElementById(
            'btnBuscarRuc'
        );
    const mensajeCliente =
        document.getElementById(
            'mensajeCliente'
        );
    const btnEmitirFactura =
        document.getElementById(
            'btnEmitirFactura'
        );

    const ventaId =
        <?= (int) $venta['venta_id']; ?>;
    /* ==========================================
       MOSTRAR MENSAJE
    =========================================== */
    function mostrarMensajeCliente(
        mensaje,
        tipo = 'danger'
    ) {
        mensajeCliente.innerHTML = `
            <div class="alert alert-${tipo} mb-0">
                ${mensaje}
            </div>
        `;
        mensajeCliente.style.display =
            'block';
        setTimeout(
            function() {

                mensajeCliente.style.display =
                    'none';
            },
            4000
        );
    }
    /* ==========================================
       BUSCAR RUC
    =========================================== */
    async function buscarClientePorRuc() {
        const ruc =
            clienteRuc.value.trim();
        if (ruc === '') {
            mostrarMensajeCliente(
                'Ingrese un RUC para realizar la búsqueda.'
            );
            clienteRuc.focus();
            return;
        }
        /* LIMPIAR NOMBRE */
        clienteNombre.value = '';
        /* DESHABILITAR BOTÓN */
        btnBuscarRuc.disabled = true;
        btnBuscarRuc.innerHTML = `
            <span
                class="spinner-border spinner-border-sm">
            </span>
            Buscando...
        `;
        try {
            const respuesta =
                await fetch(
                    'index.php?page=cliente_buscar_ruc&ruc=' +
                    encodeURIComponent(ruc)
                );
            const data =
                await respuesta.json();
            if (!data.success) {
                throw new Error(
                    data.mensaje ||
                    'No se encontró información para el RUC ingresado.'
                );
            }
            /* ======================================
               COMPLETAR DATOS
            ======================================= */
            clienteRuc.value =
                data.datos.fullRuc;
            clienteNombre.value =
                data.datos.name;
            mostrarMensajeCliente(
                'Cliente encontrado correctamente.',
                'success'
            );
            clienteNombre.focus();
        } catch (error) {
            console.error(error);
            mostrarMensajeCliente(
                error.message,
                'danger'
            );
            clienteRuc.focus();
        } finally {
            /* RESTAURAR BOTÓN */
            btnBuscarRuc.disabled = false;
            btnBuscarRuc.innerHTML = `
                <i class="fas fa-search"></i>
                Buscar
            `;
        }
    }
    /* ==========================================
       CLICK BUSCAR
    =========================================== */
    btnBuscarRuc.addEventListener(
        'click',
        buscarClientePorRuc
    );
    /* ==========================================
       ENTER EN EL RUC
    =========================================== */
    clienteRuc.addEventListener(
        'keydown',
        function(e) {

            if (e.key === 'Enter') {

                e.preventDefault();

                buscarClientePorRuc();
            }
        }
    );
    /* ==========================================
   EMITIR FACTURA
========================================== */

    btnEmitirFactura.addEventListener(
        'click',
        async function() {

            const ruc =
                clienteRuc.value.trim();

            const nombre =
                clienteNombre.value.trim();

            /* ======================================
               VALIDAR CLIENTE
            ======================================= */

            if (ruc === '') {

                mostrarMensajeCliente(
                    'Debe ingresar el RUC o C.I. del cliente.'
                );

                clienteRuc.focus();

                return;
            }

            if (nombre === '') {

                mostrarMensajeCliente(
                    'Debe ingresar el nombre o razón social del cliente.'
                );

                clienteNombre.focus();

                return;
            }

            /* ======================================
               DESHABILITAR BOTÓN
            ======================================= */

            const boton = this;

            boton.disabled = true;

            boton.innerHTML = `
            <span
                class="spinner-border spinner-border-sm">
            </span>
            Emitiendo...
        `;

            try {

                /* ==================================
                   ENVIAR AL BACKEND
                =================================== */

                const respuesta =
                    await fetch(
                        'index.php?page=factura_emitir', {
                            method: 'POST',

                            headers: {
                                'Content-Type': 'application/json'
                            },

                            body: JSON.stringify({

                                venta_id: ventaId,

                                cliente_documento: ruc,

                                cliente_nombre: nombre

                            })

                        }
                    );

                const data =
                    await respuesta.json();

                /* ==================================
                   VALIDAR RESPUESTA
                =================================== */

                if (!data.success) {

                    throw new Error(
                        data.mensaje ||
                        'No fue posible emitir la factura.'
                    );

                }

               /* ==================================
   FACTURA CORRECTA
================================== */

console.log(
    'Factura generada:',
    data
);


/* ==================================
   VALIDAR FACTURA ID
================================== */

if (!data.factura_id) {

    throw new Error(
        'La factura fue generada, pero no se recibió su identificador.'
    );

}


/* ==================================
   ABRIR IMPRESIÓN
================================== */

window.open(
    'index.php?page=factura_imprimir&factura_id=' +
    data.factura_id,
    '_blank'
);


/* ==================================
   VOLVER A VENTAS
================================== */

window.location.href =
    'index.php?page=ventas';
            } catch (error) {

                console.error(error);

                mostrarMensajeCliente(
                    error.message
                );

                boton.disabled = false;

                boton.innerHTML = `
                <i class="fas fa-file-invoice"></i>
                Emitir Factura
            `;

            }

        }
    );
</script>