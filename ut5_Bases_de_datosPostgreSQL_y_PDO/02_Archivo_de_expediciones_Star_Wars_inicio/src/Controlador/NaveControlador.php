<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class NaveControlador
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

            Vista::mostrar('naves/formulario', [
                'titulo' => 'Alta de nave',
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
                Vista::error(400, 'El identificador de la nave no es válido.');
                return;
            }

            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('naves/listado', [
                'titulo' => 'Naves',
                'naves' => $naveRepositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador de la nave no es válido.');
            return;
        }

        $nave = $naveRepositorio->buscar($id);
        if ($nave === null) {
            Vista::error(404, 'No hay ninguna nave con ese id.');
            return;
        }

        Vista::mostrar('naves/ficha', [
            'titulo' => $nave['nombre'],
            'nave' => $nave,
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('naves/formulario', [
                'titulo' => 'Alta de nave',
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);
        $id = $naveRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Nave creada.');
        Vista::redirigir('/naves.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la nave no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);

        try {
            $borrados = $naveRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar la nave porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna nave con ese id.');
            return;
        }

        Sesion::avisar('Nave borrada.');
        Vista::redirigir('/naves.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);
        $nave = $naveRepositorio->buscar($id);

        if ($nave === null) {
            Vista::error(404, 'No hay ninguna nave con ese id.');
            return;
        }

        Vista::mostrar('naves/formulario', [
            'titulo' => 'Editar nave',
            'nave' => $nave,
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la nave no es válido.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('naves/formulario', [
                'titulo' => 'Editar nave',
                'nave' => ['id' => $id, 'nombre' => (string) ($post['nombre'] ?? '')],
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $naveRepositorio = new NaveRepositorio($pdo);
        if ($naveRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'No hay ninguna nave con ese id.');
            return;
        }

        Sesion::avisar('Nave actualizada.');
        Vista::redirigir('/naves.php?id=' . $id);
    }
}
