<?php
$username = "root";  //Juan Jose Martinez Hernandez
$password = "";
$server = "localhost";
$database = "personajes";

$conexion = new mysqli($server, $username, $password, $database);

if($conexion->connect_error){
    die("conexion fallida: " . $conexion->connect_error);
}


//son los datos del formulario de la pagina de captura
$nombre = htmlspecialchars($_POST['nombre']);
$alias = htmlspecialchars($_POST['alias']);
$fechacreacion = htmlspecialchars($_POST['fechacreacion']);
$descripcion = htmlspecialchars($_POST['descripcion']);
$comics = $_POST['comics'];
$superpoderes = $_POST['superpoderes'];


//aqui agrego los valores a la tabla de personajes
$sql_personaje = "INSERT INTO personajes (nombre, alias, fechacreacion, descripcion) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql_personaje);
$stmt->bind_param("ssss", $nombre, $alias, $fechacreacion, $descripcion);
$stmt->execute();
$personaje_id = $stmt->insert_id;
$stmt->close();

// Insertar cómics en la tabla Comics y relacionarlos con el personaje
foreach ($comics as $comic_titulo) {
    $comic_titulo = trim($comic_titulo);

    // Verificar si el cómic ya existe en la base de datos
    $sql_comic = "SELECT comicID FROM comics WHERE titulo = ?";
    $stmt = $conexion->prepare($sql_comic);
    $stmt->bind_param("s", $comic_titulo);
    $stmt->execute();
    $result = $stmt->get_result();
}

if ($result->num_rows > 0) {
    $comic_id = $result->fetch_assoc()['comicID'];
} else {
    // Insertar el cómic si no existe
    $sql_insert_comic = "INSERT INTO comics (titulo) VALUES (?)";
    $stmt_insert = $conexion->prepare($sql_insert_comic);
    $stmt_insert->bind_param("s", $comic_titulo);
    $stmt_insert->execute();
    $comic_id = $stmt_insert->insert_id;
    $stmt_insert->close();
}

// Relacionar el personaje con el cómic
$sql_personaje_comic = "INSERT INTO personajecomic (personajeID, comicID) VALUES (?, ?)";
$stmt_relacion = $conexion->prepare($sql_personaje_comic);
$stmt_relacion->bind_param("ii", $personaje_id, $comic_id);
$stmt_relacion->execute();
$stmt_relacion->close();

// Insertar superpoderes en la tabla Superpoderes y relacionarlos con el personaje
foreach ($superpoderes as $superpoder_nombre) {
    $superpoder_nombre = trim($superpoder_nombre);

    // Verificar si el superpoder ya existe en la base de datos
    $sql_superpoder = "SELECT superpoderID FROM superpoderes WHERE nombre = ?";
    $stmt = $conexion->prepare($sql_superpoder);
    $stmt->bind_param("s", $superpoder_nombre);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $superpoder_id = $result->fetch_assoc()['superpoderID'];
    } else {
        // Insertar el superpoder si no existe
        $sql_insert_superpoder = "INSERT INTO superpoderes (nombre) VALUES (?)";
        $stmt_insert = $conexion->prepare($sql_insert_superpoder);
        $stmt_insert->bind_param("s", $superpoder_nombre);
        $stmt_insert->execute();
        $superpoder_id = $stmt_insert->insert_id;
        $stmt_insert->close();
    }
    // Relacionar el personaje con el superpoder
$sql_personaje_superpoder = "INSERT INTO personajesuperpoder (personajeID, superpoderID) VALUES (?, ?)";
$stmt_relacion = $conexion->prepare($sql_personaje_superpoder);
$stmt_relacion->bind_param("ii", $personaje_id, $superpoder_id);
$stmt_relacion->execute();
$stmt_relacion->close();

}

// Cerrar la conexión
$conexion->close();

// Redireccionar al listado de personajes
header("Location: relaciones01.php");
exit();

?>