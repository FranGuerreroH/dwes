<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class ExpedicionRepositorio
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(?int $planetaId = null, ?int $faccionId = null): array
    {
        $condiciones = [];
        $parametros = [];

        if ($planetaId !== null) {
            $condiciones[] = 'b.planeta_id = :planeta_id';
            $parametros['planeta_id'] = $planetaId;
        }

        if ($faccionId !== null) {
            $condiciones[] = 'e.faccion_id = :faccion_id';
            $parametros['faccion_id'] = $faccionId;
        }

        $sql = 'SELECT e.id, e.nombre, e.fecha_salida, b.nombre AS nombre_base, '
            . 'p.nombre AS nombre_planeta, f.nombre AS nombre_faccion, n.nombre AS nombre_nave '
            . 'FROM expediciones e '
            . 'INNER JOIN bases b ON e.base_id = b.id '
            . 'INNER JOIN planetas p ON b.planeta_id = p.id '
            . 'INNER JOIN facciones f ON e.faccion_id = f.id '
            . 'INNER JOIN naves n ON e.nave_id = n.id';

        if ($condiciones !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }

        $sql .= ' ORDER BY e.fecha_salida, e.id';

        $consulta = $this->pdo->prepare($sql);
        $consulta->execute($parametros);

        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare(
            'SELECT e.id, e.nombre, e.fecha_salida, b.nombre AS nombre_base, '
            . 'p.nombre AS nombre_planeta, f.nombre AS nombre_faccion, n.nombre AS nombre_nave '
            . 'FROM expediciones e '
            . 'INNER JOIN bases b ON e.base_id = b.id '
            . 'INNER JOIN planetas p ON b.planeta_id = p.id '
            . 'INNER JOIN facciones f ON e.faccion_id = f.id '
            . 'INNER JOIN naves n ON e.nave_id = n.id '
            . 'WHERE e.id = :id'
        );
        $consulta->execute(['id' => $id]);
        $expedicion = $consulta->fetch();

        return $expedicion === false ? null : $expedicion;
    }

    public function listarTripulacion(int $expedicionId): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT p.nombre, pa.cometido '
            . 'FROM participaciones pa '
            . 'INNER JOIN personajes p ON pa.personaje_id = p.id '
            . 'WHERE pa.expedicion_id = :expedicion_id '
            . 'ORDER BY p.id'
        );
        $consulta->execute(['expedicion_id' => $expedicionId]);

        return $consulta->fetchAll();
    }
}
