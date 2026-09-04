<footer class="footer">

    <div class="container-fluid">

        <div class="row align-items-center">

            <div class="col-md-6">

                <small>
                    © 2026 AutoServiRL - Todos los derechos reservados.
                </small>

            </div>

            <div class="col-md-6 text-end">

                <small>

                    Version 1.0

                </small>

            </div>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

const btn = document.getElementById("toggleMenu");
const sidebar = document.getElementById("left-panel");
const overlay = document.getElementById("overlay");
const body = document.body;

function isMobileLayout() {
    return window.innerWidth <= 1024;
}

function closeSidebar() {
    if (sidebar) {
        sidebar.classList.remove("show");
        sidebar.classList.remove("collapsed");
    }
    if (overlay) {
        overlay.classList.remove("show");
    }
    body.classList.remove("sidebar-open-mobile");
    body.classList.remove("sidebar-collapsed");
}

function openMobileSidebar() {
    if (sidebar) {
        sidebar.classList.add("show");
    }
    if (overlay) {
        overlay.classList.add("show");
    }
    body.classList.add("sidebar-open-mobile");
}

if(btn && sidebar){

    btn.addEventListener("click", function(){

        if(isMobileLayout()){

            if (sidebar.classList.contains("show")) {
                closeSidebar();
            } else {
                openMobileSidebar();
            }

        } else {

            const isCollapsed = sidebar.classList.contains("collapsed");
            sidebar.classList.toggle("collapsed");
            body.classList.toggle("sidebar-collapsed", !isCollapsed);
            if (overlay) {
                overlay.classList.remove("show");
            }

        }

    });

    if (overlay) {
        overlay.addEventListener("click", closeSidebar);
    }

}

window.addEventListener("resize", function(){

    if (isMobileLayout()) {
        body.classList.remove("sidebar-collapsed");
        sidebar.classList.remove("collapsed");
        if (!sidebar.classList.contains("show")) {
            if (overlay) {
                overlay.classList.remove("show");
            }
        }
    } else {
        body.classList.remove("sidebar-open-mobile");
        if (overlay) {
            overlay.classList.remove("show");
        }
        sidebar.classList.remove("show");
    }

});

/* ===== Marcar enlace activo según la página actual ===== */
(function () {
    var params = new URLSearchParams(window.location.search);
    var page = params.get("page") || "dashboard";
    var links = document.querySelectorAll('.nav-menu .nav-link');
    links.forEach(function (link) {
        var href = link.getAttribute('href') || '';
        var m = href.match(/[?&]page=([^&]+)/);
        if (m && m[1] === page) {
            link.classList.add('active');
        }
    });
})();
</script>

<!-- Modal de confirmación reutilizable -->
<div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i id="confirmIcono" class="fas fa-question-circle fa-3x text-primary"></i>
                </div>
                <h5 class="mb-1" id="confirmTitulo">Confirmar acción</h5>
                <p class="text-muted mb-0" id="confirmMensaje"></p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="btn btn-light" id="confirmCancelar" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmAceptar">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<script>
/* =====================================================
   Confirmación reutilizable (modal Bootstrap)
   Uso:
       const ok = await confirmar({
           titulo: 'Cambiar estado',
           mensaje: 'Texto descriptivo',
           acepText: 'Sí, confirmar',
           acepClase: 'btn-danger',
           cancelText: 'Cancelar',
           icono: 'fa-trash',          // clase del icono FontAwesome
           iconoClase: 'text-danger'   // color del icono
       });
   Devuelve true si se confirma, false si se cancela.
===================================================== */
window.confirmar = function (opciones) {
    return new Promise(function (resolve) {
        var opts = Object.assign({
            titulo: 'Confirmar acción',
            mensaje: '¿Desea continuar?',
            acepText: 'Confirmar',
            acepClase: 'btn-danger',
            cancelText: 'Cancelar',
            icono: 'fa-question-circle',
            iconoClase: 'text-primary'
        }, opciones || {});

        var modal = document.getElementById('modalConfirmacion');
        var titulo = document.getElementById('confirmTitulo');
        var mensaje = document.getElementById('confirmMensaje');
        var icono = document.getElementById('confirmIcono');
        var btnAceptar = document.getElementById('confirmAceptar');
        var btnCancelar = document.getElementById('confirmCancelar');

        titulo.textContent = opts.titulo;
        mensaje.textContent = opts.mensaje;
        icono.className = 'fas ' + opts.icono + ' fa-3x ' + opts.iconoClase;
        btnAceptar.innerHTML = opts.acepText;
        btnAceptar.className = 'btn ' + opts.acepClase;
        btnCancelar.innerHTML = opts.cancelText;

        var resuelto = false;
        function resolver(valor) {
            if (resuelto) return;
            resuelto = true;
            resolve(valor);
        }

        btnAceptar.onclick = function () { resolver(true); };
        btnCancelar.onclick = function () { resolver(false); };
        modal.addEventListener('hidden.bs.modal', function handler() {
            modal.removeEventListener('hidden.bs.modal', handler);
            resolver(false);
        });

        bootstrap.Modal.getOrCreateInstance(modal).show();
    });
};
</script>

</body>
</html>