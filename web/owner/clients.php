<?php
// Include main configuration and connect to the database
require_once __DIR__ . '/../config/main.php';
$pdo = connect();

// URL used to return to the client management view
$dashboardViewUrl = "dashboard.php?view=clients";

// Handle POST requests for saving or editing client notes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save notes action: update client notes in the database
    if (isset($_POST['save_notes'], $_POST['client_id'], $_POST['notes'])) {
        $client_id = intval($_POST['client_id']);
        $notes = trim($_POST['notes']);
        $stmt = $pdo->prepare("UPDATE clients SET notes = ? WHERE id = ?");
        $stmt->execute([$notes, $client_id]);
        // Redirect to avoid resubmission
        header("Location: $dashboardViewUrl&success=1");
        exit;
    }
    // Edit notes action: set $edit_id to display the edit form for the selected client
    if (isset($_POST['edit_notes'], $_POST['client_id'])) {
        $edit_id = intval($_POST['client_id']);
    }
} else {
    // If editing is requested via GET, assign $edit_id
    $edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : null;
}

// Fetch all clients and their notes from the database
$stmt = $pdo->query("SELECT * FROM cliente");
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Check if there is a success message to display
$success = !empty($_GET['success']);
?>

    <div class="container">
        <h2 class="h2-secondary">Gestionar Clientes</h2>
        <!-- Success message after saving notes -->
        <?php if ($success): ?>
            <div class="success-msg">Notas actualizadas correctamente.</div>
        <?php endif; ?>
        <table>
            <tr>
                <th class="th-secondary">Nombre</th>
                <th class="th-secondary">Teléfono</th>
                <th class="th-secondary">Comentarios</th>
                <th class="th-secondary" style="text-align:right;">Acción</th>
            </tr>
            <!-- Loop through each client to display their data -->
            <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client['nombre']) ?></td>
                <td><?= htmlspecialchars($client['telefono']) ?></td>
                <td class="notes-cell">
                    <!-- If editing this client's notes, show a form -->
                    <?php if (isset($edit_id) && $edit_id === intval($client['id'])): ?>
                        <form class="notes-form" method="post" action="<?= $dashboardViewUrl ?>">
                            <input type="hidden" name="client_id" value="<?= (int)$client['id'] ?>">
                            <textarea
                                name="notes"
                                maxlength="1000"
                                autofocus
                            ><?= htmlspecialchars($client['comentarios'] ?? '') ?></textarea>
                    <?php else: ?>
                        <!-- Otherwise, show the notes or a placeholder -->
                        <span class="notes-display">
                            <?php if (!empty($client['comentarios'])): ?>
                                <?= nl2br(htmlspecialchars($client['comentarios'])) ?>
                            <?php else: ?>
                                <em>Sin comentarios</em>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </td>
                <td class="action-cell">
                    <!-- Show save/cancel or edit button depending on state -->
                    <?php if (isset($edit_id) && $edit_id === intval($client['id'])): ?>
                            <div class="notes-actions">
                                <button class="save-btn" type="submit" name="save_notes">Guardar</button>
                                <button class="cancel-btn" type="button" onclick="window.location='<?= $dashboardViewUrl ?>'">Cancelar</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="notes-actions">
                            <form method="post" action="<?= $dashboardViewUrl ?>" style="display:inline">
                                <input type="hidden" name="client_id" value="<?= (int)$client['idcliente'] ?>">
                                <button class="edit-btn" type="submit" name="edit_notes">Editar</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="back">
            <a href="dashboard.php?view=welcome">← Volver al panel</a>
        </div>
    </div>