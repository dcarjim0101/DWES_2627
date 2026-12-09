<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    // Recibe la conexión
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    // Todos los productos con el nombre de su categoría
    public function obtenerProductos(): mysqli_result
    {
        try {
            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Todas las categorías (array asociativo)
    public function obtenerCategorias(): array
    {
        try {
            $sql = 'SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC';

            return $this->conexion->query($sql)->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Añade un producto
    public function createProducto(Producto $producto): bool
    {
        try {
            $prepare_sql = '
                INSERT INTO productos (
                    id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES (null, ?, ?, ?, ?, ?)
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Devuelve un objeto Producto a partir de su id
    public function readProducto(int $id): ?Producto
    {
        try {
            $prepare_sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id
                FROM productos WHERE id = ? LIMIT 1
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('i', $id);
            $stmt->execute();

            return $stmt->get_result()->fetch_object('Producto');
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Actualiza un producto
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {
            $prepare_sql = '
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Elimina un producto
    public function deleteProducto(int $id): bool
    {
        try {
            $stmt = $this->conexion->prepare('DELETE FROM productos WHERE id = ? LIMIT 1');
            $stmt->bind_param('i', $id);

            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            // Si el producto está en linea_pedido salta esta excepción
            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Productos ordenados por el número de columna (1 a 6)
    public function orderProductos(int $criterio): mysqli_result
    {
        try {
            // Si el criterio no es válido se ordena por id
            if ($criterio < 1 || $criterio > 6) {
                $criterio = 1;
            }

            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY $criterio ASC
            ";

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    // Productos que contienen la expresión en cualquier campo
    public function filterProductos(string $expresion): mysqli_result
    {
        try {
            $sql = "
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(' ',
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ";

            $stmt = $this->conexion->prepare($sql);

            $expresion = '%' . $expresion . '%';
            $stmt->bind_param('s', $expresion);
            $stmt->execute();

            return $stmt->get_result();
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
