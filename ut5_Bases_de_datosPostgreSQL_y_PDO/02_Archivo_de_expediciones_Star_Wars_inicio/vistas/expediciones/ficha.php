<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'expediciones';
$expedicion = $datos['expedicion'];

require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/expediciones.php?accion=editar&amp;id=<?= h($expedicion['id']) ?>">Editar</a></p>
    <?php endif; ?>

    <p>Fecha de salida: <?= h($expedicion['fecha_salida']) ?></p>
    <p>Base: <?= h($expedicion['nombre_base']) ?></p>
    <p>Planeta: <?= h($expedicion['nombre_planeta']) ?></p>
    <p>Facción: <?= h($expedicion['nombre_faccion']) ?></p>
    <p>Nave: <?= h($expedicion['nombre_nave']) ?></p>

    <h2>Tripulación</h2>
    <?php if ($datos['tripulacion'] === []): ?>
        <p>Esta expedición no tiene tripulación registrada.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['tripulacion'] as $tripulante): ?>
                <li><?= h($tripulante['nombre']) ?> — <?= h($tripulante['cometido']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<p><a href="/expediciones.php">Volver al listado</a></p>

<?php require dirname(__DIR__) . '/pie.php'; ?>
