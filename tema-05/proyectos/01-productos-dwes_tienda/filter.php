<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Expresión a buscar
    $expresion = trim($_GET['expresion'] ?? '');

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    $productos = $productoModel->filterProductos($expresion);

    // Mensaje con la expresión buscada
    $notify = 'Productos filtrados por: ' . htmlspecialchars($expresion);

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
