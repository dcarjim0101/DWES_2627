<?php

// Clase Producto: sin encapsulamiento (propiedades públicas)
class Producto
{
    public ?int $id;
    public ?string $nombre;
    public ?string $descripcion;
    public ?float $precio;
    public ?int $stock;
    public ?int $categoria_id;

    // Con ?? se conservan los valores que pone fetch_object('Producto')
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id ?? $this->id ?? null;
        $this->nombre = $nombre ?? $this->nombre ?? null;
        $this->descripcion = $descripcion ?? $this->descripcion ?? null;
        $this->precio = $precio ?? $this->precio ?? null;
        $this->stock = $stock ?? $this->stock ?? null;
        $this->categoria_id = $categoria_id ?? $this->categoria_id ?? null;
    }
}
