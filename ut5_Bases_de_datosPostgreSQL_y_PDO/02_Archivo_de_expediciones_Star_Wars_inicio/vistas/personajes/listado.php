<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'personajes';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/personajes.php?accion=nueva">Alta de personajes</a></p>
<?php endif; ?>

<section class="panel">
    <?php if ($datos['personajes'] === []): ?>
        <p>No hay personajes registrados.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['personajes'] as $personaje): ?>
                <li>
                    <a href="/personajes.php?id=<?= h($personaje['id']) ?>"><?= h($personaje['nombre']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>
