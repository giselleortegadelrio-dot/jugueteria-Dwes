<?php

namespace Jugueteria\App\Controllers;

use Jugueteria\App\Helpers\Imagen;
use Jugueteria\App\Helpers\MyLogger;
use Jugueteria\App\Helpers\UploadFile;
use Jugueteria\App\Repositories\CategoriaRepository;
use Jugueteria\App\Repositories\JugueteRepository;
use Jugueteria\Core\App;
use Jugueteria\Core\Response;
use Jugueteria\Exceptions\NotFoundException;
use Jugueteria\Exceptions\QueryException;
use Jugueteria\Exceptions\ValidationException;
use Exception;
use InvalidArgumentException;
use PDOException;

class JugueteController
{
    public function __construct()
    {
        $this->jugueteRepository = new JugueteRepository();
    }

    public function show(int $id): void
    {
        try {
            if (($id ?? '') === '')
                throw new NotFoundException("No se ha recibido ningún id");

            $juguete = $this->jugueteRepository->find($id);
            if (!$juguete)
                throw new NotFoundException("No se ha encontrado el juguete con id $id");

            Response::renderView('ver-juguete', ['juguete' => $juguete]);
        } catch (QueryException|NotFoundException $e) {
            die('Exception: ' . $e->getMessage());
        }
    }

    public function index(): void
    {
        try {
            $juguetes = $this->jugueteRepository->findAll();
            Response::renderView('juguetes', ['juguetes' => $juguetes]);
        } catch (QueryException $e) {
            die('QueryException: ' . $e->getMessage());
        }
    }

    public function formNew():void
    {
        try {
            $categoriaRepository = new CategoriaRepository();
            $categorias = $categoriaRepository->findAll();
            Response::renderView('nuevo-juguete', ['categorias' => $categorias]);
        } catch (QueryException $e) {
            die('QueryException: ' . $e->getMessage());
        }
    }

    public function create()
    {
        if (isset($_POST["nuevo"])) {

            try {
                $connection = App::getConnection();
                $connection->beginTransaction();

                $nombre = $_POST["nombre"] ?? null;
                $descripcion = $_POST["descripcion"] ?? null;
                $precio = $_POST["precio"] ?? null;
                $categoria = $_POST["categoria"] ?? null;
                if (empty($nombre) || empty($descripcion) || empty($precio) || empty($categoria))
                    throw new ValidationException("Todos los campos son obligatorios");

                // La imagen es opcional: sin ella se mostrará la imagen por defecto
                $imagen = null;
                if (($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $uploadedFile = new UploadFile('imagen');
                    $uploadedFile->uploadFile();
                    $imagen = $uploadedFile->getFileName();

                    // La miniatura se genera una sola vez, al subir
                    $original = new Imagen(UploadFile::UPLOAD_DIR . '/' . $imagen);
                    $original->guardarMiniatura(UploadFile::UPLOAD_DIR . '/thumb_' . $imagen);
                }

                $pdoSt = $connection->prepare("INSERT INTO juguete (nombre, descripcion, precio, categoria, imagen) VALUES (:nombre, :descripcion, :precio, :categoria, :imagen)");
                $parametersInsert = [
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'precio' => $precio,
                    'categoria' => $categoria,
                    'imagen' => $imagen
                ];
                $resultado = $pdoSt->execute($parametersInsert);

                $pdoSt = $connection->prepare("UPDATE categoria set num_juguetes = num_juguetes + 1 WHERE id = :categoria");
                $parametersInsert = [
                    'categoria' => $categoria
                ];
                $resultado = $pdoSt->execute($parametersInsert);

                if ($resultado === true)
                    $mensaje = "El juguete se ha registrado correctamente";
                else
                    $mensaje = "El juguete no se ha registrado correctamente";
                $connection->commit();
            } catch (ValidationException|InvalidArgumentException $e) {
                $connection->rollBack();
                $categoriaRepository = new CategoriaRepository();
                Response::renderView('nuevo-juguete', [
                    'categorias' => $categoriaRepository->findAll(),
                    'mensaje' => $e->getMessage(),
                ]);
                return;
            } catch (PDOException $e) {
                $connection->rollBack();
                die('Fallo de conexión: ' . $e->getMessage());
            }

            $myLogger = new MyLogger();
            $myLogger->logWarning("Nuevo juguete " . $nombre . " " . $precio . " " . $categoria . " " . $mensaje);

            App::get('router')->redirect("juguetes");
        }
    }

    public function filter(): void
    {
        if (isset($_POST["search"])) {
            $text = $_POST["text"] ?? '';
            if ($text !== "") {
                $juguetes = $this->jugueteRepository->findBy([
                    'nombre' => $text,
                    'descripcion' => $text,
                ], [
                    'nombre' => 'DESC'
                ]);
            }
            else
                throw new Exception("Operación no válida");
        } else
            throw new Exception("Operación no válida");

        Response::renderView('juguetes', ['juguetes' => $juguetes]);
    }

    public function delete(int $id): void
    {
        $juguete = $this->jugueteRepository->find($id);
        $this->jugueteRepository->delete($juguete);

        App::get('router')->redirect("juguetes");
    }
}
