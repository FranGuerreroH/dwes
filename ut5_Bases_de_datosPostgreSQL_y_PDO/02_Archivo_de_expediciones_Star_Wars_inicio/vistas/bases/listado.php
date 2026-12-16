<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'bases';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/bases.php?accion=nueva">Alta de bases</a></p>
<?php endif; ?>

<section class="panel">
    <?php if ($datos['bases'] === []): ?>
        <p>No hay bases registradas.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['bases'] as $base): ?>
                <li>
                    <a href="/bases.php?id=<?= h($base['id']) ?>"><?= h($base['nombre']) ?> (<?= h($base['nombre_planeta']) ?>)</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>
