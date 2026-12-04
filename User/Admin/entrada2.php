<?php
    $id = $_GET["id"];
    $cantidad=$_GET["cantidad"];
    $fecha=$_GET["fecha"];
    $oculto=$_GET["tipo"];

        require ("../../conexion.php");
        $query=mysqli_query($conexion, "INSERT INTO movimiento(`id_med`, `cantidad`, `fecha`, `tipo`) VALUES ( '$id', '$cantidad', '$fecha', '$oculto')");

        $consulta = mysqli_query($conexion, "SELECT cantidad FROM medicinas WHERE id = '$id'");
        if ($fila = mysqli_fetch_array($consulta)) {
            $nueva_cantidad = $fila['cantidad'] + $cantidad;
            mysqli_query($conexion, "UPDATE medicinas SET cantidad = '$nueva_cantidad' WHERE id = '$id'");
        }
        if ($query) {
            echo "<br>";
            echo "Registro completado";
            echo "<br>";
            echo "<a href='tabla_medicamento.php'>Volver a la tabla de medicamentos</a>";
        }