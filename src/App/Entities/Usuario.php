<?php

namespace Jugueteria\App\Entities;

use Jugueteria\Core\IEntity;

class Usuario implements IEntity
{
    private ?int $id=null;
    private string $username;
    private string $password;
    private string $role;

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): Usuario
    {
        $this->role = $role;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): Usuario
    {
        $this->password = $password;
        return $this;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): Usuario
    {
        $this->username = $username;
        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Usuario
    {
        $this->id = $id;
        return $this;
    }


    public function toArray(): array
    {
        return [
            'id' => $this?->id,
            'username' => $this->username,
            'password' => $this->password,
            'role' => $this->role
        ];
    }
}