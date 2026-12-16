<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'bases';
$base = $datos['base'];

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/bases.php?accion=editar&amp;id=<?= h($base['id']) ?>">Editar</a></p>
        <form action="/bases.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($base['id']) ?>">
            <button type="submit">Eliminar</button>
        </form>
    <?php endif; ?>

    <p>
        Base <?=  h($datos['base']['nombre']); ?>
        con ID <?=  h($datos['base']['id']); ?>
        en el planeta <?=  h($datos['base']['nombre_planeta']); ?>
    </p>
</section>
<p><a href="/bases.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
