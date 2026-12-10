<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';
$planeta = $datos['planeta'];

require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <p>
        Planeta <?=  h($datos['planeta']['nombre']); ?>
        con ID <?=  h($datos['planeta']['id']); ?>
    </p>
</section>
<p><a href="/planetas.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
