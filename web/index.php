<?php
// Start the session to manage user login state
session_start();
// Include the main configuration and database connection functions
require __DIR__ . '/config/main.php';

// --- MODO PRUEBA: Descomenta la siguiente línea para IR DIRECTO al dashboard ---
header('Location: owner/dashboard.php');
exit;
// --------------------------------------------------------------------------------


$role = 'admin'; // Default role for testing purposes

function redirectToDashboard($role) {
    if ($role === 'admin' || $role === 'empleado') {
        header('Location: admin/dashboard.php');
        exit;
    } elseif ($role === 'owner') {
        header('Location: owner/dashboard.php');
        exit;
    } elseif ($role === 'client') {
        header('Location: client/dashboard.php');
        exit;
    }
}

// If user already logged in, send them to their dashboard immediately (prevents showing login page again)
if (isset($_SESSION['user_id'])) {
    // The role should be already in session (set at login)
    redirectToDashboard($_SESSION['role']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main site and form styling for consistent look -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form-box.css">
</head>
<body>
    <div class="container">
        <!-- Logo and brand/welcome text -->
        <img class="paw" src="img/logo.png"/>
        <div class="welcome-title">Bienvenido a Huellas Peluquería Canina</div>
        <div class="subtitle">
            Mima a tus mascotas con amor y atención.<br>
            ¡Entra para gestionar tus citas!
        </div>
        <!-- Login form for existing users -->
        <form method="POST" action="">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required autofocus>
            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>
            <!-- Error display: shows any login errors, such as invalid credentials -->
            <?php if ($loginError): ?>
                <div class="error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>
            <button type="submit">Login</button>
        </form>
        <!-- Call-to-action for new users to register as clients -->
        <a class="register-link" href="register.php">¿Nuevo aquí? Registrate como cliente</a>
    </div>
</body>
</html>