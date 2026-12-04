<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <form action="tipo2.php" method="get">
        Agregar Tipo: <input type="text" name="tipo">
        <input class="btn btn-success" type="submit" value="Añadir">
    </form>

    <?php
        require ("../../conexion.php");
        $query=mysqli_query($conexion, "SELECT * FROM tipo");
        
            while ($fila=mysqli_fetch_array($query)) {
                echo $fila['tipo']. "<br> <br>"; 
                echo "<a href='tabla_medicamento.php'>Volver a la tabla de medicamento</a>";
            }
    ?>
</body>
</html>