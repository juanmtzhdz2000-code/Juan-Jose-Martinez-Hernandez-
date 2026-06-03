<?php
$username = "root";
$password = "";
$servername = "localhost"; 
$database = "carros";

try {
    // Creamos la conexión con el driver de MySQL
    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password);

    // Configuramos para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Definimos el modo de obtención de datos por defecto como array asociativo
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si hay error, lo mostramos y detenemos la ejecución
    die("Error de conexión: " . $e->getMessage());
}
?>