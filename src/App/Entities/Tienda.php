<?php

namespace Jugueteria\App\Entities;

use Jugueteria\Core\IEntity;

class Tienda implements IEntity
{
    private ?int $id = null;
    private string $nombre;
    private string $direccion;
    private ?string $imagen = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Tienda
    {
        $this->id = $id;
        return $this;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): Tienda
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getDireccion(): string
    {
        return $this->direccion;
    }

    public function setDireccion(string $direccion): Tienda
    {
        $this->direccion = $direccion;
        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): Tienda
    {
        $this->imagen = $imagen;
        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'direccion' => $this->direccion,
            'imagen' => $this->imagen
        ];
    }
}
