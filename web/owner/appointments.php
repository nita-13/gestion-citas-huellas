<?php
// Import main configuration and database connection
require_once __DIR__ . '/../config/main.php';
$pdo = connect();

// Get current user ID from session (if set)
$currentUserId = $_SESSION['user_id'] ?? null;

// Variable to hold the appointment being edited (if any)
$edit_id = null;

// Handle POST actions for appointments (accept, discard, show edit, save edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['appointment_id'])) {
    $id = (int)$_POST['appointment_id'];
    // Accept appointment: assign user and mark as completed
    if ($_POST['action'] === 'aceptar') {
        $update = $pdo->prepare("UPDATE cita SET estado = 'confirmada' WHERE idcita = :id");
        $update->execute([':id' => $id]);
        header("Location: dashboard.php?view=appointments");
        exit;
    }
    // Discard appointment: mark as cancelled
    elseif ($_POST['action'] === 'descartar') {
        $update = $pdo->prepare("UPDATE cita SET estado = 'cancelada' WHERE idcita = :id");
        $update->execute([':id' => $id]);
        header("Location: dashboard.php?view=appointments");
        exit;
    }
    // Show form to modify appointment date/time
    elseif ($_POST['action'] === 'mostrar_modificar') {
        $edit_id = $id;
    }
    // Save new date/time for appointment
    elseif ($_POST['action'] === 'guardar_modificar' && !empty($_POST['nueva_fecha'])) {
        $nueva_fecha = $_POST['nueva_fecha'];
        $dia = date('Y-m-d', strtotime($nueva_fecha));
        $hora = date('H:i:s', strtotime($nueva_fecha));
        $update = $pdo->prepare("UPDATE cita SET dia=:dia, hora=:hora WHERE idcita = :id");
        $update->execute([':dia' => $dia, ':hora' => $hora, ':id' => $id]);
        header("Location: dashboard.php?view=appointments");
        exit;
    }
}

// Get owner filter from GET param (if any)
$selected_owner = isset($_GET['owner']) ? $_GET['owner'] : '';

// Get list of clients for the filter dropdown
$stmtOwners = $pdo->query("SELECT idcliente, nombre FROM cliente ORDER BY nombre");
$owners = $stmtOwners->fetchAll(PDO::FETCH_ASSOC);

// Build SQL query for appointments, joining clients and pets
$sql = "SELECT 
            c.idcita,
            c.dia,
            c.hora,
            c.estado,
            c.comentarios,
            cl.nombre AS owner,
            a.nombre AS pet
        FROM cita AS c
        LEFT JOIN animal AS a ON c.id_animal = a.idanimal
        INNER JOIN cliente AS cl ON a.id_cliente = cl.idcliente";

// Prepare query params for filtering by owner if necessary
$params = [];
if ($selected_owner !== '') {
    $sql .= " WHERE cl.idcliente = :owner_id";
    $params[':owner_id'] = $selected_owner;
}
$sql .= " ORDER BY c.dia DESC, c.hora DESC";

