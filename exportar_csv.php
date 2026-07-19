<?php
require_once 'auth_check.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=inventario_tech_soporte_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8

// Encabezados del CSV
fputcsv($output, array('ID', 'Producto / Servicio', 'Categoría', 'Cantidad', 'Precio ($)', 'Valor Total ($)', 'Estado'));

$sql = "SELECT * FROM productos ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $cantidad = (int)$fila['cantidad'];
        $precio = (float)$fila['precio'];
        $valor_total = $cantidad * $precio;

        $estado = "En Stock";
        if ($cantidad == 0) $estado = "Agotado";
        elseif ($cantidad < 5) $estado = "Bajo Stock";

        fputcsv($output, array(
            $fila['id'],
            $fila['nombre'],
            $fila['categoria'],
            $cantidad,
            number_format($precio, 2, '.', ''),
            number_format($valor_total, 2, '.', ''),
            $estado
        ));
    }
}

fclose($output);
exit();
?>
