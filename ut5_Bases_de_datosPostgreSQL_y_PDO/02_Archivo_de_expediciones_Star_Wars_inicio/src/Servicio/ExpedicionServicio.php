<?php

declare(strict_types=1);

namespace Archivo\Servicio;

use Archivo\Repositorio\ExpedicionRepositorio;
use PDO;
use Throwable;

final class ExpedicionServicio
{
    private readonly ExpedicionRepositorio $repositorio;

    public function __construct(private readonly PDO $pdo)
    {
        $this->repositorio = new ExpedicionRepositorio($pdo);
    }

    public function guardar(array $datos, ?int $id): int
    {
        $participaciones = $datos['participaciones'];
        unset($datos['participaciones']);

        $this->pdo->beginTransaction();
        try {
            if ($id === null) {
                $id = $this->repositorio->crear($datos);
            } elseif ($this->repositorio->actualizar($id, $datos) === 0) {
                $this->pdo->rollBack();
                return 0;
            }

            $this->repositorio->reemplazarTripulacion($id, $participaciones);
            $this->pdo->commit();

            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function borrar(int $id): int
    {
        $this->pdo->beginTransaction();
        try {
            $this->repositorio->borrarTripulacion($id);
            $borrados = $this->repositorio->borrar($id);
            $this->pdo->commit();

            return $borrados;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
