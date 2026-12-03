<?php

namespace Jugueteria\App\Entities;

use Jugueteria\Core\IEntity;

class Categoria implements IEntity
{
    private ?int $id = null;
    private string $nombre;
    private int $num_juguetes;

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): Categoria
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getNumJuguetes(): int
    {
        return $this->num_juguetes;
    }

    public function setNumJuguetes(int $num_juguetes): Categoria
    {
        $this->num_juguetes = $num_juguetes;
        return $this;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'num_juguetes' => $this->num_juguetes
        ];
    }
}
