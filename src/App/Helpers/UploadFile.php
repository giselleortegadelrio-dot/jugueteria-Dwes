<?php

namespace Jugueteria\App\Helpers;

use finfo;
use Jugueteria\Exceptions\ValidationException;

class UploadFile
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    public const UPLOAD_DIR = __DIR__ . '/../../../public/uploads';
    public const UPLOAD_URL = '/uploads/';
    private const ALLOWED_FORMATS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    private function checkEmptyFile() {
        if (empty($_POST)
            && empty($_FILES)
            && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            throw new ValidationException("El archivo no puede ser vacio");
        }
    }

    private function checkUploadErrors() {
        if ($this->upload['error'] !== UPLOAD_ERR_OK) {
            $mensaje = match ($this->upload['error']) {
                UPLOAD_ERR_OK => null,
                UPLOAD_ERR_INI_SIZE,
                UPLOAD_ERR_FORM_SIZE => 'El fichero es demasiado grande',
                UPLOAD_ERR_PARTIAL => 'La subida se interrumpió',
                UPLOAD_ERR_NO_FILE => 'No se ha seleccionado ningún fichero',
                default => 'Error interno al subir el fichero',
            };
            throw new ValidationException($mensaje);
        }

        if (!is_uploaded_file($this->upload['tmp_name'])) {
            throw new ValidationException('Origen del fichero no válido');
        }

        if ($_FILES['imagen']['size'] > self::MAX_SIZE) {
            throw new ValidationException('El fichero supera los 2 MB');
        }
    }

    private function getMimeFile(): string {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['imagen']['tmp_name']);

        if (!isset(self::ALLOWED_FORMATS[$mime])) {
            throw new ValidationException('Tipo de fichero no permitido');
        }
        return $mime;
    }

    private function checkValidImage() : void {
        $info = getimagesize($_FILES['imagen']['tmp_name']);
        if ($info === false) {
            throw new ValidationException('El fichero no es una imagen válida');
        }
    }

    private function buildFileName(string $mime):string
    {
        return bin2hex(random_bytes(16)) . '.' . self::ALLOWED_FORMATS[$mime];
    }

    private function moveFile()
    {
        if (!move_uploaded_file($this->upload['tmp_name'], self::UPLOAD_DIR . '/' . $this->fileName)) {
            throw new ValidationException('Ocurrió un error al mover el archivo');
        }
    }

    public function __construct(
        private string $uploadName,
        private ?array $upload = null,
        private ?string $fileName = null,
    ) {
        $this->upload = $_FILES[$uploadName];
    }

    public function uploadFile()
    {
        $this->checkEmptyFile();
        $this->checkUploadErrors();
        $mime = $this->getMimeFile();
        $this->fileName = $this->buildFileName($mime);
        $this->moveFile();
    }
    public function getFileName(): ?string
    {
        return $this->fileName;
    }
}
