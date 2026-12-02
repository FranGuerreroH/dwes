<?php

declare(strict_types=1);

namespace Inventario\Repositorio;

use Inventario\Modelo\Equipo;
use LogicException;
use PDO;

final class EquipoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array<string, string> Categorías indexadas por código. */
    public function listarCategorias(): array
    {
        $consulta = $this->pdo->query('SELECT codigo, nombre FROM categorias ORDER BY nombre');

        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** @return list<array{id: int, nombre: string}> */
    public function listarPorCategoria(string $categoria): array
    {
        // TODO 04. Consultar el listado para una categoría y devolver las filas.
        $consulta = $this->pdo->prepare('SELECT id, nombre FROM equipos WHERE categoria_codigo = ? ORDER BY nombre');
        $consulta->execute([$categoria]);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?Equipo
    {
        // TODO 05. Buscar por ID y, si hay una fila, convertirla en un Equipo.
        $consulta = $this->pdo->prepare(
            'SELECT e.id,
                    e.nombre AS equipo_nombre,
                    e.categoria_codigo,
                    c.nombre AS categoria_nombre,
                    u.nombre AS ubicacion_nombre,
                    e.observaciones
               FROM equipos e
               INNER JOIN categorias c ON c.codigo = e.categoria_codigo
               INNER JOIN ubicaciones u ON u.id = e.ubicacion_id
              WHERE e.id = ?'
        );
        $consulta->execute([$id]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }

        return new Equipo(
            (int) $fila['id'],
            $fila['equipo_nombre'],
            $fila['categoria_codigo'],
            $fila['categoria_nombre'],
            $fila['ubicacion_nombre'],
            $fila['observaciones'],
        );
    }
}
