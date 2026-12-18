<?php

use function Archivo\Soporte\h;

$seccion = 'bases';
$base = $datos['base'] ?? null;

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form action="/bases.php" class="campos panel" method="post">
    <?php if (($base['id'] ?? null) === null): ?>
        <input type="hidden" name="accion" value="crear">
    <?php else: ?>
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= h($base['id']) ?>">
    <?php endif; ?>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required value="<?= h($base['nombre'] ?? '') ?>">
    <label for="planeta_id">Planeta</label>
    <select id="planeta_id" name="planeta_id" required>
        <option value="">Selecciona un planeta</option>
        <?php foreach ($datos['planetas'] as $planeta): ?>
            <option
                value="<?= h($planeta['id']) ?>"
                <?= (string) $planeta['id'] === (string) ($base['planeta_id'] ?? '') ? 'selected' : '' ?>
            >
                <?= h($planeta['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
