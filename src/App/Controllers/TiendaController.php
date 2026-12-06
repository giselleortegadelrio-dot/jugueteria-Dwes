<?php

namespace Jugueteria\App\Controllers;

use Jugueteria\App\Entities\Tienda;
use Jugueteria\App\Helpers\Imagen;
use Jugueteria\App\Helpers\UploadFile;
use Jugueteria\App\Repositories\TiendaRepository;
use Jugueteria\Core\App;
use Jugueteria\Core\Response;
use Jugueteria\Exceptions\NotFoundException;
use Jugueteria\Exceptions\QueryException;
use Jugueteria\Exceptions\ValidationException;
use Exception;
use InvalidArgumentException;

class TiendaController
{
    public function __construct()
    {
        $this->tiendaRepository = new TiendaRepository();
    }

    public function index(): void
    {
        try {
            $tiendas = $this->tiendaRepository->findAll();
            Response::renderView('tiendas', ['tiendas' => $tiendas]);
        } catch (QueryException $e) {
            die('QueryException: ' . $e->getMessage());
        }
    }

    public function show(int $id): void
    {
        try {
            if (($id ?? '') === '')
                throw new NotFoundException("No se ha recibido ningún id");

            $tienda = $this->tiendaRepository->find($id);
            if (!$tienda)
                throw new NotFoundException("No se ha encontrado la tienda con id $id");

            Response::renderView('ver-tienda', ['tienda' => $tienda]);
        } catch (QueryException|NotFoundException $e) {
            die('Exception: ' . $e->getMessage());
        }
    }

    public function formNew(): void
    {


        Response::renderView('nueva-tienda');
    }

    public function create(): void
    {
        if (isset($_POST["nuevo"])) {
            try {
                $nombre = trim($_POST["nombre"] ?? '');
                $direccion = trim($_POST["direccion"] ?? '');
                if ($nombre === '' || $direccion === '')
                    throw new ValidationException("Todos los campos son obligatorios");

                $imagen = null;
                if (($_FILES['imagen']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $uploadedFile = new UploadFile('imagen');
                    $uploadedFile->uploadFile();
                    $imagen = $uploadedFile->getFileName();

                    $original = new Imagen(UploadFile::UPLOAD_DIR . '/' . $imagen);
                    $original->guardarMiniatura(UploadFile::UPLOAD_DIR . '/thumb_' . $imagen);
                }

                $tienda = new Tienda();
                $tienda->setNombre($nombre);
                $tienda->setDireccion($direccion);
                $tienda->setImagen($imagen);
                $this->tiendaRepository->insert($tienda);
            } catch (ValidationException|InvalidArgumentException $e) {
                Response::renderView('nueva-tienda', ['mensaje' => $e->getMessage()]);
                return;
            } catch (QueryException $e) {
                die('QueryException: ' . $e->getMessage());
            }

            App::get('router')->redirect("tiendas");
        }
    }

    public function filter(): void
    {
        if (isset($_POST["search"])) {
            $text = $_POST["text"] ?? '';
            if ($text !== "") {
                $tiendas = $this->tiendaRepository->findBy([
                    'nombre' => $text,
                ], [
                    'nombre' => 'ASC'
                ]);
            } else
                throw new Exception("Operación no válida");
        } else
            throw new Exception("Operación no válida");

        Response::renderView('tiendas', ['tiendas' => $tiendas]);
    }

    public function delete(int $id): void
    {
        $tienda = $this->tiendaRepository->find($id);
        $this->tiendaRepository->delete($tienda);

        App::get('router')->redirect("tiendas");
    }
}