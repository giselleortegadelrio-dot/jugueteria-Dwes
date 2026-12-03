<?php

namespace Jugueteria\App\Controllers;

use Jugueteria\App\Entities\Usuario;
use Jugueteria\App\Helpers\Captcha;
use Jugueteria\App\Repositories\UsuarioRepository;
use Jugueteria\Core\App;
use Jugueteria\Core\Response;

class AuthController
{
    public function __construct()
    {
        $this->usuarioRepository = new UsuarioRepository();
    }

    public function login()
    {
        Response::renderView('login');
    }

    public function checkLogin()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($username === '' || $password === '') {
            Response::renderView('login', [
                'errores' => ['Debes introducir el usuario y la contraseña'],
                'usuario' => $username,
            ]);
            return;
        }

        $objUsuario = $this->usuarioRepository->findOneBy(
            ['username' => $username]
        );
         if ($objUsuario === null || !password_verify($password, $objUsuario->getPassword())) {
            Response::renderView('login', [
                'errores' => ['El usuario o la contraseña no son correctos'],
                'usuario' => $username,
            ]);
            return;
        }
// Protección contra fijación de sesión
        session_regenerate_id(true);
        $_SESSION['usuario'] = $objUsuario->getId();
        App::get('router')->redirect('juguetes');
    }

    public function logout()
    {
        if (isset($_SESSION['usuario'])) {
            unset($_SESSION['usuario']);
        }
        session_regenerate_id(true);
        App::get('router')->redirect('login');
    }

    public function register()
    {
        Response::renderView('register');
    }

    public function checkRegister()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $repassword = $_POST['repassword'] ?? '';
        $errores = [];
        // Se comprueba siempre: el código queda invalidado acierte o falle
        if (!Captcha::comprobar($_POST['captcha'] ?? '')) {
            $errores[] = 'El código de verificación no es correcto';
        }
        if ($username === '') {
            $errores[] = 'El nombre es obligatorio';
        } elseif ($this->usuarioRepository->findOneBy(['username' => $username]) !== null) {
            $errores[] = 'El nombre de usuario no está disponible';
        }
        if (mb_strlen($password) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres';
        }
        if (!hash_equals($password, $repassword)) {
            $errores[] = 'Las contraseñas no coinciden';
        }
        if ($errores !== []) {
            Response::renderView('register', compact('errores', 'username'));
            return;
        }
        $usuario = new Usuario();
        $usuario->setUsername($username);
        $usuario->setPassword(password_hash($password, PASSWORD_DEFAULT));
        $usuario->setRole('ROLE_USER');
        $usuarioRepository = new UsuarioRepository();
        $usuarioRepository->insert($usuario);

        App::get('router')->redirect('login');
    }
}