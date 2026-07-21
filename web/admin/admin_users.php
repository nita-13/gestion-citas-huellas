<?php
require_once '../config/main.php'; // Include the main configuration file for database connection
$pdo = connect(); // Establish connection to the database

// Get users
$users = $pdo->query("SELECT * FROM cliente ORDER BY idcliente")->fetchAll(PDO::FETCH_ASSOC); // Fetch all users sorted by ID

// For editing: load user
$editUser = null;
if (isset($_GET['edit'])) { // If editing is requested (edit parameter in the URL)
    $id = intval($_GET['edit']); // Get the user ID to edit
    $stmt = $pdo->prepare("SELECT * FROM cliente WHERE idcliente = ?"); // Prepare query for that user
    $stmt->execute([$id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch user info to fill the edit form
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to admin panel CSS -->
</head>
<body>
<div class="container">
    <h2>Clientes</h2>
    <?php if (isset($_GET['deleted'])): ?><div class="ok">Cliente eliminado</div><?php endif; ?> <!-- Message on delete -->
    <?php if (isset($_GET['updated'])): ?><div class="ok">Cliente actualizado</div><?php endif; ?> <!-- Message on update -->
    <?php if (isset($_GET['error']) && $_GET['error'] === 'fk'): ?>
        <div class="ok" style="background:#ffe6e6;color:#b90000;">
            No puedes borrar este cliente porque tiene citas asociadas.
        </div>
    <?php endif; ?>

    <?php if ($editUser): ?> <!-- If editing a user, show edit form -->
    <form class="form-edit" method="POST" action="dashboard.php?view=users">
        <h3>Editar cliente</h3>
        <input type="hidden" name="edit_id" value="<?= htmlspecialchars($editUser['idcliente']) ?>">
        <label>Nombre:
            <input name="name" value="<?= htmlspecialchars($editUser['nombre']) ?>">
        </label>
        <label>Teléfono:
            <input name="phone" type="phone" value="<?= htmlspecialchars($editUser['telefono']) ?>">
        </label>
        <label>Comentarios:
            <input name="comments" type="text" value="<?= htmlspecialchars($editUser['comentarios']) ?>">
        </label>
        <button type="submit" class="btn btn-save">Guardar</button>
        <button tyhref="dashboard.php?view=users" class="btn">Cancelar</button> <!-- Cancel edit button -->
    </form>
    <?php endif; ?>

    <table>
        <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Comentarios</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($users as $user): ?> <!-- List all users -->
        <tr>
            <td><?= htmlspecialchars($user['nombre']) ?></td>
            <td><?= htmlspecialchars($user['telefono']) ?></td>
            <td><?= htmlspecialchars($user['comentarios']) ?></td>
            <td>
                <div class="actions">
                    <!-- Form for editing user (sends GET with user id to edit) -->
                    <form method="get" action="dashboard.php" style="display:inline;">
                        <input type="hidden" name="view" value="users">
                        <input type="hidden" name="edit" value="<?= $user['id'] ?>">
                        <button type="submit" class="btn btn-edit">Editar</button>
                    </form>
                    <!-- Form for deleting user (sends POST with user id to delete) -->
                    <form method="post" action="dashboard.php?view=users" style="display:inline;" onsubmit="return confirm('¿Eliminar usuario?');">
                        <input type="hidden" name="delete_id" value="<?= $user['id'] ?>">
                        <button type="submit" class="btn btn-delete">Eliminar</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>