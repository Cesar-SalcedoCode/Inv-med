<?php
    $categoria=$_GET['cat'];

    require ("../../conexion.php");
    $query=mysqli_query($conexion, "INSERT INTO `categoria`(`cat`) VALUES ('$categoria')");
    
    header("location:tabla_medicamento.php");
    exit;
    