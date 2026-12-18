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
            'SELECT e.id, e.nombre, e.fecha_salida, e.base_id, e.faccion_id, e.nave_id, '
            . 'b.nombre AS nombre_base, b.planeta_id, '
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
            'SELECT pa.personaje_id, p.nombre, pa.cometido '
            . 'FROM participaciones pa '
            . 'INNER JOIN personajes p ON pa.personaje_id = p.id '
            . 'WHERE pa.expedicion_id = :expedicion_id '
            . 'ORDER BY p.id'
        );
        $consulta->execute(['expedicion_id' => $expedicionId]);

        return $consulta->fetchAll();
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id) '
            . 'VALUES (:nombre, :fecha_salida, :base_id, :faccion_id, :nave_id) RETURNING id'
        );
        $consulta->execute($datos);

        return (int) $consulta->fetchColumn();
    }

    public function actualizar(int $id, array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'UPDATE expediciones SET nombre = :nombre, fecha_salida = :fecha_salida, '
            . 'base_id = :base_id, faccion_id = :faccion_id, nave_id = :nave_id '
            . 'WHERE id = :id RETURNING id'
        );
        $consulta->execute($datos + ['id' => $id]);

        return $consulta->fetchColumn() === false ? 0 : 1;
    }

    public function reemplazarTripulacion(int $expedicionId, array $participaciones): void
    {
        $this->borrarTripulacion($expedicionId);
        $this->insertarTripulacion($expedicionId, $participaciones);
    }

    public function borrarTripulacion(int $expedicionId): void
    {
        $consulta = $this->pdo->prepare(
            'DELETE FROM participaciones WHERE expedicion_id = :expedicion_id'
        );
        $consulta->execute(['expedicion_id' => $expedicionId]);
    }

    public function borrar(int $id): int
    {
        $consulta = $this->pdo->prepare('DELETE FROM expediciones WHERE id = :id');
        $consulta->execute(['id' => $id]);

        return $consulta->rowCount();
    }

    private function insertarTripulacion(int $expedicionId, array $participaciones): void
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO participaciones (expedicion_id, personaje_id, cometido) '
            . 'VALUES (:expedicion_id, :personaje_id, :cometido)'
        );

        foreach ($participaciones as $participacion) {
            $consulta->execute([
                'expedicion_id' => $expedicionId,
                'personaje_id' => $participacion['personaje_id'],
                'cometido' => $participacion['cometido'],
            ]);
        }
    }
}
