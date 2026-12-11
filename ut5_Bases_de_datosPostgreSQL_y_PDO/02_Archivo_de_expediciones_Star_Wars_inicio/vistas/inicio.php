<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$seccion = 'inicio';
require __DIR__ . '/cabecera.php';

$areas = [
    'planetas' => ['Planetas', 'Consulta el catálogo de planetas.', 'planetas.webp', ''],
    'expediciones' => ['Expediciones', 'Consulta las salidas y su tripulación.', 'r2-d2.jpg', 'R2-D2'],
    'naves' => ['Naves', 'Recorre el catálogo de transportes.', 'halcon-milenario.jpg', 'El Halcón Milenario en un hangar'],
    'bases' => ['Bases', 'Consulta las bases y en qué planeta se encuentran.', 'naves.webp', ''],
    'facciones' => ['Facciones', 'Consulta las facciones de la galaxia.', 'expediciones.webp', ''],
    'personajes' => ['Personajes', 'Consulta el catálogo de personajes.', 'grogu.jpg', 'Grogu'],
];
?>
<section class="portada" aria-labelledby="titulo-archivo">
    <div class="portada-texto">
        <p class="portada-contexto">Star Wars</p>
        <h1 id="titulo-archivo">Archivo de<br>Expediciones</h1>
        <p class="portada-descripcion">Planetas, naves y tripulaciones de las expediciones de la galaxia.</p>
        <?php if ($usuario === null): ?>
            <a class="boton" href="/sesion.php">Acceder al archivo <span aria-hidden="true"> →</span></a>
        <?php elseif (isset($enlacesArchivo['expediciones'])): ?>
            <a class="boton" href="/expediciones.php">Ver expediciones <span aria-hidden="true"> →</span></a>
        <?php else: ?>
            <p class="portada-estado">La sesión está iniciada.</p>
        <?php endif; ?>
    </div>
</section>
<section class="areas" aria-label="Secciones del archivo">
    <?php foreach ($areas as $ruta => [$nombre, $descripcion, $imagen, $alternativo]): ?>
        <article class="area">
            <img src="/img/<?= h($imagen) ?>" alt="<?= h($alternativo) ?>">
            <div class="area-texto">
                <h2>
                    <?php if ($usuario !== null && isset($enlacesArchivo[$ruta])): ?>
                        <a href="/<?= h($ruta) ?>.php"><?= h($nombre) ?> <span aria-hidden="true">→</span></a>
                    <?php else: ?>
                        <?= h($nombre) ?>
                    <?php endif; ?>
                </h2>
                <p><?= h($descripcion) ?></p>
                <?php if ($ruta === 'planetas' && $rol === Sesion::GESTOR): ?>
                    <p><a class="boton" href="/planetas.php?accion=nueva">Alta de planetas</a></p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/pie.php'; ?>
