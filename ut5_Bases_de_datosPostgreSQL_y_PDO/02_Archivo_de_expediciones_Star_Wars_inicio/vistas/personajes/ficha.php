<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'personajes';
$personaje = $datos['personaje'] ?? null;

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/personajes.php?accion=editar&amp;id=<?= h($personaje['id']) ?>">Editar</a></p>
        <form action="/personajes.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($personaje['id']) ?>">
            <button type="submit">Eliminar</button>
        </form>
    <?php endif; ?>

    <p>
        Personaje <?=  h($datos['personaje']['nombre']); ?>
        con ID <?=  h($datos['personaje']['id']); ?>
    </p>
</section>
<p><a href="/personajes.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
