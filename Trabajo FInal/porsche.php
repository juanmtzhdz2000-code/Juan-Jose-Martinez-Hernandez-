<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "carrosporsche";

$conexion = new mysqli($servidor, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

$sql = "SELECT 
carros.id_carro,
modelos.nombre_modelo,
motores.tipo_motor,
motores.caballos_fuerza,
colores.nombre_color,
carros.precio,
carros.anio,
clientes.nombre AS cliente,
concesionarios.nombre AS concesionario,
ventas.fecha_venta

FROM carros
LEFT JOIN modelos ON carros.id_modelo = modelos.id_modelo
LEFT JOIN motores ON carros.id_motor = motores.id_motor
LEFT JOIN colores ON carros.id_color = colores.id_color
LEFT JOIN ventas ON carros.id_carro = ventas.id_carro
LEFT JOIN clientes ON ventas.id_cliente = clientes.id_cliente
LEFT JOIN concesionarios ON ventas.id_concesionario = concesionarios.id_concesionario";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carros Porsche</title>

<style>

body{
font-family: Arial, sans-serif;
background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
margin:0;
padding:40px;
color:white;
text-align:center;
}

h1{
margin-bottom:30px;
}

table{
width:90%;
margin:auto;
border-collapse:collapse;
background:white;
color:black;
border-radius:10px;
overflow:hidden;
box-shadow:0px 5px 20px rgba(0,0,0,0.4);
}

th{
background:#000;
color:#fff;
padding:12px;
}

td{
padding:10px;
}

tr:nth-child(even){
background:#f2f2f2;
}

tr:hover{
background:#ddd;
transition:0.3s;
}

</style>

</head>

<body>

<h1>Lista de Carros Porsche</h1>

<table>
<tr>
<th>ID</th>
<th>Modelo</th>
<th>Motor</th>
<th>Caballos</th>
<th>Color</th>
<th>Precio</th>
<th>Año</th>
<th>Cliente</th>
<th>Concesionario</th>
<th>Fecha Venta</th>
</tr>

<?php
if ($resultado->num_rows > 0) {
while($fila = $resultado->fetch_assoc()) {
echo "<tr>";
echo "<td>".$fila["id_carro"]."</td>";
echo "<td>".$fila["nombre_modelo"]."</td>";
echo "<td>".$fila["tipo_motor"]."</td>";
echo "<td>".$fila["caballos_fuerza"]."</td>";
echo "<td>".$fila["nombre_color"]."</td>";
echo "<td>$".$fila["precio"]."</td>";
echo "<td>".$fila["anio"]."</td>";
echo "<td>".$fila["cliente"]."</td>";
echo "<td>".$fila["concesionario"]."</td>";
echo "<td>".$fila["fecha_venta"]."</td>";
echo "</tr>";
}
}else{
echo "<tr><td colspan='10'>No hay registros</td></tr>";
}
?>

</table>

</body>
</html>

<?php
$conexion->close();
?>