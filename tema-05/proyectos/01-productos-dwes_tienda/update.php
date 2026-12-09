<?php

declare(strict_types=1);

// Cargar configuración, clases y modelo
require_once __DIR__ . '/config/configDB.php';
require_once __DIR__ . '/class/Conexion.php';
require_once __DIR__ . '/class/Producto.php';
require_once __DIR__ . '/models/ProductoModel.php';

try {
    // Id del producto a actualizar
    $id = (int) ($_GET['id'] ?? 0);

    // Datos del formulario
    $nombre = $_POST['nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;
    $precio = (float) ($_POST['precio'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $categoria_id = (int) ($_POST['categoria_id'] ?? 0);

    $producto = new Producto(null, $nombre, $descripcion, $precio, $stock, $categoria_id);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Actualizar el producto
    if ($productoModel->updateProducto($producto, $id)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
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
