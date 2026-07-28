<?php
require_once 'conexion.php';

$titular = "";
$saldo = "";
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numeroBuscar = $_POST['numero'];
    $encontrado = false;

    if (file_exists("cuentas.txt")) {
        $lineas = file("cuentas.txt");
        foreach ($lineas as $linea) {
            $datos = explode("|", trim($linea));
            if ($datos[0] == $numeroBuscar) {
                $titular = $datos[1];
                $saldo = $datos[2];
                $encontrado = true;
                break;
            }
        }
    }

    if (!$encontrado) {
        $mensaje = "La cuenta no existe.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consultar Saldo</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Consultar Saldo</h2>

    <form method="POST" action="consultar.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numero" required><br><br>
        <button type="submit">Consultar</button>
    </form>

    <?php if ($mensaje != "") { echo "<p><b>$mensaje</b></p>"; } ?>

    <?php if ($titular != ""): ?>
        <h3>Información de la Cuenta:</h3>
        <p><b>Titular:</b> <?php echo $titular; ?></p>
        <p><b>Saldo Actual:</b> $<?php echo $saldo; ?></p>
    <?php endif; ?>
</body>
</html>
