<?php

namespace Jugueteria\App\Entities;

use Jugueteria\Core\IEntity;

class Juguete implements IEntity
{
    private int $id;
    private string $nombre;
    private string $descripcion;
    private float $precio;
    private int $categoria;
    private ?string $imagen = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Juguete
    {
        $this->id = $id;
        return $this;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): Juguete
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): Juguete
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): Juguete
    {
        $this->precio = $precio;
        return $this;
    }

    public function getCategoria(): int
    {
        return $this->categoria;
    }

    public function setCategoria(int $categoria): Juguete
    {
        $this->categoria = $categoria;
        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): Juguete
    {
        $this->imagen = $imagen;
        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio' => $this->precio,
            'categoria' => $this->categoria,
            'imagen' => $this->imagen
        ];
    }
}
