<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla final</title>

    <style>
        :root {
            --color-de-fondo: #0F0F0F;
            --color-de-letras: #D3CE3E;
            --color-de-barra: #3A3621;
            --color-de-botones: #7F7A8C;
            --color-extra: #E1922A;
        }

        body {
            background-color: #050507;
            color: white;
            font-family: 'NEON CLUB MUSIC', sans-serif;
            color: var(--color-extra);
            text-align: center;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 90%;
            background-color: var(--color-de-fondo);
            color: var(--color-de-letras);
            box-shadow: 0px 4px 10px rgba(0,0,0,0.8);
            border: 1px solid var(--color-de-barra);
        }

        th {
            background-color: var(--color-de-barra);
            color: var(--color-de-letras);
            padding: 10px;
            border: 1px solid var(--color-de-botones);
        }

        td {
            padding: 8px;
            border: 1px solid var(--color-de-botones);
        }

        tr:nth-child(even) {
            background-color: rgba(58, 54, 33, 0.5);
        }
    </style>
</head>
<body>

<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

$username = "root";
$password = "";
$server = "localhost";
$database = "trabajo1";
$conexion = new mysqli($server, $username, $password, $database);
if (!$conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
if(isset($_POST['id'])){

    $id = $conexion->real_escape_string($_POST['id']);

    $extraerdato = $conexion->query("SELECT * FROM trabajo1 WHERE id = $id");

    if ($extraerdato && $extraerdato->num_rows > 0) {

        $fetch = $extraerdato->fetch_assoc();

    if(isset($_POST['id'])){

    $id = $conexion->real_escape_string($_POST['id']);

    $extraerdato = $conexion->query("SELECT * FROM trabajo1 WHERE id = $id");

    if ($extraerdato && $extraerdato->num_rows > 0) {

        $fetch = $extraerdato->fetch_assoc();

        $nombre = $fetch['nombre'];
        $personaje  = $fetch['personaje'];
        $altura     = $fetch['altura'];
        $peso       = $fetch['peso'];
        $poderes    = $fetch['poderes'];
        $sexo       = $fetch['sexo'];
        $debilidad  = $fetch['debilidad'];
        $creacion   = $fetch['creacion'];
        $biografia  = $fetch['biografia'];
        $imagen     = base64_encode($fetch['imagen']);
} else {
    echo "<p>No se encontró el personaje con el ID proporcionado.</p>";
    exit;
}
} else {
    echo "<p>No se recibió un ID válido.</p>";
    exit;
}
?>

<div class="personajes">
    <div class="nombre"> Nombre Clave: <?php echo $nombre; ?><br></div><br>
</div> 


</body>
</html>