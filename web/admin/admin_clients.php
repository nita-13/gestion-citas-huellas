<?php
require_once '../config/main.php'; // Include the main configuration file for database connection
$pdo = connect(); // Establish a connection to the database

// Query all clients
$clients = $pdo->query("SELECT nombre, telefono, comentarios FROM cliente")->fetchAll(PDO::FETCH_ASSOC); // Fetch all clients as an associative array
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to the admin panel CSS styles -->
</head>
<body>
    <div class="container">
        <h2>Clientes</h2>
        <p>Gestión de los clientes registrados en la tienda.</p>
        <table>
            <tr>
                <th>Nombre</th> <!-- Client's name -->
                <th>Teléfono</th> <!-- Client's phone -->
                <th>Comentarios</th> <!-- Client's notes -->
            </tr>
            <?php foreach ($clients as $client): ?> <!-- Loop through all clients -->
            <tr>
                <td><?= htmlspecialchars($client['nombre']) ?></td> <!-- Display client name -->
                <td><?= htmlspecialchars($client['telefono']) ?></td> <!-- Display client phone -->
                <td><?= htmlspecialchars($client['comentarios']) ?></td> <!-- Display client comments -->
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
