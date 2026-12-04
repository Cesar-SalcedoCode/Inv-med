<?php
    $tipo=$_GET['tipo'];

    require ("../../conexion.php");
    $query=mysqli_query($conexion, "INSERT INTO `tipo`(`tipo`) VALUES ('$tipo')");

    header("location:tipo.php");
    exit;