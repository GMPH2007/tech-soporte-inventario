<?php
require_once 'conexion.php';

// Verificar si el usuario no ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=no_session");
    exit();
}
?>
