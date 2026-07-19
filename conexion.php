<?php
// Prevenir errores de "Headers already sent" durante las redirecciones
if (!ob_get_level()) {
    ob_start();
}

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de los parámetros de conexión
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "db_inventario";

// Conexión inicial al servidor MySQL
$conexion = @mysqli_connect($host, $usuario, $password);

if (!$conexion) {
    die("<div style='font-family:sans-serif; padding:20px; background:#fee; color:#c00; border-radius:8px; margin:20px;'>
        <h3>Error de conexión a MySQL</h3>
        <p>No se pudo conectar al servidor MySQL en <strong>$host</strong>. Por favor verifica que Apache y MySQL estén ejecutándose en XAMPP/WAMP.</p>
        <p><small>" . mysqli_connect_error() . "</small></p>
    </div>");
}

// Crear la base de datos si no existe
$sql_db = "CREATE DATABASE IF NOT EXISTS `$base_datos` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
mysqli_query($conexion, $sql_db);

// Seleccionar la base de datos
mysqli_select_db($conexion, $base_datos);
mysqli_set_charset($conexion, "utf8mb4");

// Auto-crear tabla de usuarios si no existe
$tabla_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
mysqli_query($conexion, $tabla_usuarios);

// Asegurar que el usuario 'admin' exista con la contraseña 'admin123'
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$check_admin = mysqli_query($conexion, "SELECT id FROM usuarios WHERE usuario = 'admin' LIMIT 1");

if (mysqli_num_rows($check_admin) == 0) {
    $stmt_admin = mysqli_prepare($conexion, "INSERT INTO usuarios (nombre, usuario, email, password) VALUES ('Administrador', 'admin', 'admin@techsoporte.com', ?)");
    if ($stmt_admin) {
        mysqli_stmt_bind_param($stmt_admin, "s", $admin_pass);
        mysqli_stmt_execute($stmt_admin);
        mysqli_stmt_close($stmt_admin);
    }
} else {
    // Garantizar que admin123 siempre funcione
    $stmt_admin_update = mysqli_prepare($conexion, "UPDATE usuarios SET password = ? WHERE usuario = 'admin'");
    if ($stmt_admin_update) {
        mysqli_stmt_bind_param($stmt_admin_update, "s", $admin_pass);
        mysqli_stmt_execute($stmt_admin_update);
        mysqli_stmt_close($stmt_admin_update);
    }
}

// Auto-crear tabla de productos si no existe
$tabla_productos = "CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    cantidad INT NOT NULL DEFAULT 0,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
mysqli_query($conexion, $tabla_productos);

// Auto-crear tabla de historial de actividades
$tabla_historial = "CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_nombre VARCHAR(100) NOT NULL,
    accion VARCHAR(255) NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";
mysqli_query($conexion, $tabla_historial);

// Función auxiliar para registrar actividad en el historial
function registrar_actividad($conexion, $usuario_nombre, $accion) {
    $stmt = mysqli_prepare($conexion, "INSERT INTO historial (usuario_nombre, accion) VALUES (?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $usuario_nombre, $accion);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>