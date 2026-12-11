<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'planetas';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/planetas.php?accion=nueva">Alta de planetas</a></p>
<?php endif; ?>

<section class="panel">
    <?php if ($datos['planetas'] === []): ?>
        <p>No hay planetas registrados.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['planetas'] as $planeta): ?>
                <li>
                    <a href="/planetas.php?id=<?= h($planeta['id']) ?>"><?= h($planeta['nombre']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>
