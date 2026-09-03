<?php

require_once 'config/database.php';

class UsuarioController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Verificar e indicar si la contraseña actual es correcta
     * y actualizar con una nueva contraseña (hash).
     */
    public function cambiarContrasena()
    {
        $usuario_id = $_SESSION['user_id'];

        $actual  = (string) ($_POST['actual'] ?? '');
        $nueva   = (string) ($_POST['nueva'] ?? '');
        $repite  = (string) ($_POST['repite'] ?? '');

        // Validaciones
        if ($actual === '' || $nueva === '') {
            $_SESSION['error'] = 'Debe completar todos los campos.';
            header('Location: index.php?page=cambiar_contrasena');
            exit;
        }
        if ($nueva !== $repite) {
            $_SESSION['error'] = 'La nueva contraseña y su confirmación no coinciden.';
            header('Location: index.php?page=cambiar_contrasena');
            exit;
        }
        if (strlen($nueva) < 6) {
            $_SESSION['error'] = 'La nueva contraseña debe tener al menos 6 caracteres.';
            header('Location: index.php?page=cambiar_contrasena');
            exit;
        }

        try {
            // Obtener hash actual
            $sql = "SELECT contrasena FROM usuarios WHERE id_usuario = :id AND estado = 'A'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $usuario_id]);
            $hash = $stmt->fetchColumn();

            if (!$hash || !password_verify($actual, $hash)) {
                $_SESSION['error'] = 'La contraseña actual es incorrecta.';
                header('Location: index.php?page=cambiar_contrasena');
                exit;
            }

            $nuevoHash = password_hash($nueva, PASSWORD_BCRYPT);
            $upd = "UPDATE usuarios SET contrasena = :hash WHERE id_usuario = :id";
            $stmtU = $this->pdo->prepare($upd);
            $stmtU->execute([':hash' => $nuevoHash, ':id' => $usuario_id]);

            $_SESSION['success'] = 'Contraseña actualizada correctamente.';
        } catch (Exception $e) {
            $_SESSION['error'] = 'No fue posible cambiar la contraseña.';
        }

        header('Location: index.php?page=cambiar_contrasena');
        exit;
    }
}
