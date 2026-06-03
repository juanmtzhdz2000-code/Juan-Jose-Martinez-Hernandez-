<?php
require_once 'conexion.php';
include 'header.php';

    $sql = "SELECT * FROM carros ORDER BY id_carro DESC";
    $stmt = $pdo->query($sql);
    $carros = $stmt->fetchAll();
?>

<div class="container">
    <h2>Listado de Carros</h2>

    <div class="row">
        <?php foreach ($carros as $carro): ?>

            <div class="col-md-4">
                <div class="panel panel-primary">

                <div class="panel-heading">
                     <?php echo htmlspecialchars($carro['nombre']); ?>
                </div>
                
                <div class="panel-body">
                <img src="data:image/jpeg;base64,<?php echo base64_encode($carro['imagen']); ?>"
                     alt="Carro" 
                     style="width:100%; height:200px; object-fit:cover;">

                <p><strong>Carro:</strong> <?php echo $carro['nombrecarro']; ?></p>
                <p><strong>Altura:</strong> <?php echo $carro['altura']; ?></p>
                <p><strong>Descripción:</strong> <?php echo $carro['bio']; ?></p>
                </div>

                </div>
            </div>
        
        <?php endforeach; ?>

    </div>
</div>

</body>
</html>