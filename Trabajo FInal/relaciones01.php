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
    <title>Juan Jose Martinez Hernandez</title>
</head>
<body>
    <div>
        <style>
            :root{
                --color-de-fondo: #4108df;
                --color-de-letras: #09317b;
                --color-de-barra: #2d81e1;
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
    </nav>

    </div>
        <style>
             h1{
      font-family: 'Butlermations Crazy', sans-serif;
      color: var(--color-de-letra);
      text-align: center;
    }
    table{ 
        width: 100%;
        border-collapse: collapse;
        margin-top : 20px;
    }
    th, td{
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid var(--color-de-barra);
    }
        </style>
    <h1>Personajes de Marvel</h1>
    <h2>Personajes</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Alias</th>
            <th>Fecha de Creacion</th>
            <th>Descripcion</th>
            <th>Titulo del Comic</th>
            <th>Nombre del superpoderes</th>
        </tr>
    
    <?php
    $username = "root";
    $password = "";
    $server = "localhost";
    $database = "personajes";
    $conexion = new mysqli($server, $username, $password, $database);
    if($conexion->connect_error){
        die("conexion fallida: " . $conexion->connect_error);
    }
    $sql ="SELECT
p.personajeID AS personajeID,
p.nombre AS nombre,
p.alias AS alias,
p.fechacreacion AS fechacreacion,
p.descripcion AS descripcion,
c.comicID AS comicID,
c.titulo AS titulo,
s.nombre AS nombre_superpoder
FROM personajes p
LEFT JOIN personajecomic pc ON p.personajeID = pc.personajeID
LEFT JOIN comics c on pc.comicID = c.comicID
LEFT JOIN personajesuperpoder ps ON p.personajeID = ps.personajeID
LEFT JOIN superpoderes s ON ps.superpoderID = s.superpoderID";
    $result = $conexion->query($sql);

    if($result->num_rows >0){
        while ($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $row['personajeID'] . "</td>";
            echo "<td>" . $row['nombre'] . "</td>";
            echo "<td>" . $row['alias'] . "</td>";
            echo "<td>" . $row['fechacreacion'] . "</td>";
            echo "<td>" . $row['descripcion'] . "</td>";
            echo "<td>" . $row['titulo'] . "</td>";
            echo "<td>" . $row['nombre_superpoder'] . "</td>";
           echo "</tr>";
        }
    }else{
        echo "<tr><td colspan='9'> No se encontraron personajes. </td></tr>";
    }
    $conexion->close();
    ?>
     </table>
    </body>
    </html>