<div class="container-fluid">
    <?php if (isset($_SESSION['success'])): ?>
        <div
            id="mensajeSuccess"
            class="alert alert-success alert-dismissible fade show"
            role="alert">

            <?= $_SESSION['success']; ?>
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <!-- ENCABEZADO -->
    <div class="row align-items-center mb-4">
        <div class="col-md-3">
            <h2 class="mb-0">
                Productos
            </h2>
        </div>
        <div class="col-md-5">
            <input
                type="text"
                id="buscarProducto"
                class="form-control"
                placeholder="Buscar por código, código de barras o descripción...">
        </div>
        <div class="col-md-4 text-end">
            <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalProducto">
                <i class="fas fa-plus"></i>
                Nuevo Producto
            </button>
        </div>
    </div>
    <!-- TABULATOR -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div id="tablaProductos"></div>
        </div>
    </div>
</div>
<!-- ===========================
MODAL PRODUCTO
=========================== -->
<div class="modal fade" id="modalProducto" tabindex="-1">
    <div class="modal-dialog">
        <form
            id="frmProducto"
            method="POST"
            action="index.php?page=productos_guardar"
            class="modal-content">
            <input
                type="hidden"
                id="pro_cod"
                name="pro_cod">
            <div class="modal-header">
                <h5 class="modal-title">
                    Nuevo Producto
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">
                        Código Interno
                    </label>
                    <input
                        type="text"
                        name="codigo"
                        class="form-control" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Código de Barras
                    </label>
                    <input
                        type="text"
                        name="codigo_barra"
                        class="form-control"
                        required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Descripción
                    </label>
                    <input
                        type="text"
                        name="descripcion"
                        class="form-control"
                        required autocomplete="off"
                        spellcheck="false">
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Precio
                    </label>
                    <input
                        type="text"
                        id="precio"
                        name="precio"
                        class="form-control"
                        required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Tasa IVA
                    </label>

                    <select
                        name="tasa_iva"
                        id="tasa_iva"
                        class="form-select"
                        required>

                        <option value="10">
                            IVA 10%
                        </option>

                        <option value="5">
                            IVA 5%
                        </option>

                        <option value="E">
                            Exenta
                        </option>

                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button
                    class="btn btn-success"
                    type="submit">
                    <i class="fas fa-save"></i>
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    const productos = <?= json_encode($productos); ?>;
    const table = new Tabulator("#tablaProductos", {
        data: productos,
        index: "pro_cod",
        layout: "fitDataStretch",
        responsiveLayout: "collapse",
        movableColumns: true,
        pagination: true,
        paginationSize: 10,
        paginationSizeSelector: [10, 20, 50, 100],
        paginationCounter: "rows",
        placeholder: "No existen productos registrados.",
        height: "600px",
        columns: [{
                title: "ID",
                field: "pro_cod",
                width: 80,
                hozAlign: "center",
                headerSort: true
            },
            {
                title: "Código",
                field: "codigo",
                headerSort: true
            },
            {
                title: "Código Barra",
                field: "codigo_barra",
                headerSort: true
            },
            {
                title: "Descripción",
                field: "descripcion",
                headerSort: true
            },
            {
                title: "Precio",
                field: "precio",
                hozAlign: "right",
                headerSort: true,
                formatter: function(cell) {
                    return Number(cell.getValue())
                        .toLocaleString("es-PY");
                }
            },
            {
                title: "IVA",
                field: "tasa_iva",
                hozAlign: "center",
                formatter: function(cell) {

                    const valor = cell.getValue();

                    if (valor === "E") {
                        return "Exenta";
                    }

                    return valor + "%";
                }
            },
            {
                title: "Estado",
                field: "activo",
                hozAlign: "center",
                formatter: function(cell) {
                    return cell.getValue() == "S" ?
                        "<span class='badge bg-success'>Activo</span>" :
                        "<span class='badge bg-danger'>Inactivo</span>";
                }
            },
            {
                title: "Acciones",
                hozAlign: "center",
                width: 140,
                formatter: function(cell) {
                    const producto = cell.getRow().getData();
                    let botonEstado = "";
                    if (producto.activo === "S") {
                        botonEstado = `
                <button
                    class="btn btn-danger btn-sm btnEstado"
                    title="Desactivar producto">
                    <i class="fas fa-power-off"></i>
                </button>
            `;
                    } else {
                        botonEstado = `
                <button
                    class="btn btn-success btn-sm btnEstado"
                    title="Activar producto">
                    <i class="fas fa-power-off"></i>
                </button>
            `;
                    }
                    return `
            <button
                class="btn btn-warning btn-sm btnEditar me-1"
                title="Editar producto">
                <i class="fas fa-edit"></i>
            </button>

            ${botonEstado}
        `;
                },
                cellClick: function(e, cell) {
                    const producto = cell.getRow().getData();
                    if (e.target.closest(".btnEditar")) {
                        editarProducto(producto);
                    }
                    if (e.target.closest(".btnEstado")) {
                        cambiarEstado(producto);
                    }
                }
            }
        ]
    });
    new AutoNumeric('#precio', {
        digitGroupSeparator: '.',
        decimalCharacter: ',',
        decimalPlaces: 0,
        currencySymbol: 'Gs. ',
        currencySymbolPlacement: 'p',
        minimumValue: '0'
    });
    const form = document.getElementById("frmProducto");
    form.addEventListener("submit", function() {
        const anElement = AutoNumeric.getAutoNumericElement('#precio');
        document.getElementById("precio").value = anElement.getNumericString();
    });
    const buscar = document.getElementById("buscarProducto");
    buscar.addEventListener("keyup", function() {
        const valor = this.value.toLowerCase();
        table.setFilter(function(data) {
            return (data.descripcion ?? "")
                .toLowerCase()
                .includes(valor) ||
                (data.codigo ?? "")
                .toLowerCase()
                .includes(valor) ||
                (data.codigo_barra ?? "")
                .toLowerCase()
                .includes(valor);
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        const alerta = document.getElementById("mensajeSuccess");
        if (alerta) {
            setTimeout(function() {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alerta);
                bsAlert.close();
            }, 3000); // 3 segundos
        }
    });
    const modalProducto = document.getElementById('modalProducto');
    const txtCodigoBarra = document.querySelector('input[name="codigo_barra"]');
    const txtDescripcion = document.querySelector('input[name="descripcion"]');
    modalProducto.addEventListener('shown.bs.modal', function() {
        txtCodigoBarra.focus();
        txtCodigoBarra.select(); // Si ya tenía un valor, lo selecciona
    });
    txtCodigoBarra.addEventListener("keydown", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            txtDescripcion.focus();
        }
    });
    modalProducto.addEventListener("show.bs.modal", () => {
        if (!modoEdicion) {
            form.reset();
            document.getElementById("pro_cod").value = "";
            AutoNumeric.getAutoNumericElement("#precio").clear();
            document.querySelector(".modal-title").innerText =
                "Nuevo Producto";
        }
    });

    function editarProducto(producto) {
        modoEdicion = true;
        document.getElementById("pro_cod").value =
            producto.pro_cod;
        document.querySelector("[name='codigo']").value =
            producto.codigo ?? "";
        document.querySelector("[name='codigo_barra']").value =
            producto.codigo_barra;
        document.querySelector("[name='descripcion']").value =
            producto.descripcion;
        AutoNumeric
            .getAutoNumericElement("#precio")
            .set(producto.precio);
        document.getElementById("tasa_iva").value =
            producto.tasa_iva ?? "10";
        document.querySelector(".modal-title").innerText =
            "Editar Producto";
        bootstrap.Modal
            .getOrCreateInstance(modalProducto)
            .show();
    }

    function cambiarEstado(producto) {
        const estadoActual = producto.activo === "S" ?
            "Activo" :
            "Inactivo";
        const nuevoEstado = producto.activo === "S" ?
            "Inactivo" :
            "Activo";
        if (!confirm(
                `¿Desea cambiar el estado de "${producto.descripcion}" de ${estadoActual} a ${nuevoEstado}?`
            )) {
            return;
        }
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "index.php?page=productos_estado";
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "pro_cod";
        input.value = producto.pro_cod;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
</script>