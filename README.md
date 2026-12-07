# Juguetería DWES

Proyecto del bloque 1 de Desarrollo Web en Entorno Servidor: una juguetería construida sobre un
microframework propio con arquitectura MVC (PHP, PDO y MariaDB). Los **elementos** son los **juguetes**,
agrupados por categorías.

## Funcionalidades

- Registro con CAPTCHA, login y logout.
- Roles `ROLE_ADMIN`, `ROLE_USER` y anónimo, controlados en el router (redirección al login, página 403 y página 404).
- Juguetes: listar, ver, crear, buscar y eliminar (eliminar, solo administrador).
- Tiendas: listar, buscar por nombre, ver, crear (con imagen) y eliminar (solo administrador).
  El botón «Editar» está pero no funciona: no se ha implementado.
- Subida de imagen JPG o PNG (máximo 2 MB), con miniatura e imagen por defecto.
- Registro de las altas en `logs/logs.log` con Monolog.
- `cookies.php`: prueba de sesiones con un contador de visitas (`http://jugueteria.local/cookies.php`).

## Puesta en marcha (Linux con XAMPP)

Requisitos: PHP 8.1 o superior con `pdo_mysql`, `gd` (con FreeType), `fileinfo` y `mbstring`, y Composer.

1. Copiar el proyecto en `/opt/lampp/htdocs/jugueteria.local`.
2. Crear la base de datos importando `jugueteria.sql` desde phpMyAdmin, o con:

       /opt/lampp/bin/mysql -u root -p < jugueteria.sql

   El script crea la base `jugueteria`, las tablas, los datos de ejemplo y el usuario `dwes` / `dwes`
   (solo `SELECT`, `INSERT`, `UPDATE` y `DELETE`). **Si la base ya existe, la borra.**
3. Configuración: si falta `src/App/config.php`, copiarlo desde `src/App/config.php.dist` y ajustar los datos.
4. Instalar dependencias, desde la carpeta del proyecto:

       composer install

5. Dar a Apache permiso de escritura:

       sudo chgrp -R daemon public/uploads logs
       sudo chmod -R 775 public/uploads logs

6. Añadir a `/etc/hosts`:

       127.0.0.1    jugueteria.local

7. En `/opt/lampp/etc/httpd.conf`, activar (sin `#`) `mod_rewrite` e `Include etc/extra/httpd-vhosts.conf`.
8. Añadir a `/opt/lampp/etc/extra/httpd-vhosts.conf`:

       <VirtualHost *:80>
           ServerName jugueteria.local
           DocumentRoot "/opt/lampp/htdocs/jugueteria.local/public"
           <Directory "/opt/lampp/htdocs/jugueteria.local/public">
               AllowOverride All
               Require all granted
           </Directory>
       </VirtualHost>

9. En `/opt/lampp/etc/php.ini`: `error_reporting=E_ALL & ~E_DEPRECATED` y `output_buffering=4096`.
10. Reiniciar (`sudo /opt/lampp/lampp restart`) y abrir `http://jugueteria.local`.

No hay que generar ficheros `.mo`: no se ha implementado la internacionalización.

## Fotos de ejemplo

Van en `public/uploads/` como `ejemplo_oso.jpg`, `ejemplo_bloques.jpg` y `ejemplo_parchis.jpg`.
Si faltan sus miniaturas (`thumb_ejemplo_*.jpg`), se generan con:

    /opt/lampp/bin/php miniaturas.php

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---|---|---|
| `admin` | `admin` | `ROLE_ADMIN` |
| `lucia` | `usuario123` | `ROLE_USER` |

## Estructura

    public/          DocumentRoot: controlador frontal, CSS, imágenes y subidas
    src/Core/        Framework: App, Router, Request, Response, Security, QueryBuilder, Connection
    src/App/         Controladores, entidades, repositorios, vistas, helpers, rutas y configuración
    src/Exceptions/  Excepciones propias
    logs/            Fichero de log
    jugueteria.sql   Base de datos

La fuente del CAPTCHA es DejaVu Sans Bold (licencia en `src/App/recursos/`).

## Envío de correo

No se ha implementado.

## Qué queda sin hacer

**Funcionalidad**
- Internacionalización, envío de correo y mensajes entre usuarios.
- Propietario de cada juguete y comprobación de propiedad; página "mis elementos".
- Editar juguetes.
- Operaciones con los juguetes (compras) y su página.
- Perfil de usuario (avatar y cambio de contraseña) y gestión de usuarios.
- Portada pública con los juguetes ordenados por fecha y filtros por categoría, fechas o usuario.
- Login por email, login automático tras el registro y bloqueo del login si ya hay sesión.

**Seguridad y requisitos técnicos**
- Token CSRF y eliminación por POST.
- Escapado con `htmlspecialchars` en las vistas de juguetes.
- Cookie de sesión con `HttpOnly` y `SameSite`.
- Página de error 500 y `display_errors` desactivado con `log_errors` activado.
- `declare(strict_types=1)`, tipado completo y autoload sin `require`.
- `config.php` sigue dentro del repositorio.
