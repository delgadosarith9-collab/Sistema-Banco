<?php
require_once 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numeroBuscar = $_POST['numero'];
    $monto = floatval($_POST['monto']);
    $encontrado = false;

    if (file_exists("cuentas.txt") && $monto > 0) {
        $lineas = file("cuentas.txt");
        $nuevasLineas = array();

        foreach ($lineas as $linea) {
            $datos = explode("|", trim($linea));
            if ($datos[0] == $numeroBuscar) {
                $saldoActual = floatval($datos[2]);
                if ($saldoActual >= $monto) {
                    $nuevoSaldo = $saldoActual - $monto;
                    $nuevasLineas[] = $datos[0] . "|" . $datos[1] . "|" . $nuevoSaldo . "\n";
                    $encontrado = true;
                } else {
                    $mensaje = "Saldo insuficiente para realizar el retiro.";
                    break;
                }
            } else {
                $nuevasLineas[] = $linea;
            }
        }

        if ($encontrado) {
            file_put_contents("cuentas.txt", implode("", $nuevasLineas));

            // Guardar en historial
            $fecha = date("Y-m-d H:i:s");
            $archivoTrans = fopen("transacciones.txt", "a");
            fwrite($archivoTrans, $numeroBuscar . "|" . $fecha . "|Retiro|" . $monto . "\n");
            fclose($archivoTrans);

            $mensaje = "Retiro realizado exitosamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Retirar</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Retirar Dinero</h2>

    <?php if ($mensaje != "") { echo "<p><b>$mensaje</b></p>"; } ?>

    <form method="POST" action="retirar.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numero" required><br><br>

        <label>Monto a Retirar:</label><br>
        <input type="number" step="0.01" name="monto" required><br><br>

        <button type="submit">Retirar</button>
    </form>
</body>
</html>
