<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;

use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;

use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;

use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class ExpedicionControlador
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

            $pdo = $this->factoria->crear();
            $planetaRepositorio = new PlanetaRepositorio($pdo);

            Vista::mostrar('expediciones/formulario', [
                'titulo' => 'Alta de expedicion',
                'planetas' => $planetaRepositorio->listar(),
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
                Vista::error(400, 'El identificador de la expedicion no es válido.');
                return;
            }

            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $expedicionRepositorio = new ExpedicionRepositorio($pdo);

        if (!isset($consulta['id'])) {
            $planetaId = null;
            if (array_key_exists('planeta_id', $consulta) && $consulta['planeta_id'] !== '') {
                $planetaId = Entrada::id($consulta['planeta_id']);
                if ($planetaId === null) {
                    Vista::error(400, 'El identificador del planeta no es válido.');
                    return;
                }
            }

            $faccionId = null;
            if (array_key_exists('faccion_id', $consulta) && $consulta['faccion_id'] !== '') {
                $faccionId = Entrada::id($consulta['faccion_id']);
                if ($faccionId === null) {
                    Vista::error(400, 'El identificador de la facción no es válido.');
                    return;
                }
            }

            $planetaRepositorio = new PlanetaRepositorio($pdo);
            $faccionRepositorio = new FaccionRepositorio($pdo);
            Vista::mostrar('expediciones/listado', [
                'titulo' => 'Expediciones',
                'expediciones' => $expedicionRepositorio->listar($planetaId, $faccionId),
                'planetas' => $planetaRepositorio->listar(),
                'facciones' => $faccionRepositorio->listar(),
                'planeta_id' => $planetaId,
                'faccion_id' => $faccionId,
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador de la expedicion no es válido.');
            return;
        }

        $expedicion = $expedicionRepositorio->buscar($id);
        if ($expedicion === null) {
            Vista::error(404, 'No hay ninguna expedicion con ese id.');
            return;
        }

        Vista::mostrar('expediciones/ficha', [
            'titulo' => $expedicion['nombre'],
            'expedicion' => $expedicion,
            'tripulacion' => $expedicionRepositorio->listarTripulacion($id),
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        $planetaId = Entrada::id($post['planeta_id'] ?? null);

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $planetas = $planetaRepositorio->listar();
        $base = [
            'nombre' => is_string($post['nombre'] ?? null) ? $post['nombre'] : '',
            'planeta_id' => $planetaId ?? '',
        ];

        if ($nombre === null) {
            Vista::mostrar('expediciones/formulario', [
                'titulo' => 'Alta de expedicion',
                'base' => $base,
                'planetas' => $planetas,
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        if ($planetaId === null || $planetaRepositorio->buscar($planetaId) === null) {
            Vista::mostrar('expediciones/formulario', [
                'titulo' => 'Alta de expedicion',
                'base' => $base,
                'planetas' => $planetas,
                'error' => 'Selecciona un planeta válido.',
            ], 422);
            return;
        }

        $baseRepositorio = new BaseRepositorio($pdo);
        $id = $baseRepositorio->crear([
            'nombre' => $nombre,
            'planeta_id' => $planetaId,
        ]);
        Sesion::avisar('expedicion creada.');
        Vista::redirigir('/expediciones.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la expedicion no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        try {
            $borrados = $baseRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar la expedicion porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna expedicion con ese id.');
            return;
        }

        Sesion::avisar('expedicion borrada.');
        Vista::redirigir('/expediciones.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);
        $base = $baseRepositorio->buscar($id);

        if ($base === null) {
            Vista::error(404, 'No hay ninguna expedicion con ese id.');
            return;
        }

        $planetaRepositorio = new PlanetaRepositorio($pdo);
        Vista::mostrar('expediciones/formulario', [
            'titulo' => 'Editar expedicion',
            'base' => $base,
            'planetas' => $planetaRepositorio->listar(),
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la expedicion no es válido.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $planetas = $planetaRepositorio->listar();
        $base = [
            'id' => $id,
            'nombre' => is_string($post['nombre'] ?? null) ? $post['nombre'] : '',
            'planeta_id' => $planetaId ?? '',
        ];

        if ($nombre === null) {
            Vista::mostrar('expediciones/formulario', [
                'titulo' => 'Editar expedicion',
                'base' => $base,
                'planetas' => $planetas,
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        if ($planetaId === null || $planetaRepositorio->buscar($planetaId) === null) {
            Vista::mostrar('expediciones/formulario', [
                'titulo' => 'Editar expedicion',
                'base' => $base,
                'planetas' => $planetas,
                'error' => 'Selecciona un planeta válido.',
            ], 422);
            return;
        }

        $baseRepositorio = new BaseRepositorio($pdo);
        if ($baseRepositorio->actualizar($id, $nombre, $planetaId) === 0) {
            Vista::error(404, 'No hay ninguna expedicion con ese id.');
            return;
        }

        Sesion::avisar('expedicion actualizada.');
        Vista::redirigir('/expediciones.php?id=' . $id);
    }
}
