<?php
$archivo = "clientes.txt";
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $documento = trim($_POST["documento"]);
    $telefono = trim($_POST["telefono"]);
    $direccion = trim($_POST["direccion"]);

    if (
        !empty($nombre) &&
        !empty($apellido) &&
        !empty($documento) &&
        !empty($telefono) &&
        !empty($direccion)
    ) {

        // Verificar si el documento ya existe
        $existe = false;

        if (file_exists($archivo)) {
            $lineas = file($archivo, FILE_IGNORE_NEW_LINES);

            foreach ($lineas as $linea) {

                $datos = explode(";", $linea);

                if ($datos[2] == $documento) {
                    $existe = true;
                    break;
                }
            }
        }

        if ($existe) {

            $mensaje = "El documento ya está registrado.";

        } else {

            $registro = $nombre . ";" .
                        $apellido . ";" .
                        $documento . ";" .
                        $telefono . ";" .
                        $direccion . PHP_EOL;

            file_put_contents($archivo, $registro, FILE_APPEND);

            $mensaje = "Cliente registrado correctamente.";

        }

    } else {

        $mensaje = "Debe completar todos los campos.";

    }

}
?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Registrar Cliente</title>

<style>

body{

font-family:Arial;
background:#f2f2f2;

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
margin-top:8px;
margin-bottom:15px;

}

button{

padding:10px 20px;
background:green;
color:white;
border:none;
cursor:pointer;

}

button:hover{

background:#0a7a0a;

}

h2{

text-align:center;

}

p{

color:blue;
text-align:center;

}

</style>

</head>

<body>

<div class="contenedor">

<h2>Registrar Cliente</h2>

<p><?php echo $mensaje; ?></p>

<form method="POST">

<label>Nombre</label>

<input
type="text"
name="nombre"
required>

<label>Apellido</label>

<input
type="text"
name="apellido"
required>

<label>Documento</label>

<input
type="text"
name="documento"
required>

<label>Teléfono</label>

<input
type="text"
name="telefono"
required>

<label>Dirección</label>

<input
type="text"
name="direccion"
required>

<button type="submit">

Guardar Cliente

</button>

</form>

<br>

<a href="listar.php">

Ver clientes

</a>

</div>

</body>

</html>