<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Document</title>
</head>
<body>
    <form action='tabla_medicamento.php' method='get'>
            <h2>Agregar Medicamento</h2>
            Nombre de la Medicina: <input type='text' name='nom_med'> <br>
            Cantidad: <input type='number' name='cantidad'> <br>

            <select name="tipo">
               <?php
                    require ("../../conexion.php");
                    $query=mysqli_query($conexion, "SELECT * FROM tipo");
                        while ($fila=mysqli_fetch_array($query)) {
                            echo "<option value='".$fila['id']."'>".$fila["tipo"]."</option>";
                        }
                ?>
            </select>

            <select name="categoria">
                <?php
                    require ("../../conexion.php");
                    $query=mysqli_query($conexion, "SELECT * FROM categoria");
                        while ($fila=mysqli_fetch_array($query)) {
                            echo "<option value='".$fila['id']."'>".$fila["cat"]."</option>";
                        }
                ?>
            </select>
            <input class="btn btn-success" type='submit' value='Añadir'> <br>
    </form>
    
</body>
</html>