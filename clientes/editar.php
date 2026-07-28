<?php
$archivo = "clientes.txt";
$cliente = null;
$mensaje = "";

// Buscar cliente
if (isset($_POST["buscar"])) {

    $documento = trim($_POST["documento"]);

    if (file_exists($archivo)) {

        $lineas = file($archivo, FILE_IGNORE_NEW_LINES);

        foreach ($lineas as $linea) {

            $datos = explode(";", $linea);

            if ($datos[2] == $documento) {
                $cliente = $datos;
                break;
            }
        }
    }

    if ($cliente == null) {
        $mensaje = "Cliente no encontrado.";
    }
}

// Guardar cambios
if (isset($_POST["actualizar"])) {

    $documento = $_POST["documento"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];

    $lineas = file($archivo, FILE_IGNORE_NEW_LINES);
    $nuevoContenido = "";

    foreach ($lineas as $linea) {

        $datos = explode(";", $linea);

        if ($datos[2] == $documento) {

            $nuevoContenido .=
                $nombre . ";" .
                $apellido . ";" .
                $documento . ";" .
                $telefono . ";" .
                $direccion . PHP_EOL;

        } else {

            $nuevoContenido .= $linea . PHP_EOL;

        }
    }

    file_put_contents($archivo, $nuevoContenido);

    $mensaje = "Cliente actualizado correctamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Editar Cliente</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.contenedor{

    width:500px;
    margin:auto;
    background:white;
    padding:20px;
    margin-top:40px;
    border-radius:10px;

}

input{

    width:100%;
    padding:10px;
    margin-bottom:15px;

}

button{

    background:#28a745;
    color:white;
    border:none;
    padding:10px;
    cursor:pointer;

}

</style>

</head>

<body>

<div class="contenedor">

<h2>Editar Cliente</h2>

<p><?php echo $mensaje; ?></p>

<form method="POST">

<input
type="text"
name="documento"
placeholder="Documento"
required>

<button type="submit" name="buscar">

Buscar Cliente

</button>

</form>

<?php if($cliente!=null){ ?>

<hr>

<form method="POST">

<input
type="hidden"
name="documento"
value="<?php echo $cliente[2]; ?>">

<label>Nombre</label>

<input
type="text"
name="nombre"
value="<?php echo $cliente[0]; ?>"
required>

<label>Apellido</label>

<input
type="text"
name="apellido"
value="<?php echo $cliente[1]; ?>"
required>

<label>Teléfono</label>

<input
type="text"
name="telefono"
value="<?php echo $cliente[3]; ?>"
required>

<label>Dirección</label>

<input
type="text"
name="direccion"
value="<?php echo $cliente[4]; ?>"
required>

<button
type="submit"
name="actualizar">

Actualizar Cliente

</button>

</form>

<?php } ?>

<br>

<a href="listar.php">Volver al listado</a>

</div>

</body>
</html>