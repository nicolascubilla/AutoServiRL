<?php
session_start();
require 'config/database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $sql = "SELECT * FROM usuarios 
            WHERE usuario = :usuario 
            AND estado = 'A'";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($contrasena, $user['contrasena'])) {

        $_SESSION['user_id'] = $user['id_usuario'];
        $_SESSION['usuario'] = $user['usuario'];
        $_SESSION['nombre'] = $user['nombre_completo'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <!-- <link rel="stylesheet" href="adminlte/dist/css/adminlte.min.css"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* Imagen */
        .login-image {
            flex: 1;
            /* AQUÍ ESTÁ EL CAMBIO PRINCIPAL: Se ha quitado el linear-gradient */
            background: url('http://localhost/AUTOSERVIRL/public/assets/images/Autoservi.jpeg');

            background-size: cover;
            background-position: center;
            position: relative;
        }

        .overlay {
            position: absolute;
            bottom: 80px;
            left: 60px;
            /* OJO: Al quitar el filtro oscuro, es posible que 
           el texto blanco ya no sea legible sobre la imagen original. */
            color: white;
        }

        .overlay h1 {
            font-size: 50px;
            font-weight: bold;
        }

        .overlay p {
            font-size: 20px;
        }

        /* Formulario */
        .login-form {
            width: 600px;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .card {
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            border: none;
        }

        .card-body {
            padding: 40px;
        }

        /* Responsive */
        @media(max-width: 992px) {
            .login-image {
                display: none;
            }

            .login-form {
                width: 100%;
            }
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Centra horizontalmente todos los elementos hijos directos */
        }

        /* Asegura que los inputs sigan ocupando el 100% del ancho disponible */
        form .input-group {
            width: 100%;
        }

        /* Opcional: Define un ancho específico para el botón si no quieres que sea gigante */
        form .btn-block {
            width: auto;
            /* Deja de forzar el ancho completo si antes lo hacía */
            min-width: 180px;
            /* Le da un tamaño mínimo elegante */
            padding: 10px 20px;
            /* Le da un mejor espacio interno */
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- Columna izquierda -->
        <div class="login-image">
            <div class="overlay">
                <h1>Autoservi RL</h1>
                <p>Sistema de Gestión y Ventas</p>
            </div>
        </div>

        <!-- Columna derecha -->
        <div class="login-form">

            <div class="card shadow">

                <div class="card-body">

                    <div class="text-center mb-4">
                        <i class="fas fa-shopping-cart fa-3x text-success"></i>
                        <h3 class="mt-2"><b>Bienvenido</b></h3>
                        <p class="text-muted">
                            Inicie sesión para continuar
                        </p>
                    </div>

                    <?php if ($error): ?>
                        <div id="alert-error" class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="input-group mb-3">
                            <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>

                        <div class="input-group mb-4">
                            <input type="password" name="contrasena" class="form-control" placeholder="Contraseña" required>
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>

                        <button class="btn btn-success btn-block">
                            <i class="fas fa-sign-in-alt"></i>
                            Iniciar Sesión
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

<script>
    // Espera a que el DOM esté completamente cargado
    document.addEventListener("DOMContentLoaded", function() {
    const errorMessage = document.getElementById('alert-error');

    if (errorMessage) {
    // Configura el tiempo de espera (4000ms = 4 segundos)
    setTimeout(function() {
    // Añade una transición de desvanecimiento usando CSS básico
    errorMessage.style.transition = "opacity 0.5s ease";
    errorMessage.style.opacity = "0";

    // Elimina el elemento por completo del diseño después de la animación
    setTimeout(function() {
    errorMessage.remove();
    }, 500); // 500ms dura la animación de desvanecimiento

    }, 4000);
    }
    });
    </script>

</html>