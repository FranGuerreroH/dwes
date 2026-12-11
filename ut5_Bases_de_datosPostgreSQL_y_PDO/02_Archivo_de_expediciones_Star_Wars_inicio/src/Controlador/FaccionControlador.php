<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class FaccionControlador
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

            Vista::mostrar('facciones/formulario', [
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
        $faccionRepositorio = new FaccionRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('facciones/listado', [
                'titulo' => 'Facciones',
                'facciones' => $faccionRepositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador de la facción no es válido.');
            return;
        }

        $faccion = $faccionRepositorio->buscar($id);
        if ($faccion === null) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Vista::mostrar('facciones/ficha', [
            'titulo' => $faccion['nombre'],
            'faccion' => $faccion,
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('facciones/formulario', [
                'titulo' => 'Alta de facción',
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);
        $id = $faccionRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Facción creada.');
        Vista::redirigir('/facciones.php?id=' . $id);
    }

    private function borrar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador de la facción no es válido.');
            return;
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);

        try {
            $borrados = $faccionRepositorio->borrar($id);
        } catch (PDOException $e) {
            Vista::error(409, 'No se puede borrar la facción porque tiene datos asociados.');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Sesion::avisar('Facción borrada.');
        Vista::redirigir('/facciones.php');
    }


    private function mostrarEdicion(mixed $id): void
    {
        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);
        $faccion = $faccionRepositorio->buscar($id);

        if ($faccion === null) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Vista::mostrar('facciones/formulario', [
            'titulo' => 'Editar facción',
            'faccion' => $faccion,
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
            Vista::mostrar('facciones/formulario', [
                'titulo' => 'Editar facción',
                'faccion' => ['id' => $id, 'nombre' => (string) ($post['nombre'] ?? '')],
                'error' => 'El nombre es obligatorio y admite hasta 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $faccionRepositorio = new FaccionRepositorio($pdo);
        if ($faccionRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'No hay ninguna facción con ese id.');
            return;
        }

        Sesion::avisar('Facción actualizada.');
        Vista::redirigir('/facciones.php?id=' . $id);
    }
}
