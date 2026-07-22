<?php
require_once '../config/main.php'; // Include the main configuration file for database connection
$pdo = connect(); // Establish connection to the database
$pets = $pdo->query("
    SELECT animal.nombre, cliente.nombre AS dueno, animal.tamaño, animal.raza, animal.comentarios
    FROM animal
    JOIN cliente ON animal.id_cliente = cliente.idcliente
")->fetchAll(PDO::FETCH_ASSOC); // Fetch all pets with their owner, size, and breed
?>

    <div class="container">
        <h2 class="h2-secondary">Mascotas</h2>
        <p>Gestión de las mascotas de los clientes.</p>
        <table>
            <tr>
                <th class="th-secondary">Nombre</th>
                <th class="th-secondary">Propietario</th>
                <th class="th-secondary">Tamaño</th>
                <th class="th-secondary">Raza</th>
                <th class="th-secondary">Comentarios</th>
            </tr>
            <?php foreach ($pets as $pet): ?> <!-- Iterate through each pet -->
            <tr>
                <td><?= htmlspecialchars($pet['nombre']) ?></td> <!-- Display pet name -->
                <td><?= htmlspecialchars($pet['dueno']) ?></td> <!-- Display owner name -->
                <td><?= htmlspecialchars($pet['tamaño']) ?></td> <!-- Display size of pet -->
                <td><?= htmlspecialchars($pet['raza']) ?></td> <!-- Display pet breed -->
                <td><?= htmlspecialchars($pet['comentarios']) ?></td> <!-- Display pet comments -->
            </tr>
            <?php endforeach; ?>
        </table>
    </div>