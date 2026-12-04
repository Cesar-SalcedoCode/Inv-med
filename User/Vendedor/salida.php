<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body class="container text-center">

    <div class="mb-3">
        <form action="salida2.php" method="get">
            <h2>Retirar Medicamento</h2>
            Cantidad a retirar: <input class="form-control" type="number" name="cantidad" required> 
            Fecha: <input class="form-control" type="date" name="fecha">  <br>
            <?php
                $id=$_GET["id"];
                echo "<input type='hidden' name='oculto' value='".$id."'>";
            ?>
            <input class="form-control" type="hidden" name="tipo" value="S">
            <input class="btn btn-danger" type="submit" value="Retirar">
        </form>
    </div>
</body>
</html>