<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.cdnfonts.com/css/black-hoops" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/neon-club-music" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/css/bootstrap-theme.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.1/js/bootstrap.min.js"></script>
    <title>Captura De Datos</title>
</head>
    <body>
    <div>
        <style>
            :root{
                --color-de-fondo: #DF087E;
                --color-de-letras: #ffffff;
                --color-de-barra: #A31E21;
                --color-extra: #0A0A0A;
            }

            body{
                background-color: #000000;
                background-color: #00c3ff44;
            }

            h1{
                font-family: 'NEON CLUB MUSIC', sans-serif;
                color: var(--color-extra);
                text-align: center;
            }

            table{
                width: 80%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            th, td {
                padding: 10px;
                text-align: left;
                border-bottom: 1px solid var(--color-de-letras);
            }
        </style>
    </div>
    <nav class="navbar navbar-light" style="background-color: #1073eb;">
        <div class="container">
            <a class="navbar-brand" href="index.html" style="color: white; font-family: 'Black Hoops', sans-serif;">Juan Jose Martinez Hernandez</a>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="nav navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Practica 1
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="mostrar.php">mostrar.php</a><br>
                            <a class="dropdown-item" href="meterdatos.php">meterdatos.php</a><br>
                            <a class="dropdown-item" href="meterdatos01.php">meterdatos01.php</a><br>
                            <a class="dropdown-item" href="procesar_formulario.php">procesar_formulario.php</a><br>
                            <a class="dropdown-item" href="tablafinal.php">tablafinal.php</a><br>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Practica 2
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <a class="dropdown-item" href="relaciones01.php">Personajes</a><br>
                            <a class="dropdown-item" href="relaciones02.php">Cine</a><br>
                            <a class="dropdown-item" href="relaciones03.php">meterdatos01.php</a><br>
                            <a class="dropdown-item" href="capturadatosrelacionales.php">procesar_formulario.php</a><br>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container">
    <h1>Agregar Personaje de Marvel</h1>
    <form action="insertar_datos.php" method="POST">

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="alias">Alias:</label>
        <input type="text" id="alias" name="alias" required>

        <label for="fecha_creacion">Fecha de Creación:</label>
        <input type="date" id="fecha_creacion" name="fecha_creacion" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" required></textarea>

        <label for="comics">Comics (separados por comas):</label>
        <input type="text" id="comics" name="comics" placeholder="Ejemplo: Spiderman, Ironman" required>

        <label for="superpoderes">Superpoderes (separados por comas):</label>
        <input type="text" id="superpoderes" name="superpoderes" placeholder="Ejemplo: Fuerza, Velocidad" required>

        <input type="submit" value="Guardar Personaje">
    </form>
</div>
<style>
h1 {
    color: #f6a700;
    text-align: center;
    margin-bottom: 20px;
}

form {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #f6a700;
    text-align: center;
}

input[type="text"],
input[type="date"],
textarea {
    width: 80%; /* Ajuste para centrar */
    padding: 10px;
    margin-bottom: 15px;
    border: 2px solid #f6a700;
    border-radius: 5px;
    background-color: #1f1f1f;
    color: yellow;
    text-align: center;
}

input[type="submit"] {
    background-color: #f6a700;
    color: #000;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

input[type="hidden"] {
    display: none;
}

#mensaje {
    margin-top: 15px;
    padding: 10px;
    border-radius: 5px;
}

body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    background: url('gambit.jpg') center/cover no-repeat;
    opacity: 0.3;
}
</style>
</body>
</html>