<?php
require_once '../config/main.php'; // Include the main configuration file for database connection
$pdo = connect(); // Establish connection to the database

// Save changes if POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $clave => $valor) { // Iterate through each posted config
        $stmt = $pdo->prepare("UPDATE config SET valor = :valor WHERE clave = :clave"); // Prepare update for each config key
        $stmt->execute(['valor' => $valor, 'clave' => $clave]); // Execute update
    }
    header("Location: admin_settings.php?ok=1"); // Redirect with success flag
    exit;
}

// Read configurations
$configs = $pdo->query("SELECT clave, valor FROM config ORDER BY clave")->fetchAll(PDO::FETCH_ASSOC); // Fetch all configuration key-value pairs
?>

    <div class="container">
        <h2 class="h2-secondary">Configuración del Sitio</h2>
        <?php if (isset($_GET['ok'])): ?>
            <div class="ok">¡Configuración guardada!</div> <!-- Show message on save -->
        <?php endif; ?>
        <form method="POST">
            <?php foreach ($configs as $conf): ?> <!-- Iterate through each config -->
                <label for="<?= htmlspecialchars($conf['clave']) ?>">
                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $conf['clave']))) ?> <!-- Show config label -->
                </label>
                <input
                    type="<?= (strpos($conf['clave'], 'email') !== false) ? 'email' : 'text' ?>" <!-- Use type email if key includes 'email' -->
                    id="<?= htmlspecialchars($conf['clave']) ?>"
                    name="<?= htmlspecialchars($conf['clave']) ?>"
                    value="<?= htmlspecialchars($conf['valor']) ?>"
                >
            <?php endforeach; ?>
            <button type="submit">Guardar cambios</button> <!-- Save changes button -->
        </form>
    </div>