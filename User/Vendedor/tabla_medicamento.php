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

    <h2>Tabla De Medicinas</h2>

    <table id="myTable" class="table table-bordered display">
        <thead> 
            <tr>
                <th>Nombre</th>
                <th>Cantidad</th>
                <!-- <th></th> --> 
                <th></th> 
            </tr>
        </thead>
        <tbody>

        <?php
            require ("../../conexion.php");
            $query=mysqli_query($conexion, "SELECT * FROM medicinas");

            while ($fila=mysqli_fetch_array($query)) {
                $id=$fila['id'];

                echo "<tr>";
                   
                    echo "<th>". $fila['nom_med']. "</td>";
                            
                                echo "<th>" .$fila['cantidad']. "</td>";
                           
                    /*echo "<td><a class='btn btn-primary' href='entrada.php?id=".$fila['id']."'>Entrada</a></td>"; */
                    echo "<td><a class='btn btn-danger' href='salida.php?id=".$fila['id']."'>Salida</a></td>"; 
                echo "</tr>";
            }
        ?>
        </tbody>
    </table>

    <!--
            <br> <br>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Añadir Medicina
            </button>

            
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Medicina</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                <form action='agregar2.php' method='get'>
                    <h2>Agregar Medicamento</h2> <br>
                    Nombre de la Medicina: <input type='text' name='nom_med'> <br>
                    Cantidad: <input type='number' name='cantidad'> <br>

                    <select name="tipo">
                    <?php
                        /*

                        require ("../../conexion.php");
                        $query=mysqli_query($conexion, "SELECT * FROM tipo");
                            while ($fila=mysqli_fetch_array($query)) {
                                echo "<option value='".$fila['id']."'>".$fila["tipo"]."</option>";
                            }
                    </select>

                    <select name="categoria">
                       
                            require ("../../conexion.php");
                            $query=mysqli_query($conexion, "SELECT * FROM categoria");
                                while ($fila=mysqli_fetch_array($query)) {
                                    echo "<option value='".$fila['id']."'>".$fila["ca"]."</option>";
                                }
                        */
                        ?>
                    </select>
    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success" value="Añadir">
                </div>
                </div>
            </div>
            </div> <br> <br>

            <button type="button" class="btn btn-primary">Añadir Tipo</button> <br> <br>
            <button type="button" class="btn btn-primary">Añadir Categoria</button> <br> <br>
    -->

</body>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready( function () {
            $('#myTable').DataTable();
        } );
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
</html>
   