// Execute query to get all matching appointments
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <style>
        /* Styles for responsive filter and table */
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
        .actions-form, .edit-date-form {
            display: inline;
        }
        .actions-form button, .edit-date-form button {
            margin: 0 0.2em;
            padding: 0.3em 0.7em;
            border-radius: 2px;
            font-size: 0.95em;
        }
        .accept-btn { background: #4caf50; color: #fff; border: none; }
        .discard-btn { background: #f44336; color: #fff; border: none; }
        .accept-btn:hover { background: #357a38; }
        .discard-btn:hover { background: #b71c1c; }
        .edit-btn {
            background: #2196f3;
            color: #fff;
            border: none;
        }
        .edit-btn:hover {
            background: #1565c0;
        }
        .edit-date-form input[type="datetime-local"] {
            font-size: 0.95em;
            padding: 0.2em 0.5em;
            margin-right: 0.2em;
        }
        .save-btn {
            background: #43a047;
            color: #fff;
            border: none;
        }
        .save-btn:hover {
            background: #1b5e20;
        }
        .cancel-btn {
            background: #757575;
            color: #fff;
            border: none;
        }
        .cancel-btn:hover {
            background: #424242;
        }
        .container {
            overflow-x: auto; /* For horizontal scroll on small screens */
        }^
        table th, table td {
            white-space: normal;
            word-wrap: break-word;
            min-width: 80px;
        }
        th, td {
            white-space: nowrap;
            word-break: normal;
            max-width: none;
            text-align: left;
            vertical-align: middle;
            padding: 0.5em 0.7em;
        }
        .actions-form button,
        .edit-btn, .save-btn, .cancel-btn {
            min-width: 80px;
            padding: 0.3em 0.7em;
            font-size: 0.95em;
            white-space: nowrap;
            box-sizing: border-box;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        th, td {
            word-break: break-word;
            white-space: normal;
            max-width: 140px;
            text-align: left;
            vertical-align: middle;
        }
        /* For screens smaller than 900px */
        @media (max-width: 900px) {
            th, td {
                font-size: 0.95em;
                max-width: 80px;
                padding: 0.4em 0.3em;
            }
            .actions-form button,
            .edit-btn, .save-btn, .cancel-btn {
                font-size: 0.85em;
                min-width: 60px;
                padding: 0.2em 0.4em;
            }
            .filter-form {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.3em;
            }
        }
    </style>
    <div class="container">
        <h2 class="h2-secondary">Gestionar Citas</h2>
        <!-- Filter form for appointments by owner/client -->
        <form class="filter-form" method="get" action="dashboard.php">
            <input type="hidden" name="view" value="appointments">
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
                <th class="th-secondary">Fecha y hora</th>
                <th class="th-secondary">Propietario</th>
                <th class="th-secondary">Mascota</th>
                <th class="th-secondary">Estado</th>
                <th class="th-secondary">Comentarios</th>
                <th class="th-secondary">Acciones</th>
                <th class="th-secondary">Modificar fecha/hora</th>
            </tr>
            <!-- Loop over all appointments and display each row -->
            <?php foreach ($appointments as $appt): ?>
            <tr>
                <!-- Show edit form for date/time if editing this appointment -->
                <td>
                    <?php if ($edit_id === (int)$appt['idcita']): ?>
                        <form class="edit-date-form" method="post" action="">
                            <input type="hidden" name="appointment_id" value="<?= $appt['idcita'] ?>">
                            <input type="hidden" name="action" value="guardar_modificar">
                            <input type="datetime-local" name="nueva_fecha" value="<?= date('Y-m-d\TH:i', strtotime($appt['dia'].' '. $appt['hora'])) ?>" required>
                            <button type="submit" class="save-btn" title="Guardar">Guardar</button>
                            <button type="submit" name="action" value="cancelar_modificar" class="cancel-btn">Cancelar</button>
                        </form>
                    <?php else: ?>
                        <?= htmlspecialchars($appt['dia']) ?>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($appt['owner']) ?></td>
                <td><?= htmlspecialchars($appt['pet']) ?></td>
                <td><?= htmlspecialchars($appt['estado']) ?></td>
                <td><?= htmlspecialchars($appt['comentarios']) ?></td>
                <td>
                    <?php if ($appt['estado'] === 'pendiente'): ?>
                        <!-- Show accept/discard buttons only if appointment not yet assigned -->
                        <form class="actions-form" method="post" action="" style="display:inline;">
                            <input type="hidden" name="appointment_id" value="<?= $appt['idcita'] ?>">
                            <button type="submit" name="action" value="aceptar" class="accept-btn" onclick="return confirm('¿Aceptar esta cita?')">Aceptar</button>
                            <button type="submit" name="action" value="descartar" class="discard-btn" onclick="return confirm('¿Descartar esta cita?')">Descartar</button>
                        </form>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($edit_id === (int)$appt['idcita']): ?>
                        <!-- Already in edit mode, do not show modify button -->
                    <?php else: ?>
                        <!-- Button to show edit form for appointment date/time -->
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="appointment_id" value="<?= $appt['idcita'] ?>">
                            <button type="submit" name="action" value="mostrar_modificar" class="edit-btn" title="Modificar fecha y hora">Modificar</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <div class="back">
            <!-- Back link to dashboard welcome -->
            <a href="dashboard.php?view=welcome">← Volver al panel</a>
        </div>
    </div>