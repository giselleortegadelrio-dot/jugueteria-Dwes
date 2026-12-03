<?php

namespace Jugueteria\App\Controllers;

use Jugueteria\App\Helpers\Captcha;

class CaptchaController
{
    public function imagen(): void
    {
        $captcha = new Captcha();
        $captcha->mostrar();
    }
}
