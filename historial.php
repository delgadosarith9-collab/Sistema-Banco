<?php
require_once 'conexion.php';

$movimientos = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numeroBuscar = $_POST['numero'];

    if (file_exists("transacciones.txt")) {
        $lineas = file("transacciones.txt");
        foreach ($lineas as $linea) {
            $datos = explode("|", trim($linea));
            if ($datos[0] == $numeroBuscar) {
                $movimientos[] = $datos;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Historial</title>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h2>Historial de Transacciones</h2>

    <form method="POST" action="historial.php">
        <label>Número de Cuenta:</label><br>
        <input type="text" name="numero" required><br><br>
        <button type="submit">Ver Historial</button>
    </form>

    <?php if (!empty($movimientos)): ?>
        <h3>Movimientos Encontrados:</h3>
        <table border="1">
            <tr>
                <th>Fecha</th>
                <th>Tipo de Movimiento</th>
                <th>Monto</th>
            </tr>
            <?php foreach ($movimientos as $mov): ?>
                <tr>
                    <td><?php echo $mov[1]; ?></td>
                    <td><?php echo $mov[2]; ?></td>
                    <td>$<?php echo $mov[3]; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
