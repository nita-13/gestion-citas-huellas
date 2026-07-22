<?php
// Include main configuration and connect to the database
require_once __DIR__ . '/../config/main.php';
$pdo = connect();

// Get owner filter from GET request if set
$selected_owner = isset($_GET['owner']) ? $_GET['owner'] : '';

// Fetch all clients for the owner filter dropdown
$stmtOwners = $pdo->query("SELECT idcliente, nombre FROM cliente ORDER BY nombre");
$owners = $stmtOwners->fetchAll(PDO::FETCH_ASSOC);

// Build the SQL query to fetch pets and their owners
$sql = "SELECT pets.nombre, cliente.nombre AS owner, pets.tamaño, pets.raza, pets.comentarios
        FROM animal AS pets
        INNER JOIN cliente ON pets.id_cliente = cliente.idcliente";
$params = [];
if ($selected_owner !== '') {
    $sql .= " WHERE cliente.idcliente = :owner_id";
    $params[':owner_id'] = $selected_owner;
}
$sql .= " ORDER BY pets.nombre";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <style>
        .filter-form { margin-bottom: 1.5em; display: flex; align-items: center; gap: 0.5em; }
        .filter-form select, .filter-form button {
            padding: 0.4em 1em;
            font-size: 1em;
        }
        .filter-form .reset-btn {
            background: #f44336;
            color: #fff;
            border: none;
            padding: 0.4em 1em;
            font-size: 1em;
            border-radius: 3px;
            cursor: pointer;
        }
        .filter-form .reset-btn:hover {
            background: #d32f2f;
        }
    </style>
    <div class="container">
        <h2>Gestionar Mascotas</h2>
        <!-- Filter pets by owner/client -->
        <form class="filter-form" method="get" action="dashboard.php">
            <input type="hidden" name="view" value="pets">
            <label for="owner">Filtrar por propietario:</label>
            <select name="owner" id="owner">
                <option value="">-- Todos --</option>
                <?php foreach ($owners as $owner): ?>
                    <option value="<?= htmlspecialchars($owner['idcliente']) ?>" <?= $selected_owner == $owner['idcliente'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($owner['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filtrar</button>
            <?php if ($selected_owner !== ''): ?>
                <button type="submit" name="owner" value="" class="reset-btn">Quitar filtro</button>
            <?php endif; ?>
        </form>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Propietario</th>
                <th>Tamaño</th>
                <th>Raza</th>
                <th>Comentarios</th>
            </tr>
            <!-- Loop through pets and display each row -->
            <?php foreach ($pets as $pet): ?>
            <tr>
                <td><?= htmlspecialchars($pet['nombre']) ?></td>
                <td><?= htmlspecialchars($pet['owner']) ?></td>
                <td><?= htmlspecialchars($pet['tamaño']) ?></td>
                <td><?= htmlspecialchars($pet['raza']) ?></td>
                <td>
                    <?php if (!empty($pet['comentarios'])): ?>
                        <?= htmlspecialchars($pet['comentarios']) ?>
                    <?php else: ?>
                        <em>Sin comentarios</em>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="back">
            <a href="dashboard.php?view=welcome">← Volver al panel</a>
        </div>
    </div>