<?php
require_once 'auth_check.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $cantidad = (int)$_POST['cantidad'];
    $precio = (float)$_POST['precio'];

    if (!empty($nombre) && !empty($categoria) && $cantidad >= 0 && $precio >= 0) {
        $sql = "INSERT INTO productos (nombre, categoria, cantidad, precio) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssid", $nombre, $categoria, $cantidad, $precio);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                // Registrar en el historial de actividades
                $user_name = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Usuario';
                registrar_actividad($conexion, $user_name, "Agregó el producto '$nombre' ($cantidad unidades a $$precio)");

                header("Location: index.php?msg=agregado");
                exit();
            }
            mysqli_stmt_close($stmt);
        }
    }

    header("Location: index.php?error=agregar_fallo");
    exit();

} else {
    header("Location: index.php");
    exit();
}
?>