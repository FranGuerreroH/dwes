<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'naves';
$nave = $datos['nave'];

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/naves.php?accion=editar&amp;id=<?= h($nave['id']) ?>">Editar</a></p>
        <form action="/naves.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($nave['id']) ?>">
            <button type="submit">Eliminar</button>
        </form>
    <?php endif; ?>

    <p>
        Nave <?=  h($nave['nombre']); ?>
        con ID <?=  h($nave['id']); ?>
    </p>
</section>
<p><a href="/naves.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
