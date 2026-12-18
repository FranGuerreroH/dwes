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
    <form action="/personajes.php" method="get">
        <label for="nombre">Nombre</label>
        <input type="search" id="nombre" name="nombre" value="<?= h($datos['nombre']) ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($datos['personajes'] === []): ?>
        <p><?= $datos['nombre'] === '' ? 'No hay personajes registrados.' : 'No hay personajes que coincidan con la búsqueda.' ?></p>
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
