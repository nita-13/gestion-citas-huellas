<?php
// Start session to check user authentication
session_start();

// // Only allow access to owner users, otherwise redirect to login
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'peluquera') {
//     header('Location: ../index.php');
//     exit;
// }
// // Get the owner's name for display
// $user_name = $_SESSION['user_name'];

$_SESSION['user_id'] = 2;
$_SESSION['role'] = 'peluquera';
$_SESSION['user_name'] = $_SESSION['user_name'] ?? 'Silvia'; 

// Determine which dashboard view to show based on the 'view' URL parameter
$view = $_GET['view'] ?? 'welcome';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/owner.css">
    <link rel="stylesheet" href="../css/panel-table.css">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar with navigation links for all owner sections -->
        <nav class="sidebar">
            <img src="../img/big_logo.png" alt="">
            <div class="nav-links">
                <a class="nav-link<?= $view=='clients'?' active':'' ?>" href="?view=clients">Gestionar Clientes</a>
                <a class="nav-link<?= $view=='pets'?' active':'' ?>" href="?view=pets">Gestionar Mascotas</a>
                <a class="nav-link<?= $view=='appointments'?' active':'' ?>" href="?view=appointments">Gestionar Citas</a>
            </div>
            <div class="logout">
                <a href="../logout.php">Salir</a>
            </div>
        </nav>
        <div class="main-content">
            <div class="main-header">
                <!-- Show the owner's name at the top -->
                <?php echo htmlspecialchars($user_name); ?> &mdash; Huellas
            </div>
            <div class="view-content">
                <?php
                // Load the corresponding panel depending on the 'view' parameter
                switch($view) {
                    case 'clients':
                        include "clients.php";
                        break;
                    case 'pets':
                        include "pets.php";
                        break;
                    case 'appointments':
                        include "appointments.php";
                        break;
                    default:
                        // Default is the welcome and summary view
                        echo "<h2>¡Bienvenida, ". htmlspecialchars($user_name) ."!</h2><p>Selecciona una opción del menú para empezar.</p>";
                        include "reports.php";
                        break;
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>