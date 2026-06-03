<?php include 'header.php'; ?>
<div class="container">
    <form action="proceso.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nombre">Nombre Marca:</label>
            <input type="text" name="nombre" id="nombre" placeholder="Ej. Mazda" required>
        </div>
        <div class="form-group">
            <label for="nombrecarro">Nombre Carro:</label>
            <input type="text" name="nombrecarro" id="nombrecarro" placeholder="Ej. Mazda MX-5" required>
        </div>
        <div class="form-group">
            <label for="altura">Altura (m):</label>
            <input type="text" name="altura" id="altura" placeholder="Ej. 1.15m" required>
        </div>
        <div class="form-group">
            <label for="bio">Descripción:</label>
            <input type="text" name="bio" id="bio" placeholder="Descripción de la marca" required>
        </div>
        <div class="form-group">
            <label for="imagen">Fotografía del carro:</label>
            <input type="file" name="imagen" id="imagen" accept="image/*" required>
        </div>

        <button type="submit" name="submit">
            Guardar Carro
        </button>

    </form>
</div>

</body>
</html>