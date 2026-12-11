<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Id del producto a eliminar
    $id = (int) ($_GET['id'] ?? 0);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Eliminar el producto
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    $productos = $productoModel->obtenerProductos();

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
