<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validar campos vacíos
    if (empty($nombre) || empty($usuario) || empty($email) || empty($password)) {
        header("Location: registro.php?error=campos_vacios");
        exit();
    }

    // Validar longitud de contraseña
    if (strlen($password) < 6) {
        header("Location: registro.php?error=clave_corta");
        exit();
    }

    // Comprobar si el usuario ya existe
    $sql_check_user = "SELECT id FROM usuarios WHERE usuario = ? LIMIT 1";
    $stmt_user = mysqli_prepare($conexion, $sql_check_user);
    if ($stmt_user) {
        mysqli_stmt_bind_param($stmt_user, "s", $usuario);
        mysqli_stmt_execute($stmt_user);
        mysqli_stmt_store_result($stmt_user);
        if (mysqli_stmt_num_rows($stmt_user) > 0) {
            mysqli_stmt_close($stmt_user);
            header("Location: registro.php?error=existe_usuario");
            exit();
        }
        mysqli_stmt_close($stmt_user);
    }

    // Comprobar si el email ya existe
    $sql_check_email = "SELECT id FROM usuarios WHERE email = ? LIMIT 1";
    $stmt_email = mysqli_prepare($conexion, $sql_check_email);
    if ($stmt_email) {
        mysqli_stmt_bind_param($stmt_email, "s", $email);
        mysqli_stmt_execute($stmt_email);
        mysqli_stmt_store_result($stmt_email);
        if (mysqli_stmt_num_rows($stmt_email) > 0) {
            mysqli_stmt_close($stmt_email);
            header("Location: registro.php?error=existe_email");
            exit();
        }
        mysqli_stmt_close($stmt_email);
    }

    // Encriptar la contraseña con algoritmo seguro
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar nuevo usuario
    $sql_insert = "INSERT INTO usuarios (nombre, usuario, email, password) VALUES (?, ?, ?, ?)";
    $stmt_insert = mysqli_prepare($conexion, $sql_insert);

    if ($stmt_insert) {
        mysqli_stmt_bind_param($stmt_insert, "ssss", $nombre, $usuario, $email, $password_hash);
        if (mysqli_stmt_execute($stmt_insert)) {
            mysqli_stmt_close($stmt_insert);
            header("Location: login.php?msg=registrado");
            exit();
        }
        mysqli_stmt_close($stmt_insert);
    }

    header("Location: registro.php?error=db_error");
    exit();

} else {
    header("Location: registro.php");
    exit();
}
?>