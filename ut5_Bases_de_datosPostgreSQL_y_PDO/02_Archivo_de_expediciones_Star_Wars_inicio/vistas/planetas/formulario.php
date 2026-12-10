<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form action="/planetas.php" class="campos panel" method="post">
    <input type="hidden" name="accion" value="crear">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="80" required>
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
