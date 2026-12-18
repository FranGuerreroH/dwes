<?php

use function Archivo\Soporte\h;

?>
<fieldset data-tripulacion>
    <legend>Tripulación</legend>
    <div data-filas></div>
    <template data-fila>
        <div class="fila-tripulante">
            <label>
                Personaje
                <select data-campo="personaje_id" required>
                    <option value="">Selecciona un personaje</option>
                    <?php foreach ($personajes as $personaje): ?>
                        <option value="<?= h($personaje['id']) ?>"><?= h($personaje['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Cometido
                <input type="text" data-campo="cometido" maxlength="80" required>
            </label>
            <button type="button" data-quitar>Quitar tripulante</button>
        </div>
    </template>
    <script type="application/json" data-participaciones><?= json_encode(
        $participaciones,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR,
    ) ?></script>
    <button type="button" data-anadir>Añadir tripulante</button>
    <noscript><p>Activa JavaScript para añadir la tripulación.</p></noscript>
</fieldset>
<script src="/js/expediciones.js" defer></script>
