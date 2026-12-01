<?php use function App\Soporte\e; ?>
<h2>Crear libro</h2>

<?php if ($error !== null): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="crearLibro.php">
    <label for="titulo">Título</label>
    <input id="titulo" name="titulo" value="<?= e($titulo) ?>" maxlength="200" required>
    <button type="submit">Crear libro</button>
    <a href="index.php" style="border: solid grey; background-color: lightcoral; color: black;">Cancelar</a>
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT1u_H5dNxUUvaA-0BYTDkPKA4JFJ6u56Jb71517TNWoptjfIERme4HT4M&s=10" alt="creaLibro">
</form>
