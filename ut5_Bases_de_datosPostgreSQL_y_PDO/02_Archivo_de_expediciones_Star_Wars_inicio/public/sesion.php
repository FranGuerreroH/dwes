<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Controlador\SesionControlador;

require dirname(__DIR__) . '/config/arranque.php';

$cuentas = require dirname(__DIR__) . '/config/cuentas.php';
(new SesionControlador($cuentas))->gestionar($_SERVER['REQUEST_METHOD'], $_POST);
