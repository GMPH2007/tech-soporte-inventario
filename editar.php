<?php
require_once 'auth_check.php';

$mensaje = "";
$error = "";

// 1. Si es POST, procesamos la actualización del producto
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $cantidad = (int)$_POST['cantidad'];
    $precio = (float)$_POST['precio'];

    if (empty($nombre) || empty($categoria) || $cantidad < 0 || $precio < 0) {
        $error = "Por favor ingresa datos válidos.";
    } else {
        $sql_update = "UPDATE productos SET nombre = ?, categoria = ?, cantidad = ?, precio = ? WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $sql_update);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssidi", $nombre, $categoria, $cantidad, $precio, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                // Registrar en el historial de actividades
                $user_name = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Usuario';
                registrar_actividad($conexion, $user_name, "Editó el producto #$id ('$nombre')");

                header("Location: index.php?msg=editado");
                exit();
            } else {
                $error = "Error al actualizar el producto en la base de datos.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// 2. Si es GET, cargamos los datos del producto
$id_producto = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_producto <= 0) {
    header("Location: index.php");
    exit();
}

$sql_get = "SELECT * FROM productos WHERE id = ? LIMIT 1";
$stmt_get = mysqli_prepare($conexion, $sql_get);
mysqli_stmt_bind_param($stmt_get, "i", $id_producto);
mysqli_stmt_execute($stmt_get);
$resultado = mysqli_stmt_get_result($stmt_get);
$producto = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt_get);

if (!$producto) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Tech & Soporte</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">

    <!-- Top Navigation Bar -->
    <header class="top-bar">
        <div class="brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
            <span>Tech & Soporte</span>
        </div>
        <div class="user-menu">
            <span class="user-name">Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-outline-danger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                Salir
            </a>
        </div>
    </header>

    <main class="container">
        <div class="page-header flex-header">
            <div>
                <h1>Editar Producto #<?php echo $producto['id']; ?></h1>
                <p>Modifica los detalles del artículo en el inventario</p>
            </div>
            <a href="index.php" class="btn btn-secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Volver al Inventario
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <div class="card form-card">
            <form action="editar.php" method="POST" class="grid-form">
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

                <div class="form-group">
                    <label for="nombre">Nombre del Producto / Servicio</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" required>
                        <option value="Hardware" <?php echo ($producto['categoria'] == 'Hardware') ? 'selected' : ''; ?>>Hardware</option>
                        <option value="Periférico" <?php echo ($producto['categoria'] == 'Periférico') ? 'selected' : ''; ?>>Periférico</option>
                        <option value="Soporte/Reparación" <?php echo ($producto['categoria'] == 'Soporte/Reparación') ? 'selected' : ''; ?>>Soporte/Reparación</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad en Stock</label>
                    <input type="number" id="cantidad" name="cantidad" value="<?php echo $producto['cantidad']; ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio ($)</label>
                    <input type="number" step="0.01" id="precio" name="precio" value="<?php echo $producto['precio']; ?>" min="0" required>
                </div>

                <div class="form-actions span-2">
                    <a href="index.php" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
