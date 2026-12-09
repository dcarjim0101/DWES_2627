<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Categorías para el desplegable
    $categorias = $productoModel->obtenerCategorias();

    // Producto vacío
    $producto = new Producto();

    require_once __DIR__ . '/views/new.view.php';
} catch (Exception $e) {
    // Mostrar el error
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cerrar la conexión
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
