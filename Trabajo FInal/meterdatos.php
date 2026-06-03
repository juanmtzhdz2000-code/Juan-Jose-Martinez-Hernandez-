<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Superhéroes | Gotham City</title>
    
    <style>
        :root {
            --color-de-fondo: #0F0F0F;
            --color-de-letras: #D3CE3E;
            --color-de-barra: #3A3621;
            --color-de-botones: #7F7A8C;
            --color-extra: #E1922A;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--color-de-fondo);
            color: #ffffff;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: url('imagen.jpg') center/cover no-repeat;
            opacity: 0.25;
        }

        h1 {
            color: var(--color-de-letras);
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--color-de-barra);
            padding-bottom: 10px;
        }

        form {
            width: 90%;
            max-width: 600px;
            background: rgba(20, 20, 20, 0.9);
            padding: 35px;
            border-radius: 12px;
            border: 1px solid var(--color-de-barra);
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--color-de-letras);
            font-weight: bold;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--color-de-barra);
            border-radius: 5px;
            background-color: #000000;
            color: #ffffff;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--color-extra);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="submit"] {
            background-color: var(--color-de-letras);
            color: #000000;
            padding: 15px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            font-size: 1rem;
            text-transform: uppercase;
            transition: background 0.3s, transform 0.1s;
        }

        input[type="submit"]:hover {
            background-color: var(--color-extra);
        }

        input[type="submit"]:active {
            transform: scale(0.98);
        }

        .footer-text {
            text-align: center;
            font-size: 0.75rem;
            color: var(--color-de-botones);
            margin-top: 15px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <form method="post" action="mostrar.php">
        <h1>Archivo de Superhéroes</h1>

        <label for="id">ID del Héroe:</label>
        <input type="number" name="id" id="id" placeholder="Ej: 001" required>

        <label for="nombre">Nombre Real:</label>
        <input type="text" name="nombre" id="nombre" required>

        <label for="personaje">Personaje (Alias):</label>
        <input type="text" name="personaje" id="personaje" required>

        <label for="altura">Altura:</label>
        <input type="text" name="altura" id="altura" placeholder="Ej: 1.88 m" required>

        <label for="edad">Edad:</label>
        <input type="number" name="edad" id="edad" required>

        <label for="peso">Peso:</label>
        <input type="text" name="peso" id="peso" placeholder="Ej: 85 kg" required>

        <label for="poderes">Poderes:</label>
        <textarea name="poderes" id="poderes" placeholder="Describe sus habilidades..." required></textarea>

        <label for="debilidad">Debilidad:</label>
        <textarea name="debilidad" id="debilidad" placeholder="Ej: Kryptonita..." required></textarea>

        <label for="sexo">Sexo:</label>
        <input type="text" name="sexo" id="sexo" required>

        <label for="creacion">Fecha de Creación:</label>
        <input type="date" name="creacion" id="creacion" required>

        <label for="biografia">Biografía:</label>
        <textarea name="biografia" id="biografia" placeholder="Historia completa del héroe..." required></textarea>

        <input type="submit" value="Guardar en Base de Datos">

        <div class="footer-text">PROTOCOLO DE SEGURIDAD ACTIVO</div>
    </form>

</body>
</html>