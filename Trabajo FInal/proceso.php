<?php
require_once 'conexion.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'] ?? '';
    $nombrecarro = $_POST['nombrecarro'] ?? '';
    $altura = $_POST['altura'] ?? '';
    $bio = $_POST['bio'] ?? '';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {

        $img_tmp = $_FILES['imagen']['tmp_name'];
        $img_content = file_get_contents($img_tmp);

    } else {
        die("Error al subir la imagen");
    }

    try {
        $sql = "INSERT INTO carros (nombre, nombrecarro, altura, bio, imagen) 
                VALUES (:nombre, :nombrecarro, :altura, :bio, :imagen)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':nombrecarro', $nombrecarro);
        $stmt->bindParam(':altura', $altura);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':imagen', $img_content, PDO::PARAM_LOB);

        $stmt->execute();

        header("Location: cards.php?ok=1");
        exit();

    } catch (PDOException $e) {
        die("Error en la Base de Datos: " . $e->getMessage());
    }
} else {
    header("Location: carros.php");
}
?>