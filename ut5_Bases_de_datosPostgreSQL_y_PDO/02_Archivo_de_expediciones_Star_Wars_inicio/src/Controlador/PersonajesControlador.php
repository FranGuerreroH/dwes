<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class PersonajesControlador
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

            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Alta de personaje',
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
                Vista::error(400, 'El identificador del personaje no es válido.');
                return;
            }

            $this->mostrarEdicion($id);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        if (!isset($consulta['id'])) {
            if (array_key_exists('nombre', $consulta) && !is_string($consulta['nombre'])) {
                Vista::error(400, 'El nombre de búsqueda no es válido.');
                return;
            }

            $nombre = trim($consulta['nombre'] ?? '');
            Vista::mostrar('personajes/listado', [
                'titulo' => 'Personajes',
                'personajes' => $nombre === ''
                    ? $personajeRepositorio->listar()
                    : $personajeRepositorio->buscarPorNombre($nombre),
                'nombre' => $nombre,
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador del personaje no es válido.');
            return;
        }

        $personaje = $personajeRepositorio->buscar($id);
        if ($personaje === null) {
            Vista::error(404, 'No hay ningún personaje con ese id.');
            return;
        }

        Vista::mostrar('personajes/ficha', [
            'titulo' => $personaje['nombre'],
            'personaje' => $personaje,
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Alta de personaje',
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $id = $personajeRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Personaje creado.');
        Vista::redirigir('/personajes.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador del personaje no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        try {
            $borrados = $personajeRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar el personaje porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ningún personaje con ese id.');
            return;
        }

        Sesion::avisar('Personaje borrado.');
        Vista::redirigir('/personajes.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $personaje = $personajeRepositorio->buscar($id);

        if ($personaje === null) {
            Vista::error(404, 'No hay ningún personaje con ese id.');
            return;
        }

        Vista::mostrar('personajes/formulario', [
            'titulo' => 'Editar personaje',
            'personaje' => $personaje,
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador del personaje no es válido.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Editar personaje',
                'personaje' => ['id' => $id, 'nombre' => (string) ($post['nombre'] ?? '')],
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        if ($personajeRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'No hay ningún personaje con ese id.');
            return;
        }

        Sesion::avisar('Personaje actualizado.');
        Vista::redirigir('/personajes.php?id=' . $id);
    }
}
