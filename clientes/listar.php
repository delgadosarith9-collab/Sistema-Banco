<?php
$archivo = "clientes.txt";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:40px;
        }

        h2{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#007BFF;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            text-align:center;
            border:1px solid #ccc;
        }

        a{
            text-decoration:none;
            padding:6px 10px;
            border-radius:5px;
            color:white;
        }

        .editar{
            background:green;
        }

        .eliminar{
            background:red;
        }

        .nuevo{
            display:inline-block;
            margin-bottom:20px;
            background:#007BFF;
            color:white;
            padding:10px;
            border-radius:5px;
        }

    </style>

</head>

<body>

<h2>Clientes Registrados</h2>

<a class="nuevo" href="registrar.php">Registrar Cliente</a>

<table>

<tr>

<th>Nombre</th>
<th>Apellido</th>
<th>Documento</th>
<th>Teléfono</th>
<th>Dirección</th>
<th>Acciones</th>

</tr>

<?php

if(file_exists($archivo)){

    $lineas = file($archivo, FILE_IGNORE_NEW_LINES);

    foreach($lineas as $linea){

        if(trim($linea)==""){
            continue;
        }

        $datos = explode(";",$linea);

        echo "<tr>";

        echo "<td>".$datos[0]."</td>";
        echo "<td>".$datos[1]."</td>";
        echo "<td>".$datos[2]."</td>";
        echo "<td>".$datos[3]."</td>";
        echo "<td>".$datos[4]."</td>";

        echo "<td>

        <a class='editar' href='editar.php?documento=".$datos[2]."'>Editar</a>

        <a class='eliminar' href='eliminar.php?documento=".$datos[2]."'>Eliminar</a>

        </td>";

        echo "</tr>";

    }

}

?>

</table>

</body>

</html>