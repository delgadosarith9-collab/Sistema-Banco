<?php
$archivo = "clientes.txt";
$resultado = [];

if(isset($_POST["buscar"])){

    $documento = trim($_POST["documento"]);

    if(file_exists($archivo)){

        $lineas = file($archivo, FILE_IGNORE_NEW_LINES);

        foreach($lineas as $linea){

            $datos = explode(";", $linea);

            if($datos[2] == $documento){

                $resultado = $datos;
                break;

            }

        }

    }

}
?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Buscar Cliente</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.contenedor{

    width:500px;
    margin:auto;
    margin-top:40px;
    background:white;
    padding:20px;
    border-radius:10px;

}

input{

    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:15px;

}

button{

    padding:10px;
    background:#007BFF;
    color:white;
    border:none;
    cursor:pointer;

}

table{

    width:100%;
    margin-top:20px;
    border-collapse:collapse;

}

th,td{

    border:1px solid #ccc;
    padding:10px;
    text-align:center;

}

th{

    background:#007BFF;
    color:white;

}

</style>

</head>

<body>

<div class="contenedor">

<h2>Buscar Cliente</h2>

<form method="POST">

<input
type="text"
name="documento"
placeholder="Ingrese el documento"
required>

<button type="submit" name="buscar">

Buscar

</button>

</form>

<?php

if(!empty($resultado)){

?>

<table>

<tr>

<th>Nombre</th>
<th>Apellido</th>
<th>Documento</th>
<th>Teléfono</th>
<th>Dirección</th>

</tr>

<tr>

<td><?php echo $resultado[0]; ?></td>
<td><?php echo $resultado[1]; ?></td>
<td><?php echo $resultado[2]; ?></td>
<td><?php echo $resultado[3]; ?></td>
<td><?php echo $resultado[4]; ?></td>

</tr>

</table>

<?php

}elseif(isset($_POST["buscar"])){

echo "<p style='color:red;'>Cliente no encontrado.</p>";

}

?>

<br>

<a href="listar.php">

Volver al listado

</a>

</div>

</body>

</html>