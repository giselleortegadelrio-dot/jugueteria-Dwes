<?php

namespace Jugueteria\Core;

use Jugueteria\Core\IEntity;
use \PDO;
use \PDOException;
use Jugueteria\Exceptions\QueryException;

class QueryBuilder
{
    private PDO $pdo;

    public function __construct(
        protected readonly string $table = '',
        protected readonly string $classEntity = '',
    )
    {
        $this->pdo = App::getConnection();
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM $this->table";
        try {
            $statement = $this->pdo->prepare($sql);
            $statement->execute();
            return $statement->fetchAll(
                PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE,
                $this->classEntity
            );
        } catch (PDOException $e) {
            throw new QueryException("No se han podido obtener los datos de {$table}");
        }
    }

    public function findBy(array $filters = [], array $order = []): array
    {
        if (empty($filters))
            return $this->findAll();

        $sql = "SELECT * FROM $this->table WHERE ";

        $sql .= implode(
            ' AND ',
            array_map(
                fn($key) => " $key LIKE CONCAT('%', :$key, '%')",
                array_keys($filters)
            )
        );
        if (!empty($order)) {
            $sql .= ' ORDER BY ' . implode(', ', array_map(
                    fn($key, $value) => "$key $value",
                    array_keys($order),
                    array_values($order)
                ));
        }


        try {
            $statement = $this->pdo->prepare($sql);
            $statement->execute($filters);
            return $statement->fetchAll(
                PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE,
                $this->classEntity
            );
        } catch (PDOException $e) {
            throw new QueryException("No se han podido obtener los datos de {$this->table}");
        }
    }

    public function findOneBy(array $filtros): ?object
    {
        $resultado = $this->findBy($filtros);
        return $resultado[0] ?? null;
    }

    public function find(int $id)
    {
        $sql = "SELECT * FROM $this->table WHERE id = :id";
        try {
            $statement = $this->pdo->prepare($sql);
            $parameters = ['id' => $id];
            $statement->execute($parameters);

            $statement->setFetchMode(PDO::FETCH_CLASS, $this->classEntity);
            return $statement->fetch();
        } catch (PDOException $e) {
            throw new QueryException("No se han podido obtener los datos de {$this->table}");
        }
    }

    public function update(IEntity $entity)
    {
        $arrEntity = $entity->toArray();

        $strArray = implode(
            ", ",
            array_map(
                fn($key, $value) => "$key = :$key",
                array_filter(
                    array_keys($arrEntity), fn($key) => $key !== 'id'
                )
            )
        );

        $sql = "UPDATE $this->table SET $strArray WHERE id = :id";

        try {
            $statement = $this->pdo->prepare($sql);
            $result = $statement->execute($arrEntity);
            if ($result === false)
                throw new QueryException("No se han podido actualizar los datos de {$this->table}");
        } catch (PDOException $e) {
            throw new QueryException("No se han podido obtener los datos de {$this->table}");
        }
    }

    public function insert(IEntity $entity): void
    {
        $arrEntity = $entity->toArray();
        unset($arrEntity['id']);

        $strKeys = implode(
            ", ",
            array_keys($arrEntity)
        );

        $strValues = implode(
            ", ",
            array_map(
                fn($key) => ":$key",
                array_keys($arrEntity)
            )
        );

        $sql = "INSERT INTO $this->table ($strKeys) VALUES ($strValues)";

        try {
            $statement = $this->pdo->prepare($sql);
            $result = $statement->execute($arrEntity);
            if ($result === false)
                throw new QueryException("No se han podido insertar los datos de {$this->table}");
        } catch (PDOException $e) {
            throw new QueryException("No se han podido obtener los datos de {$this->table}");
        }
    }
    public function delete(IEntity $entity)
    {
        $sql = "DELETE FROM $this->table WHERE id = :id";

        try {
            $statement = $this->pdo->prepare($sql);
            $parameters = [
                'id' => $entity->getId()
            ];
            $result = $statement->execute($parameters);
            if ($result === false)
                throw new QueryException("No se han podido eliminar los datos de {$this->table}");
        } catch (PDOException $e) {
            throw new QueryException("No se han podido eliminar los datos de {$this->table}");
        }
    }
}