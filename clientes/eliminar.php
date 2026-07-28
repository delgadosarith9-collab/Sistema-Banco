<?php
$archivo = "clientes.txt";
$mensaje = "";

if (isset($_POST["eliminar"])) {

    $documento = trim($_POST["documento"]);

    if (file_exists($archivo)) {

        $lineas = file($archivo, FILE_IGNORE_NEW_LINES);
        $nuevoContenido = "";
        $encontrado = false;

        foreach ($lineas as $linea) {

            $datos = explode(";", $linea);

            if ($datos[2] == $documento) {
                $encontrado = true;
                continue; // No se escribe esta línea (se elimina)
            }

            $nuevoContenido .= $linea . PHP_EOL;
        }

        file_put_contents($archivo, $nuevoContenido);

        if ($encontrado) {
            $mensaje = "Cliente eliminado correctamente.";
        } else {
            $mensaje = "Cliente no encontrado.";
        }

    } else {

        $mensaje = "El archivo de clientes no existe.";

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Eliminar Cliente</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.contenedor{

    width:450px;
    margin:auto;
    margin-top:40px;
    background:white;
    padding:20px;
    border-radius:10px;

}

input{

    width:100%;
    padding:10px;
    margin-bottom:15px;

}

button{

    background:red;
    color:white;
    border:none;
    padding:10px;
    cursor:pointer;

}

button:hover{

    background:#b30000;

}

p{

    text-align:center;

}

</style>

</head>

<body>

<div class="contenedor">

<h2>Eliminar Cliente</h2>

<p><?php echo $mensaje; ?></p>

<form method="POST">

<label>Documento del Cliente</label>

<input
type="text"
name="documento"
required>

<button
type="submit"
name="eliminar"
onclick="return confirm('¿Está seguro de eliminar este cliente?');">

Eliminar Cliente

</button>

</form>

<br>

<a href="listar.php">

Volver al listado

</a>

</div>

</body>

</html>