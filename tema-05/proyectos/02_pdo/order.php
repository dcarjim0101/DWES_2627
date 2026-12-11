<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Número de columna por la que se ordena
    $criterio = (int) ($_GET['criterio'] ?? 1);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    $productos = $productoModel->orderProductos($criterio);

    // Mensaje con el criterio aplicado
    $columnas = [1 => 'id', 2 => 'nombre', 3 => 'descripcion', 4 => 'categoria', 5 => 'stock', 6 => 'precio'];
    $notify = 'Productos ordenados por ' . ($columnas[$criterio] ?? 'id');

    require_once __DIR__ . '/views/index.view.php';
} catch (Exception $e) {
    // Mostrar el error
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cerrar la conexión
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
