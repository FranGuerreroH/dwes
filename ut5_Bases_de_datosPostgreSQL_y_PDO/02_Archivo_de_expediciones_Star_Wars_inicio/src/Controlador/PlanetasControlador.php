<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class PlanetasControlador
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

            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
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
                Vista::error(400, 'El identificador del planeta no es válido.');
                return;
            }

            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('planetas/listado', [
                'titulo' => 'Planetas',
                'planetas' => $planetaRepositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador del planeta no es válido.');
            return;
        }

        $planeta = $planetaRepositorio->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'No hay ningún planeta con ese id.');
            return;
        }

        $baseRepositorio = new BaseRepositorio($pdo);
        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta,
            'bases' => $baseRepositorio->listarPorPlaneta($id),
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $id = $planetaRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Planeta creado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador del planeta no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        try {
            $borrados = $planetaRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar el planeta porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ningún planeta con ese id.');
            return;
        }

        Sesion::avisar('Planeta borrado.');
        Vista::redirigir('/planetas.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $planeta = $planetaRepositorio->buscar($id);

        if ($planeta === null) {
            Vista::error(404, 'No hay ningún planeta con ese id.');
            return;
        }

        Vista::mostrar('planetas/formulario', [
            'titulo' => 'Editar planeta',
            'planeta' => $planeta,
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador del planeta no es válido.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Editar planeta',
                'planeta' => ['id' => $id, 'nombre' => (string) ($post['nombre'] ?? '')],
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        if ($planetaRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'No hay ningún planeta con ese id.');
            return;
        }

        Sesion::avisar('Planeta actualizado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }
}
