<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Servicio\ExpedicionServicio;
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
                $this->guardar($post, false);
            } elseif ($accion === 'actualizar') {
                $this->guardar($post, true);
            } elseif ($accion === 'borrar') {
                $this->borrar($post);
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

            $this->mostrarFormulario('Alta de expedición', [], []);
            return;
        }

        $pdo = $this->factoria->crear();
        $expedicionRepositorio = new ExpedicionRepositorio($pdo);

        if (($consulta['accion'] ?? null) === 'editar') {
            if (!Acceso::gestionar()) {
                return;
            }

            $id = Entrada::id($consulta['id'] ?? null);
            if ($id === null) {
                Vista::error(400, 'El identificador de la expedición no es válido.');
                return;
            }

            $this->mostrarEdicion($id, $expedicionRepositorio);
            return;
        }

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
            Vista::error(400, 'El identificador de la expedición no es válido.');
            return;
        }

        $expedicion = $expedicionRepositorio->buscar($id);
        if ($expedicion === null) {
            Vista::error(404, 'No hay ninguna expedición con ese id.');
            return;
        }

        Vista::mostrar('expediciones/ficha', [
            'titulo' => $expedicion['nombre'],
            'expedicion' => $expedicion,
            'tripulacion' => $expedicionRepositorio->listarTripulacion($id),
        ]);
    }

    private function guardar(array $post, bool $edicion): void
    {
        $id = $edicion ? Entrada::id($post['id'] ?? null) : null;
        if ($edicion && $id === null) {
            Vista::error(400, 'El identificador de la expedición no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $expedicionRepositorio = new ExpedicionRepositorio($pdo);
        $expedicion = [
            'id' => $id,
            'nombre' => is_string($post['nombre'] ?? null) ? $post['nombre'] : '',
            'fecha_salida' => is_string($post['fecha_salida'] ?? null) ? $post['fecha_salida'] : '',
            'base_id' => Entrada::id($post['base_id'] ?? null) ?? '',
            'faccion_id' => Entrada::id($post['faccion_id'] ?? null) ?? '',
            'nave_id' => Entrada::id($post['nave_id'] ?? null) ?? '',
        ];
        $resultadoTripulacion = $this->leerParticipaciones(
            array_key_exists('tripulacion', $post) ? $post['tripulacion'] : [],
        );
        $participaciones = $resultadoTripulacion['participaciones'];

        if ($edicion && $expedicionRepositorio->buscar($id) === null) {
            Vista::error(404, 'No hay ninguna expedición con ese id.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        $fechaSalida = Entrada::fecha($post['fecha_salida'] ?? null);
        $baseId = Entrada::id($post['base_id'] ?? null);
        $faccionId = Entrada::id($post['faccion_id'] ?? null);
        $naveId = Entrada::id($post['nave_id'] ?? null);

        $error = $resultadoTripulacion['error'];
        if ($error === null && $nombre === null) {
            $error = 'El nombre es obligatorio y admite hasta 80 caracteres.';
        }
        if ($error === null && $fechaSalida === null) {
            $error = 'Selecciona una fecha de salida válida.';
        }

        $baseRepositorio = new BaseRepositorio($pdo);
        $faccionRepositorio = new FaccionRepositorio($pdo);
        $naveRepositorio = new NaveRepositorio($pdo);
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        $baseValida = $baseId !== null && $baseRepositorio->buscar($baseId) !== null;
        $faccionValida = $faccionId !== null && $faccionRepositorio->buscar($faccionId) !== null;
        $naveValida = $naveId !== null && $naveRepositorio->buscar($naveId) !== null;

        if ($error === null && !$baseValida) {
            $error = 'Selecciona una base válida.';
        }
        if ($error === null && !$faccionValida) {
            $error = 'Selecciona una facción válida.';
        }
        if ($error === null && !$naveValida) {
            $error = 'Selecciona una nave válida.';
        }

        foreach ($participaciones as $participacion) {
            if (
                is_int($participacion['personaje_id'])
                && $personajeRepositorio->buscar($participacion['personaje_id']) === null
                && $error === null
            ) {
                $error = 'La tripulación contiene un personaje no válido.';
            }
        }

        if ($error !== null) {
            $this->mostrarFormulario(
                $edicion ? 'Editar expedición' : 'Alta de expedición',
                $expedicion,
                $participaciones,
                $error,
            );
            return;
        }

        $datos = [
            'nombre' => $nombre,
            'fecha_salida' => $fechaSalida,
            'base_id' => $baseId,
            'faccion_id' => $faccionId,
            'nave_id' => $naveId,
            'participaciones' => $participaciones,
        ];

        $servicio = new ExpedicionServicio($pdo);
        $idGuardado = $servicio->guardar($datos, $id);
        if ($idGuardado === 0) {
            Vista::error(404, 'No hay ninguna expedición con ese id.');
            return;
        }

        if ($edicion) {
            Sesion::avisar('expedición actualizada.');
        } else {
            Sesion::avisar('expedición creada.');
        }

        Vista::redirigir('/expediciones.php?id=' . $idGuardado);
    }

    private function leerParticipaciones(mixed $filas): array
    {
        if (!is_array($filas)) {
            return ['participaciones' => [], 'error' => 'La tripulación enviada no es válida.'];
        }

        $participaciones = [];
        $personajesVistos = [];
        $error = null;
        foreach ($filas as $fila) {
            if (!is_array($fila)) {
                $error = 'La tripulación contiene una fila no válida.';
                continue;
            }

            $valorPersonaje = $fila['personaje_id'] ?? null;
            $valorCometido = $fila['cometido'] ?? null;
            $personajeId = Entrada::id($valorPersonaje);
            $cometido = Entrada::texto($valorCometido);
            if ($personajeId === null || $cometido === null) {
                $error = 'Cada tripulante debe tener un personaje y un cometido de hasta 80 caracteres.';
            } elseif (isset($personajesVistos[$personajeId])) {
                $error = 'No se puede incluir al mismo personaje más de una vez.';
            } else {
                $personajesVistos[$personajeId] = true;
            }

            if ($personajeId === null || $cometido === null) {
                $participaciones[] = [
                    'personaje_id' => is_string($valorPersonaje) ? $valorPersonaje : '',
                    'cometido' => is_string($valorCometido) ? $valorCometido : '',
                ];
                continue;
            }

            $participaciones[] = [
                'personaje_id' => $personajeId,
                'cometido' => $cometido,
            ];
        }

        if ($participaciones === [] && $error === null) {
            $error = 'Añade al menos un tripulante.';
        }

        return ['participaciones' => $participaciones, 'error' => $error];
    }

    private function mostrarFormulario(
        string $titulo,
        array $expedicion,
        array $participaciones,
        ?string $error = null,
    ): void {
        $pdo = $this->factoria->crear();
        Vista::mostrar('expediciones/formulario', [
            'titulo' => $titulo,
            'expedicion' => $expedicion,
            'bases' => (new BaseRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'naves' => (new NaveRepositorio($pdo))->listar(),
            'personajes' => (new PersonajeRepositorio($pdo))->listar(),
            'participaciones' => $participaciones,
            'error' => $error,
        ], $error === null ? 200 : 422);
    }

    private function mostrarEdicion(int $id, ExpedicionRepositorio $repositorio): void
    {
        $expedicion = $repositorio->buscar($id);
        if ($expedicion === null) {
            Vista::error(404, 'No hay ninguna expedición con ese id.');
            return;
        }

        $participaciones = array_map(
            static fn (array $participacion): array => [
                'personaje_id' => $participacion['personaje_id'],
                'cometido' => $participacion['cometido'],
            ],
            $repositorio->listarTripulacion($id),
        );

        $this->mostrarFormulario(
            'Editar expedición',
            $expedicion,
            $participaciones,
        );
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la expedición no es válido.');
            return;
        }

        $servicio = new ExpedicionServicio($this->factoria->crear());
        try {
            $borrados = $servicio->borrar($id);
        } catch (PDOException) {
            Vista::error(409, 'No se puede borrar la expedición porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna expedición con ese id.');
            return;
        }

        Sesion::avisar('expedición borrada.');
        Vista::redirigir('/expediciones.php');
    }
}
