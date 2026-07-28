<?php

$archivo = "../datos/cuentas.txt";

if(isset($_POST["guardar"])){

    $numero = $_POST["numero"];
    $cliente = $_POST["cliente"];
    $saldo = $_POST["saldo"];

    $datos = $numero."|".$cliente."|".$saldo."\n";

    file_put_contents($archivo,$datos,FILE_APPEND);

    echo "<h3>Cuenta creada correctamente.</h3>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Cuenta</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<h2>Crear Cuenta Bancaria</h2>

<form method="POST">

Número Cuenta<br>
<input type="text" name="numero" required>

<br><br>

Nombre Cliente<br>
<input type="text" name="cliente" required>

<br><br>

Saldo Inicial<br>
<input type="number" name="saldo" required>

<br><br>

<input type="submit" name="guardar" value="Crear Cuenta">

</form>

<br>

<a href="../menu.php">Volver al menú</a>

</body>

</html>