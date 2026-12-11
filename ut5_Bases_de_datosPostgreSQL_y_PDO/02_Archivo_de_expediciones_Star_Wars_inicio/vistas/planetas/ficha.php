<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'planetas';
$planeta = $datos['planeta'];

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/planetas.php?accion=editar&amp;id=<?= h($planeta['id']) ?>">Editar</a></p>
        <form action="/planetas.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($planeta['id']) ?>">
            <button type="submit">Eliminar</button>
        </form>
    <?php endif; ?>

    <p>
        Planeta <?=  h($datos['planeta']['nombre']); ?>
        con ID <?=  h($datos['planeta']['id']); ?>
    </p>
</section>
<p><a href="/planetas.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
