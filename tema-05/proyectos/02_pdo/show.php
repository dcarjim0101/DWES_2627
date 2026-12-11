<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Id del producto a mostrar
    $id = (int) ($_GET['id'] ?? 0);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Producto y categorías
    $producto = $productoModel->readProducto($id);
    $categorias = $productoModel->obtenerCategorias();

    if ($producto === null) {
        throw new Exception('El producto no existe');
    }

    require_once __DIR__ . '/views/show.view.php';
} catch (Exception $e) {
    // Mostrar el error
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cerrar la conexión
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
