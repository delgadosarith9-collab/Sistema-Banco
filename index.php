<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Bancario</title>
    <!-- Aquí se vincula la hoja de estilos -->
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏦 Sistema de Gestión Bancaria</h1>
            <p>Panel principal de administración de clientes y cuentas</p>
        </header>

        <main class="grid-modules">
            <!-- Módulo de Clientes -->
            <div class="card">
                <h2>👥 Gestión de Clientes</h2>
                <ul>
                    <li><a href="clientes/registrar.php" class="btn">Registrar Cliente</a></li>
                    <li><a href="clientes/listar.php" class="btn">Listar Clientes</a></li>
                    <li><a href="clientes/buscar.php" class="btn">Buscar Cliente</a></li>
                </ul>
            </div>

            <!-- Módulo de Cuentas y Transacciones -->
            <div class="card">
                <h2>💳 Cuentas y Transacciones</h2>
                <ul>
                    <li><a href="cuentas/crear.php" class="btn">Crear Cuenta</a></li>
                    <li><a href="cuentas/consignar.php" class="btn">Consignar Dinero</a></li>
                    <li><a href="cuentas/retirar.php" class="btn">Retirar Dinero</a></li>
                    <li><a href="cuentas/transferir.php" class="btn">Transferir Dinero</a></li>
                    <li><a href="cuentas/consultar.php" class="btn">Consultar Saldo</a></li>
                    <li><a href="cuentas/historial.php" class="btn">Historial de Transacciones</a></li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
