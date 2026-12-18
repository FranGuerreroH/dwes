<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
$expedicion = $datos['expedicion'] ?? [];
$personajes = $datos['personajes'];
$participaciones = $datos['participaciones'];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form action="/expediciones.php" class="campos panel" method="post">
    <?php if (($expedicion['id'] ?? null) === null): ?>
        <input type="hidden" name="accion" value="crear">
    <?php else: ?>
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
    <?php endif; ?>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required value="<?= h($expedicion['nombre'] ?? '') ?>">
    <label for="fecha_salida">Fecha de salida</label>
    <input type="date" id="fecha_salida" name="fecha_salida" required value="<?= h($expedicion['fecha_salida'] ?? '') ?>">
    <label for="base_id">Base</label>
    <select id="base_id" name="base_id" required>
        <option value="">Selecciona una base</option>
        <?php foreach ($datos['bases'] as $base): ?>
            <option
                value="<?= h($base['id']) ?>"
                <?= (string) $base['id'] === (string) ($expedicion['base_id'] ?? '') ? 'selected' : '' ?>
            >
                <?= h($base['nombre']) ?> — <?= h($base['nombre_planeta']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="faccion_id">Facción</label>
    <select id="faccion_id" name="faccion_id" required>
        <option value="">Selecciona una facción</option>
        <?php foreach ($datos['facciones'] as $faccion): ?>
            <option
                value="<?= h($faccion['id']) ?>"
                <?= (string) $faccion['id'] === (string) ($expedicion['faccion_id'] ?? '') ? 'selected' : '' ?>
            >
                <?= h($faccion['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="nave_id">Nave</label>
    <select id="nave_id" name="nave_id" required>
        <option value="">Selecciona una nave</option>
        <?php foreach ($datos['naves'] as $nave): ?>
            <option
                value="<?= h($nave['id']) ?>"
                <?= (string) $nave['id'] === (string) ($expedicion['nave_id'] ?? '') ? 'selected' : '' ?>
            >
                <?= h($nave['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php require dirname(__DIR__) . '/fragmentos/tripulacion.php'; ?>
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
