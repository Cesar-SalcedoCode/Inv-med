<?php
    $usuario=$_GET["usuario"];
    $clave=$_GET["clave"];
        require ("../../conexion.php");
        $query=mysqli_query($conexion, "SELECT * FROM usuario");

        while ($fila=mysqli_fetch_array($query)) {
            if ($usuario == $fila["usuario"] && $clave == $fila["clave"]) {
                header("location:tabla_medicamento.php");
                exit;
            } else {
                header("location:login.php");
                exit;
            }
        }

            
            