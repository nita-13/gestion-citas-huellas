<?php
session_start();
// Check if the user is logged in and is an admin; if not, redirect to login
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
//     header('Location: ../index.php');
//     exit;
// }

$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'administrador';
$_SESSION['user_name'] = $_SESSION['user_name'] ?? 'Administrador Principal'; 

// $user_name = $_SESSION['user_name']; // Get the current admin's username from the session
$view = $_GET['view'] ?? 'Bienvenido'; // Determine which section/view to display (default: welcome)
function isActive($v, $array) {
    // Returns ' open' if the current view is in the provided array (used for sidebar menu)
    return in_array($v, $array) ? ' open' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/style.css"> <!-- Main admin styles -->
    <link rel="stylesheet" href="../css/admin.css"> <!-- Admin-specific styles -->
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to the admin panel CSS styles -->
    <script>
        // Script for navigation menu expansion/collapse (accordion effect)
        document.addEventListener("DOMContentLoaded", function() {
            var categories = document.querySelectorAll('.nav-category');
            categories.forEach(function(cat) {
                cat.addEventListener('click', function() {
                    var section = cat.parentElement;
                    var links = section.querySelector('.nav-links');
                    var open = links.classList.contains('open');
                    // Close all open sections
                    document.querySelectorAll('.nav-links').forEach(function(nl) {
                        nl.classList.remove('open');
                    });
                    document.querySelectorAll('.nav-category').forEach(function(nc) {
                        nc.classList.remove('open');
                    });
                    // Open the clicked section if it was closed
                    if (!open) {
                        links.classList.add('open');
                        cat.classList.add('open');
                    }
                });
            });
        });
    </script>
</head>
<body>
    <div class="dashboard-layout">
        <nav class="sidebar">
            <img src="../img/big_logo.png" alt=""> <!-- Logo image -->

            <!-- First navigation section: Site administration -->
            <div class="nav-section">
                <button class="nav-category<?= isActive($view, ['users','settings','content','announcements','backups','logs','security','support','integrations']) ?>">
                    Administración del Sitio
                    <span class="nav-arrow">&#9654;</span>
                </button>
                <div class="nav-links<?= isActive($view, ['users','settings','content','announcements','backups','logs','security','support','integrations']) ?>">
                    <a class="nav-link<?= $view=='users'?' active':'' ?>" href="?view=users">Gestión de clientes</a>
                    <!-- <a class="nav-link<?= $view=='settings'?' active':'' ?>" href="?view=settings">Configuración del Sitio</a> -->
                    <a class="nav-link<?= $view=='content'?' active':'' ?>" href="?view=content">Editar Contenido Principal</a>
                    <!-- <a class="nav-link<?= $view=='backups'?' active':'' ?>" href="?view=backups">Backups de BBDD</a> -->
                    <!-- <a class="nav-link<?= $view=='logs'?' active':'' ?>" href="?view=logs">Logs de Actividad</a>
                    <a class="nav-link<?= $view=='security'?' active':'' ?>" href="?view=security">Seguridad</a>
                    <a class="nav-link<?= $view=='support'?' active':'' ?>" href="?view=support">Solicitudes de Soporte</a>
                    <a class="nav-link<?= $view=='integrations'?' active':'' ?>" href="?view=integrations">Integraciones</a> -->
                </div>
            </div>

            <!-- Second navigation section: Shop management -->
            <div class="nav-section">
                <button class="nav-category<?= isActive($view, ['clients','pets','appointments','services','products','reports']) ?>">
                    Gestión de la tienda
                    <span class="nav-arrow">&#9654;</span>
                </button>
                <div class="nav-links<?= isActive($view, ['clients','pets','appointments','services','products','reports']) ?>">
                    <a class="nav-link<?= $view=='clients'?' active':'' ?>" href="?view=clients">Clientes</a>
                    <a class="nav-link<?= $view=='pets'?' active':'' ?>" href="?view=pets">Mascotas</a>
                    <a class="nav-link<?= $view=='appointments'?' active':'' ?>" href="?view=appointments">Citas</a>
                    <a class="nav-link<?= $view=='reports'?' active':'' ?>" href="?view=reports">Reportes</a>
                </div>
            </div>

            <!-- Logout link -->
            <div class="logout">
                <a href="../logout.php">Salir</a>
            </div>
        </nav>
        <div class="main-content">
            <div class="main-header">
                <?php echo htmlspecialchars($user_name); ?> &mdash; Huellas <!-- Display current user name -->
            </div>
            <div class="view-content">
                <?php
                // Include the corresponding admin module depending on the selected view
                switch($view) {
                    case 'users':
                        include "admin_users.php";
                        break;
                    // case 'settings':
                    //     include "admin_settings.php";
                    //     break;
                    case 'content':
                        include "admin_content.php";
                        break;
                    // case 'backups':
                    //     include "admin_backups.php";
                    //     break;
                    // case 'logs':
                    //     include "admin_logs.php";
                    //     break;
                    // case 'security':
                    //     include "admin_security.php";
                    //     break;
                    // case 'support':
                    //     include "admin_support.php";
                    //     break;
                    // case 'integrations':
                    //     include "admin_integrations.php";
                    //     break;
                    case 'clients':
                        include "admin_clients.php";
                        break;
                    case 'pets':
                        include "admin_pets.php";
                        break;
                    case 'appointments':
                        include "admin_appointments.php";
                        break;
                    case 'reports':
                        include "admin_reports.php";
                        break;
                    default:
                        // Default welcome message if no view is specified
                        echo "<h2>¡Bienvenido, ". htmlspecialchars($user_name) ."!</h2><p>Utiliza el menú lateral para gestionar usuarios, propietarios, reportes y configuración general del sistema.</p>";
                        break;
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>