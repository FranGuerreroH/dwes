<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;

require_once dirname(__DIR__) . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable(dirname(__DIR__))->load();

Sesion::iniciar();
