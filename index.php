<?php
require_once 'auth_check.php';

// Calcular Métricas del Inventario
$stat_total_productos = 0;
$stat_valor_total = 0.00;
$stat_stock_bajo = 0;

$res_stats = mysqli_query($conexion, "SELECT COUNT(*) as total, SUM(cantidad * precio) as valor_total, SUM(CASE WHEN cantidad < 5 THEN 1 ELSE 0 END) as stock_bajo FROM productos");
if ($res_stats && $row_stats = mysqli_fetch_assoc($res_stats)) {
    $stat_total_productos = $row_stats['total'] ? $row_stats['total'] : 0;
    $stat_valor_total = $row_stats['valor_total'] ? $row_stats['valor_total'] : 0.00;
    $stat_stock_bajo = $row_stats['stock_bajo'] ? $row_stats['stock_bajo'] : 0;
}

// Búsqueda y Filtrados
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$filtro_cat = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';
$filtro_estado = isset($_GET['estado']) ? trim($_GET['estado']) : '';

// Mensajes flash
$msg_success = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'agregado') $msg_success = "Producto agregado exitosamente.";
    if ($_GET['msg'] == 'editado') $msg_success = "Producto actualizado correctamente.";
    if ($_GET['msg'] == 'eliminado') $msg_success = "Producto eliminado del inventario.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - Tech & Soporte</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">

    <!-- Top Navigation Bar -->
    <header class="top-bar">
        <div class="brand">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                <line x1="8" y1="21" x2="16" y2="21"></line>
                <line x1="12" y1="17" x2="12" y2="21"></line>
            </svg>
            <span>Tech & Soporte</span>
        </div>
        <div class="user-menu">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['usuario_nombre'], 0, 1)); ?>
            </div>
            <span class="user-name">Hola, <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-outline-danger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </header>

    <main class="container">

        <?php if (!empty($msg_success)): ?>
            <div class="alert alert-success alert-dismissible animated-fadeIn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span><?php echo htmlspecialchars($msg_success); ?></span>
            </div>
        <?php endif; ?>

        <!-- Dashboard Header & Stats -->
        <div class="dashboard-header">
            <div>
                <h1>Gestión de Inventario y Control</h1>
                <p>Monitorea tu stock, exporta informes y visualiza el historial en tiempo real</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Total Productos</span>
                    <span class="stat-value"><?php echo number_format($stat_total_productos); ?></span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Valor del Inventario</span>
                    <span class="stat-value">$<?php echo number_format($stat_valor_total, 2); ?></span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-warning">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Alertas de Stock Bajo</span>
                    <span class="stat-value <?php echo $stat_stock_bajo > 0 ? 'text-danger' : ''; ?>"><?php echo number_format($stat_stock_bajo); ?></span>
                </div>
            </div>
        </div>

        <!-- Formulario para agregar producto -->
        <div class="card add-product-card">
            <div class="card-header">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                <h3>Registrar Nuevo Producto / Servicio</h3>
            </div>
            <form action="agregar.php" method="POST" class="form-inline">
                <div class="form-group flex-2">
                    <input type="text" name="nombre" placeholder="Nombre del producto o servicio" required>
                </div>
                
                <div class="form-group flex-1">
                    <select name="categoria" required>
                        <option value="" disabled selected>Categoría...</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Periférico">Periférico</option>
                        <option value="Soporte/Reparación">Soporte/Reparación</option>
                    </select>
                </div>

                <div class="form-group flex-1">
                    <input type="number" name="cantidad" placeholder="Cantidad" min="0" required>
                </div>

                <div class="form-group flex-1">
                    <input type="number" step="0.01" name="precio" placeholder="Precio ($)" min="0" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    <span>Guardar</span>
                </button>
            </form>
        </div>

        <!-- Sección de Lista y Búsqueda -->
        <div class="card main-table-card">
            <div class="table-header-bar">
                <div class="table-title-actions">
                    <h2>Lista de Productos</h2>
                    <div class="quick-actions">
                        <a href="exportar_csv.php" class="btn btn-sm btn-outline-success" title="Descargar reporte en CSV">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            <span>Exportar CSV</span>
                        </a>
                        <button type="button" onclick="window.print()" class="btn btn-sm btn-light" title="Imprimir catálogo">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                            <span>Imprimir</span>
                        </button>
                    </div>
                </div>

                <form action="index.php" method="GET" class="search-filter-form">
                    <div class="search-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre...">
                    </div>

                    <select name="categoria" onchange="this.form.submit()">
                        <option value="">Todas las categorías</option>
                        <option value="Hardware" <?php echo $filtro_cat == 'Hardware' ? 'selected' : ''; ?>>Hardware</option>
                        <option value="Periférico" <?php echo $filtro_cat == 'Periférico' ? 'selected' : ''; ?>>Periférico</option>
                        <option value="Soporte/Reparación" <?php echo $filtro_cat == 'Soporte/Reparación' ? 'selected' : ''; ?>>Soporte/Reparación</option>
                    </select>

                    <select name="estado" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        <option value="ok" <?php echo $filtro_estado == 'ok' ? 'selected' : ''; ?>>En Stock</option>
                        <option value="bajo" <?php echo $filtro_estado == 'bajo' ? 'selected' : ''; ?>>Stock Bajo (<5)</option>
                        <option value="agotado" <?php echo $filtro_estado == 'agotado' ? 'selected' : ''; ?>>Agotados (0)</option>
                    </select>

                    <button type="submit" class="btn btn-secondary">Buscar</button>
                    
                    <?php if (!empty($busqueda) || !empty($filtro_cat) || !empty($filtro_estado)): ?>
                        <a href="index.php" class="btn btn-light">Limpiar Filtros</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto / Servicio</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Precio Unit.</th>
                            <th>Estado</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Lógica de filtrado dinámico
                    $where = [];
                    $params = [];
                    $types = "";

                    if (!empty($busqueda)) {
                        $where[] = "nombre LIKE ?";
                        $params[] = "%$busqueda%";
                        $types .= "s";
                    }

                    if (!empty($filtro_cat)) {
                        $where[] = "categoria = ?";
                        $params[] = $filtro_cat;
                        $types .= "s";
                    }

                    if ($filtro_estado == 'ok') {
                        $where[] = "cantidad >= 5";
                    } elseif ($filtro_estado == 'bajo') {
                        $where[] = "cantidad > 0 AND cantidad < 5";
                    } elseif ($filtro_estado == 'agotado') {
                        $where[] = "cantidad = 0";
                    }

                    $sql = "SELECT * FROM productos";
                    if (count($where) > 0) {
                        $sql .= " WHERE " . implode(" AND ", $where);
                    }
                    $sql .= " ORDER BY id DESC";

                    $stmt = mysqli_prepare($conexion, $sql);
                    if (!empty($types)) {
                        mysqli_stmt_bind_param($stmt, $types, ...$params);
                    }
                    mysqli_stmt_execute($stmt);
                    $resultado = mysqli_stmt_get_result($stmt);

                    if (mysqli_num_rows($resultado) > 0) {
                        while($fila = mysqli_fetch_assoc($resultado)) {
                            $cantidad = (int)$fila['cantidad'];
                            
                            // Badge de Estado de Stock
                            if ($cantidad == 0) {
                                $badge_stock = '<span class="status-pill status-out">Agotado</span>';
                                $tr_class = 'row-out';
                            } elseif ($cantidad < 5) {
                                $badge_stock = '<span class="status-pill status-low">Bajo Stock ('.$cantidad.')</span>';
                                $tr_class = 'row-low';
                            } else {
                                $badge_stock = '<span class="status-pill status-ok">En Stock ('.$cantidad.')</span>';
                                $tr_class = '';
                            }

                            // Badge de Categoría
                            $cat_class = 'cat-default';
                            if ($fila['categoria'] == 'Hardware') $cat_class = 'cat-hardware';
                            if ($fila['categoria'] == 'Periférico') $cat_class = 'cat-periferico';
                            if ($fila['categoria'] == 'Soporte/Reparación') $cat_class = 'cat-soporte';

                            echo "<tr class='$tr_class'>
                                    <td>#{$fila['id']}</td>
                                    <td class='font-medium'>".htmlspecialchars($fila['nombre'])."</td>
                                    <td><span class='badge $cat_class'>".htmlspecialchars($fila['categoria'])."</span></td>
                                    <td>{$fila['cantidad']}</td>
                                    <td>$".number_format($fila['precio'], 2)."</td>
                                    <td>$badge_stock</td>
                                    <td class='text-right action-buttons'>
                                        <a href='editar.php?id={$fila['id']}' class='btn-action btn-edit' title='Editar'>
                                            <svg width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'><path d='M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7'></path><path d='M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z'></path></svg>
                                        </a>
                                        <a href='eliminar.php?id={$fila['id']}' class='btn-action btn-delete' onclick=\"return confirm('¿Estás seguro de eliminar este producto?');\" title='Eliminar'>
                                            <svg width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'><polyline points='3 6 5 6 21 6'></polyline><path d='M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2'></path></svg>
                                        </a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center empty-state'>No se encontraron productos registrados.</td></tr>";
                    }
                    mysqli_stmt_close($stmt);
                    ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Seccion Historial de Actividades Recientes -->
        <div class="card history-card">
            <div class="card-header">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <h3>Historial de Actividad Reciente</h3>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Fecha y Hora</th>
                            <th>Usuario</th>
                            <th>Acción Realizada</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $res_h = mysqli_query($conexion, "SELECT * FROM historial ORDER BY id DESC LIMIT 5");
                    if ($res_h && mysqli_num_rows($res_h) > 0) {
                        while ($h = mysqli_fetch_assoc($res_h)) {
                            $fecha_fmt = date("d/m/Y H:i:s", strtotime($h['fecha']));
                            echo "<tr>
                                    <td style='color: var(--text-muted); font-size:13px;'>$fecha_fmt</td>
                                    <td><strong>".htmlspecialchars($h['usuario_nombre'])."</strong></td>
                                    <td>".htmlspecialchars($h['accion'])."</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' class='text-center empty-state'>No hay actividades registradas aún.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>
