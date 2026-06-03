<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conexión a Base de Datos</title>

    <style>
        :root {
            --color-de-fondo: #fff7d6;
            --color-de-letras: #333333;     
            --color-de-barra: #e74c3c;      
            --color-de-botones: #f1c40f;    
            --color-extra: #f9e79f;         
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('imagen.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            min-height: 100vh;
            padding: 40px 20px;
            text-align: center;
        }

        h1 {
            color: #ffffff;
            margin-bottom: 5px;
        }

        h3 {
            color: #dcdcdc;
            margin-bottom: 30px;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 90%;
            background-color: var(--color-de-fondo);
            color: var(--color-de-letras);
            box-shadow: 0px 4px 10px rgba(0,0,0,0.8);
            border: 2px solid var(--color-de-barra);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: var(--color-de-barra);
            color: var(--color-de-letras);
            padding: 12px;
            border: 1px solid var(--color-de-botones);
            text-transform: uppercase;
        }

        td {
            padding: 10px;
            border: 1px solid var(--color-de-botones);
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: rgba(247, 220, 111, 0.5); 
        }

        tr:hover {
            background-color: var(--color-extra);
            color: #000000;
            transition: 0.3s;
        }

        img {
            width: 200px;
            height: auto;
        }
    </style>
</head>

<body>

<div class="overlay">

<h1>Aquí voy a mostrar mi tabla</h1>
<h3>Juan Jose Martinez Hernandez</h3>

<?php
$username = "root";
$password = "";
$server = "localhost";
$database = "trabajo1";

$conexion = new mysqli($server, $username, $password, $database);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$sql = "SELECT * FROM trabajo1";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {

    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Personaje</th>
            <th>Altura</th>
            <th>Peso</th>
            <th>Poderes</th>
            <th>Sexo</th>
            <th>Debilidad</th>
            <th>Creacion</th>
            <th>Biografia</th>
            <th>Imagen</th>
          </tr>";

    while ($row = $resultado->fetch_assoc()) {

        echo "<tr>
                <td>" . ($row["id"]) . "</td>
                <td>" . ($row["nombre"]) . "</td>
                <td>" . ($row["personaje"]) . "</td>
                <td>" . ($row["altura"]) . "</td>
                <td>" . ($row["peso"]) . "</td>
                <td>" . ($row["poderes"]) . "</td>
                <td>" . ($row["sexo"]) . "</td>
                <td>" . ($row["debilidad"]) . "</td>
                <td>" . ($row["creacion"]) . "</td>
                <td>" . ($row["biografia"]) . "</td>
                <td>";

        if (!empty($row["imagen"])) {
            echo "<img src='data:image/jpeg;base64," . base64_encode($row["imagen"]) . "'>";
        } else {
            echo "Sin Imagen";
        }

        echo "</td></tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color:white;'>No hay registros en la tabla.</p>";
}

$conexion->close();
?>

</div>

</body>
</html>