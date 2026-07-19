<?php
require_once 'auth_check.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($id > 0) {
        // Obtener el nombre del producto antes de borrarlo
        $res = mysqli_query($conexion, "SELECT nombre FROM productos WHERE id = $id LIMIT 1");
        $nombre_prod = "Producto #$id";
        if ($res && $r = mysqli_fetch_assoc($res)) {
            $nombre_prod = $r['nombre'];
        }

        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                // Registrar en el historial de actividades
                $user_name = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Usuario';
                registrar_actividad($conexion, $user_name, "Eliminó el producto '$nombre_prod' (ID #$id)");

                header("Location: index.php?msg=eliminado");
                exit();
            }
            mysqli_stmt_close($stmt);
        }
    }
}

header("Location: index.php");
exit();
?>