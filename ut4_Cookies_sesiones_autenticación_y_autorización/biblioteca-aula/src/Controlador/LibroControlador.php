<?php

declare(strict_types=1);

namespace App\Controlador;

use App\Service\LibroService;
use DomainException;

use function App\Soporte\redirigir;
use function App\Soporte\soloMetodos;

final class LibroControlador extends Controlador
{
    private const MAX_TITULO = 200;

    public function crear(): void
    {
        $metodo = soloMetodos(['GET', 'POST']);
        $this->exigirUsuario();

        $error = null;
        $titulo = '';

        if ($metodo === 'POST') {
            $entrada = $_POST['titulo'] ?? null;
            $titulo = is_string($entrada) ? trim($entrada) : '';

            if (
                $titulo === ''
                || !mb_check_encoding($titulo, 'UTF-8')
                || mb_strlen($titulo) > self::MAX_TITULO
            ) {
                http_response_code(400);
                $error = 'El título es obligatorio y no puede superar ' . self::MAX_TITULO . ' caracteres';
            } else {
                try {
                    $libros = new LibroService($this->app['catalogo']);
                    $libros->crear($titulo);
                    $_SESSION['flash'] = 'Libro creado';
                    redirigir('index.php');
                } catch (DomainException $e) {
                    http_response_code(400);
                    $error = $e->getMessage();
                }
            }
        }

        $this->vista('crearLibro', compact('error', 'titulo'));
    }

    public function borrar(): void
    {
        soloMetodos(['POST']);
        $this->exigirUsuario();

        $entrada = $_POST['id'] ?? null;
        $id = is_string($entrada)
            ? filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        if ($id === false) {
            http_response_code(400);
            exit('ID no válido');
        }

        try {
            $libros = new LibroService($this->app['catalogo']);
            $libros->borrar($id);
        } catch (DomainException $e) {
            http_response_code(404);
            exit($e->getMessage());
        }

        $favoritos = $_SESSION['favoritos'] ?? [];
        $_SESSION['favoritos'] = array_values(array_filter(
            $favoritos,
            static fn ($fav) => $fav !== $id
        ));

        $_SESSION['flash'] = 'Libro borrado';
        redirigir('index.php');
    }
}
