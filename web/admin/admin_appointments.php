<?php
require_once '../config/main.php'; // Include the main configuration file to access the database connection
$pdo = connect(); // Establish a connection to the database

// Query all appointments with relevant details, joining pets, clients, and services tables
$appointments = $pdo->query("
    SELECT 
        c.idcita,
        c.dia, 
        c.hora, 
        c.estado,
        a.nombre AS pet, 
        cl.nombre AS owner
    FROM cita c
    JOIN animal a ON c.id_animal = a.idanimal
    JOIN cliente cl ON a.id_cliente = cl.idcliente
    ORDER BY c.dia DESC, c.hora DESC
")->fetchAll(PDO::FETCH_ASSOC); // Fetch all results as an associative array
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Citas | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to the admin panel CSS styles -->
</head>
<body>
    <div class="container">
        <h2>Citas</h2>
        <p>Revisión y gestión de las citas agendadas en la tienda.</p>
        <table>
            <tr>
                <th>Fecha</th> <!-- Appointment date -->
                <th>Hora</th> <!-- Appointment time -->
                <th>Mascota</th> <!-- Pet's name -->
                <th>Propietario</th> <!-- Owner's name -->
                <th>Estado</th> <!-- Appointment status -->
            </tr>
            <?php foreach ($appointments as $appt): ?> <!-- Loop through all appointments -->
            <tr>
                <td><?= htmlspecialchars($appt['dia']) ?></td> <!-- Format and display date -->
                <td><?= htmlspecialchars($appt['hora']) ?></td> <!-- Format and display time -->
                <td><?= htmlspecialchars($appt['pet']) ?></td> <!-- Display pet name -->
                <td><?= htmlspecialchars($appt['owner']) ?></td> <!-- Display owner name -->
                <td><?= htmlspecialchars($appt['estado']) ?></td> <!-- Display status -->
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>