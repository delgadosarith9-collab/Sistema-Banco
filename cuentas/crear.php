<?php
require_once 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = $_POST['numero'];
    $titular = $_POST['titular'];
    $saldo = $_POST['saldo'];

    // Guardar en cuentas.txt
    $archivoCuentas = fopen("cuentas.txt", "a");
    fwrite($archivoCuentas, $numero . "|" . $titular . "|" . $saldo . "\n");
    fclose($archivoCuentas);

    // Guardar transacción inicial en transacciones.txt
    $fecha = date("Y-m-d H:i:s");
    $archivoTrans = fopen("transacciones.txt", "a");
    fwrite($archivoTrans, $numero . "|" . $fecha . "|Apertura|" . $saldo . "\n");
    fclose($archivoTrans);

    $mensaje = "Cuenta creada exitosamente.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crear Cuenta</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Crear Cuenta</h2>
    
    <?php if ($mensaje != "") { echo "<p><b>$mensaje</b></p>"; } ?>

    <form method="POST" action="crear.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numero" required><br><br>

        <label>Nombre del Titular:</label><br>
        <input type="text" name="titular" required><br><br>

        <label>Saldo Inicial:</label><br>
        <input type="number" step="0.01" name="saldo" required><br><br>

        <button type="submit">Guardar Cuenta</button>
    </form>
</body>
</html>
