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
                $nuevoSaldo = floatval($datos[2]) + $monto;
                $nuevasLineas[] = $datos[0] . "|" . $datos[1] . "|" . $nuevoSaldo . "\n";
                $encontrado = true;
            } else {
                $nuevasLineas[] = $linea;
            }
        }

        if ($encontrado) {
            // Reescribir el archivo con el nuevo saldo
            file_put_contents("cuentas.txt", implode("", $nuevasLineas));

            // Guardar en historial
            $fecha = date("Y-m-d H:i:s");
            $archivoTrans = fopen("transacciones.txt", "a");
            fwrite($archivoTrans, $numeroBuscar . "|" . $fecha . "|Consignacion|" . $monto . "\n");
            fclose($archivoTrans);

            $mensaje = "Consignación realizada exitosamente.";
        } else {
            $mensaje = "La cuenta no fue encontrada.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consignar</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Consignar Dinero</h2>

    <?php if ($mensaje != "") { echo "<p><b>$mensaje</b></p>"; } ?>

    <form method="POST" action="consignar.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numero" required><br><br>

        <label>Monto a Consignar:</label><br>
        <input type="number" step="0.01" name="monto" required><br><br>

        <button type="submit">Consignar</button>
    </form>
</body>
</html>
