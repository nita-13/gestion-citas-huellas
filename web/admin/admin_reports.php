<?php
require_once '../config/main.php'; // Include the main configuration file for database connection
$pdo = connect(); // Establish connection to the database
// KPIs example, adjust according to your needs and real tables
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuario")->fetchColumn(); // Total number of users
$totalClientes = $pdo->query("SELECT COUNT(*) FROM cliente")->fetchColumn(); // Total number of clients
$totalCitasMes = $pdo->query("SELECT COUNT(*) FROM cita WHERE MONTH(dia) = MONTH(CURRENT_DATE()) AND YEAR(dia) = YEAR(CURRENT_DATE())")->fetchColumn(); // Total appointments this month
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to admin panel CSS -->
</head>
<body>
    <div class="container">
        <h2 class="h2-secondary">Reportes</h2>
        <p>Resumen general de la actividad en la plataforma:</p>
        <table>
            <tr>
                <th class="th-secondary">Dato</th>
                <th class="th-secondary">Valor</th>
            </tr>
            <tr>
                <td>Total de usuarios</td>
                <td><?= htmlspecialchars($totalUsuarios) ?></td> <!-- Total users -->
            </tr>
            <tr>
                <td>Total de clientes</td>
                <td><?= htmlspecialchars($totalClientes) ?></td> <!-- Total clients -->
            </tr>
            <tr>
                <td>Total de citas este mes</td>
                <td><?= htmlspecialchars($totalCitasMes) ?></td> <!-- Total appointments this month -->
            </tr>
        </table>
    </div>
</body>
</html>