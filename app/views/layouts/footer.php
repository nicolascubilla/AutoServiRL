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

</body>
</html>