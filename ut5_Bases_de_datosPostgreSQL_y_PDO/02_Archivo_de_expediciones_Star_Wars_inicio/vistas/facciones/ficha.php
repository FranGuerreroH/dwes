<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'facciones';
$faccion = $datos['faccion'];

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/facciones.php?accion=editar&amp;id=<?= h($faccion['id']) ?>">Editar</a></p>
        <form action="/facciones.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($faccion['id']) ?>">
            <button type="submit">Eliminar</button>
        </form>
    <?php endif; ?>

    <p>
        Facción <?=  h($datos['faccion']['nombre']); ?>
        con ID <?=  h($datos['faccion']['id']); ?>
    </p>
</section>
<p><a href="/facciones.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
