<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = trim($_POST['usuario']);
    $password_input = trim($_POST['password']);

    if (empty($usuario_input) || empty($password_input)) {
        header("Location: login.php?error=campos_vacios");
        exit();
    }

    // Buscar por nombre de usuario o por email
    $sql = "SELECT id, nombre, usuario, password FROM usuarios WHERE usuario = ? OR email = ? LIMIT 1";
    $stmt = mysqli_prepare($conexion, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $usuario_input, $usuario_input);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if ($fila = mysqli_fetch_assoc($resultado)) {
            // Verificación segura de contraseña
            if (password_verify($password_input, $fila['password'])) {
                // Autenticación exitosa -> Guardar datos en sesión
                $_SESSION['usuario_id'] = $fila['id'];
                $_SESSION['usuario_nombre'] = $fila['nombre'];
                $_SESSION['usuario_username'] = $fila['usuario'];

                header("Location: index.php");
                exit();
            }
        }
        mysqli_stmt_close($stmt);
    }

    // Si falló la verificación o no existe el usuario
    header("Location: login.php?error=credenciales");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
