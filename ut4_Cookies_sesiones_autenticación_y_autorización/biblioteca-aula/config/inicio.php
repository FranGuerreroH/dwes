<?php
declare(strict_types=1);

use App\Repository\{ArchivoJson, JsonLibroRepository, JsonUsuarioRepository};

require dirname(__DIR__) . '/vendor/autoload.php';

App\Soporte\iniciarSesion();

$catalogo = new JsonLibroRepository(new ArchivoJson(dirname(__DIR__) . '/var/libros.json'));

$usuarios = new JsonUsuarioRepository(new ArchivoJson(dirname(__DIR__) . '/var/usuarios.json'));

$usuarioId = $_SESSION['usuario_id'] ?? null;
$usuarioActual = is_int($usuarioId) ? $usuarios->buscarPorId($usuarioId) : null ;

return compact('catalogo', 'usuarios', 'usuarioActual');