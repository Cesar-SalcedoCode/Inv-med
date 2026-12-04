<?php

    $nombre=$_GET["nom_med"];
    $cantidad=$_GET["cantidad"];
    $tipo=$_GET["tipo"];
    $categoria=$_GET["categoria"];

    require ("../../conexion.php");
    $query = mysqli_query($conexion, "SELECT * FROM medicinas WHERE nom_med='$nombre'");
    $contador = 0;
    while ($fila = mysqli_fetch_array($query)) {
        $contador = $contador + 1;
        $id = $fila['id'];
        $nueva_cantidad = $fila['cantidad'] + $cantidad;
        mysqli_query($conexion, "UPDATE medicinas SET cantidad = '$nueva_cantidad' WHERE id = '$id'");
        echo "Cantidad actualizada correctamente";
        echo "<br>";
    }
    if ($contador == 0) {
    mysqli_query($conexion, "INSERT INTO medicinas(nom_med, cantidad, tipo, categoria) VALUES ('$nombre', '$cantidad', '$tipo', '$categoria')");
    }
    echo "<a href='tabla_medicamento.php'>Volver a la tabla de medicamentos</a>";
























