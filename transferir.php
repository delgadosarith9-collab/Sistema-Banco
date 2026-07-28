<?php
require_once 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $origen = $_POST['origen'];
    $destino = $_POST['destino'];
    $monto = floatval($_POST['monto']);

    if (file_exists("cuentas.txt") && $monto > 0) {
        $lineas = file("cuentas.txt");
        $posOrigen = -1;
        $posDestino = -1;
        $saldoOrigen = 0;

        // Buscar ambas cuentas
        foreach ($lineas as $i => $linea) {
            $datos = explode("|", trim($linea));
            if ($datos[0] == $origen) {
                $posOrigen = $i;
                $saldoOrigen = floatval($datos[2]);
            }
            if ($datos[0] == $destino) {
                $posDestino = $i;
            }
        }

        if ($posOrigen != -1 && $posDestino != -1) {
            if ($saldoOrigen >= $monto) {
                // Modificar origen
                $datosOrigen = explode("|", trim($lineas[$posOrigen]));
                $lineas[$posOrigen] = $datosOrigen[0] . "|" . $datosOrigen[1] . "|" . ($saldoOrigen - $monto) . "\n";

                // Modificar destino
                $datosDestino = explode("|", trim($lineas[$posDestino]));
                $saldoDestino = floatval($datosDestino[2]);
                $lineas[$posDestino] = $datosDestino[0] . "|" . $datosDestino[1] . "|" . ($saldoDestino + $monto) . "\n";

                // Guardar cambios
                file_put_contents("cuentas.txt", implode("", $lineas));

                // Registrar transacciones
                $fecha = date("Y-m-d H:i:s");
                $archivoTrans = fopen("transacciones.txt", "a");
                fwrite($archivoTrans, $origen . "|" . $fecha . "|Transferencia enviada a $destino|" . $monto . "\n");
                fwrite($archivoTrans, $destino . "|" . $fecha . "|Transferencia recibida de $origen|" . $monto . "\n");
                fclose($archivoTrans);

                $mensaje = "Transferencia realizada exitosamente.";
            } else {
                $mensaje = "Saldo insuficiente en la cuenta de origen.";
            }
        } else {
            $mensaje = "Una o ambas cuentas no existen.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transferir</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Transferir Dinero</h2>

    <?php if ($mensaje != "") { echo "<p><b>$mensaje</b></p>"; } ?>

    <form method="POST" action="transferir.php">
        <label>Cuenta Origen:</label><br>
        <input type="text" name="origen" required><br><br>

        <label>Cuenta Destino:</label><br>
        <input type="text" name="destino" required><br><br>

        <label>Monto a Transferir:</label><br>
        <input type="number" step="0.01" name="monto" required><br><br>

        <button type="submit">Transferir</button>
    </form>
</body>
</html>
