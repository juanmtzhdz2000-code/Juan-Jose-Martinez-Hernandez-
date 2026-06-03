<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro y Visualización de Superhéroes</title>
    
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
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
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
            margin-bottom: 40px;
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

        tr:hover {
            background-color: var(--color-extra);
            color: #000000;
        }

        .mensaje-exito {
            color: lightgreen;
            margin-bottom: 15px;
        }

        .mensaje-error {
            color: red;
            margin-bottom: 15px;
        }

    </style>
</head>
<body>

<form method="post">
    <h1>Archivo de Superhéroes</h1>

    <?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "trabajo1";

    $conexion = new mysqli($server, $username, $password, $database);

    if ($conexion->connect_error) {
        die("<p class='mensaje-error'>Conexión fallida: " . $conexion->connect_error . "</p>");
    }

    if(isset($_POST['guardar'])){

        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $personaje = $_POST['personaje'];
        $altura = $_POST['altura'];
        $peso = $_POST['peso'];
        $poderes = $_POST['poderes'];
        $sexo = $_POST['sexo'];
        $debilidad = $_POST['debilidad'];
        $creacion = $_POST['creacion'];
        $biografia = $_POST['biografia'];

        $stmt = $conexion->prepare("INSERT INTO trabajo1 
        (id, nombre, personaje, altura, peso, poderes, sexo, debilidad, creacion, biografia) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if($stmt){

            $stmt->bind_param("isssssssss",
                $id,
                $nombre,
                $personaje,
                $altura,
                $peso,
                $poderes,
                $sexo,
                $debilidad,
                $creacion,
                $biografia
            );
            
            $stmt->close();
        }
    }
    ?>

    <label>ID del Héroe:</label>
    <input type="number" name="id" required>

    <label>Nombre Real:</label>
    <input type="text" name="nombre" required>

    <label>Personaje (Alias):</label>
    <input type="text" name="personaje" required>

    <label>Altura:</label>
    <input type="text" name="altura" required>

    <label>Peso:</label>
    <input type="text" name="peso" required>

    <label>Poderes:</label>
    <textarea name="poderes" required></textarea>

    <label>Sexo:</label>
    <input type="text" name="sexo" required>

    <label>Debilidad:</label>
    <textarea name="debilidad" required></textarea>

    <label>Fecha de Creación:</label>
    <input type="date" name="creacion" required>

    <label>Biografía:</label>
    <textarea name="biografia" required></textarea>

    <input type="submit" name="guardar" value="Guardar en Base de Datos">

    <div class="footer-text">PROTOCOLO DE SEGURIDAD ACTIVO</div>
</form>

<?php
$sql ="SELECT * FROM trabajo1";
$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Personaje</th>
                <th>Altura</th>
                <th>Peso</th>
                <th>Poderes</th>
                <th>Debilidad</th>
                <th>Sexo</th>
                <th>Creación</th>
                <th>Biografía</th>
            </tr>";

    while($row = $resultado->fetch_assoc()){
        echo "<tr>
                <td>".htmlspecialchars($row["id"])."</td>
                <td>".htmlspecialchars($row["nombre"])."</td>
                <td>".htmlspecialchars($row["personaje"])."</td>
                <td>".htmlspecialchars($row["altura"])."</td>
                <td>".htmlspecialchars($row["peso"])."</td>
                <td>".htmlspecialchars($row["poderes"])."</td>
                <td>".htmlspecialchars($row["debilidad"])."</td>
                <td>".htmlspecialchars($row["sexo"])."</td>
                <td>".htmlspecialchars($row["creacion"])."</td>
                <td>".htmlspecialchars($row["biografia"])."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:white;'>No hay registros aún.</p>";
}

$conexion->close();
?>

</body>
</html>