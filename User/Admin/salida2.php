<?php
    $cantidad=$_GET["cantidad"];
    $fecha=$_GET["fecha"];
    $id=$_GET["oculto"];
    $tipo=$_GET["tipo"];
        require ("../../conexion.php");
        mysqli_query($conexion, "INSERT INTO movimiento(id_med, cantidad, fecha, tipo) VALUES ('$id', '$cantidad', '$fecha', '$tipo')");
        $consulta = mysqli_query($conexion, "SELECT cantidad FROM medicinas WHERE id = '$id'");
        if ($fila = mysqli_fetch_array($consulta)) {
            if ($fila['cantidad'] >= $cantidad) {
                mysqli_query($conexion, "INSERT INTO movimiento(id_med, cantidad, fecha, tipo) VALUES ('$id', '$cantidad', '$fecha', '$tipo')");
                $cantidadNueva = $fila['cantidad'] - $cantidad;
                mysqli_query($conexion, "UPDATE medicinas SET cantidad = '$cantidadNueva' WHERE id = '$id'");

                if ($cantidadNueva  == 0) {
                 mysqli_query($conexion, "DELETE FROM medicinas WHERE id = '$id'");
        }
        echo "Datos guardados<br>";
    } else {
        echo "Cantidad insuficiente para retirar<br>";
    }
}
echo "<a href='tabla_medicamento.php'>Volver a la tabla de medicamentos</a>";
        
        
        




            