<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'expediciones';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (Sesion::rol() === Sesion::GESTOR): ?>
    <p><a class="boton" href="/expediciones.php?accion=nueva">Alta de expedición</a></p>
<?php endif; ?>

<section class="panel">
    <form action="/expediciones.php" method="get">
        <label>
            Planeta
            <select name="planeta_id">
                <option value="">Todos los planetas</option>
                <?php foreach ($datos['planetas'] as $planeta): ?>
                    <option value="<?= h($planeta['id']) ?>" <?= $datos['planeta_id'] === (int) $planeta['id'] ? 'selected' : '' ?>>
                        <?= h($planeta['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Facción
            <select name="faccion_id">
                <option value="">Todas las facciones</option>
                <?php foreach ($datos['facciones'] as $faccion): ?>
                    <option value="<?= h($faccion['id']) ?>" <?= $datos['faccion_id'] === (int) $faccion['id'] ? 'selected' : '' ?>>
                        <?= h($faccion['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>
</section>

<section class="panel">
    <?php if ($datos['expediciones'] === []): ?>
        <p>No hay expediciones que coincidan con los filtros.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['expediciones'] as $expedicion): ?>
                <li>
                    <a href="/expediciones.php?id=<?= h($expedicion['id']) ?>">
                        <?= h($expedicion['nombre']) ?>
                    </a>
                    — Salida: <?= h($expedicion['fecha_salida']) ?>;
                    Base: <?= h($expedicion['nombre_base']) ?>;
                    Planeta: <?= h($expedicion['nombre_planeta']) ?>;
                    Facción: <?= h($expedicion['nombre_faccion']) ?>;
                    Nave: <?= h($expedicion['nombre_nave']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>
