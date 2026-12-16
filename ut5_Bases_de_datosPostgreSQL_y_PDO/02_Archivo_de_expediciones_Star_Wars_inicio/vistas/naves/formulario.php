<?php

use function Archivo\Soporte\h;

$seccion = 'naves';
$nave = $datos['nave'] ?? null;

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form action="/naves.php" class="campos panel" method="post">
    <?php if (($nave['id'] ?? null) === null): ?>
        <input type="hidden" name="accion" value="crear">
    <?php else: ?>
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= h($nave['id']) ?>">
    <?php endif; ?>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required value="<?= h($nave['nombre'] ?? '') ?>">
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
