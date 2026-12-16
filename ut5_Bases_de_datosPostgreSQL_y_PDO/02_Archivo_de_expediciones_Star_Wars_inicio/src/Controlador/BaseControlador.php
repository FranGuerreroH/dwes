<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class BaseControlador
{
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }

            $accion = $post['accion'] ?? null;
            if ($accion === 'crear') {
                $this->crear($post);
            } elseif ($accion === 'borrar') {
                $this->borrar($post);
            } elseif ($accion === 'actualizar') {
                $this->actualizar($post);
            } else {
                Vista::error(400, 'Acción no válida');
            }
            return;
        }

        if ($metodo !== 'GET') {
            Vista::error(405, 'Método no permitido.');
            return;
        }

        if (($consulta['accion'] ?? null) === 'nueva') {
            if (!Acceso::gestionar()) {
                return;
            }

            Vista::mostrar('bases/formulario', [
                'titulo' => 'Alta de facción',
                'error' => null,
            ]);
            return;
        }

        if (($consulta['accion'] ?? null) === 'editar') {
            if (!Acceso::gestionar()) {
                return;
            }

            $id = Entrada::id($consulta['id'] ?? null);
            if ($id === null) {
                Vista::error(400, 'El identificador de la facción no es válido.');
                return;
            }

            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('bases/listado', [
                'titulo' => 'bases',
                'bases' => $baseRepositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador de la facción no es válido.');
            return;
        }

        $base = $baseRepositorio->buscar($id);
        if ($base === null) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Vista::mostrar('bases/ficha', [
            'titulo' => $base['nombre'],
            'base' => $base,
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Alta de facción',
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);
        $id = $baseRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Facción creada.');
        Vista::redirigir('/bases.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la facción no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        try {
            $borrados = $baseRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar la facción porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Sesion::avisar('Facción borrada.');
        Vista::redirigir('/bases.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);
        $base = $baseRepositorio->buscar($id);

        if ($base === null) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Vista::mostrar('bases/formulario', [
            'titulo' => 'Editar facción',
            'base' => $base,
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la facción no es válido.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Editar facción',
                'base' => ['id' => $id, 'nombre' => (string) ($post['nombre'] ?? '')],
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);
        if ($baseRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Sesion::avisar('Facción actualizada.');
        Vista::redirigir('/bases.php?id=' . $id);
    }
}
