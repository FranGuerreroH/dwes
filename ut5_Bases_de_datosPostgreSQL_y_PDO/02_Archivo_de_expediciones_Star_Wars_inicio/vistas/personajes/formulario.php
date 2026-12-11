<?php

use function Archivo\Soporte\h;

$seccion = 'personajes';
$personaje = $datos['personaje'] ?? null;

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form action="/personajes.php" class="campos panel" method="post">
    <?php if (($personaje['id'] ?? null) === null): ?>
        <input type="hidden" name="accion" value="crear">
    <?php else: ?>
        <input type="hidden" name="accion" value="actualizar">
        <input type="hidden" name="id" value="<?= h($personaje['id']) ?>">
    <?php endif; ?>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required value="<?= h($personaje['nombre'] ?? '') ?>">
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
