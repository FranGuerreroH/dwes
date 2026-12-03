<?php

declare(strict_types=1);

namespace Inventario\Controlador;

use Inventario\Repositorio\EquipoRepository;
use Inventario\Soporte\Vista;
use Inventario\Seguridad\Sesion;

final class FichaControlador
{
    public function __construct(private readonly EquipoRepository $repositorio)
    {
    }

    /** @param array<string, mixed> $consulta */
    public function mostrar(array $consulta): void
    {
        // TODO 07. Comprobar el permiso, validar el ID y mostrar la ficha.
        if (Sesion::rolActual() !== Sesion::TECNICO) {
            Vista::error(403, 'No tienes permiso para ver esta ficha.');
            return;
        }

        $id = filter_var(
            $consulta['id'] ?? null, 
            FILTER_VALIDATE_INT, 
            ['options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);

        if ($id === false) {
            Vista::error(400, 'El identificador del equipo no es válido.');
            return;
        }

        $equipo = $this->repositorio->buscarPorId($id);
        if ($equipo === null) {
            Vista::error(404, 'El equipo solicitado no existe.');
            return;
        }

        Vista::mostrar('ficha', ['equipo' => $equipo]);
    }
}
