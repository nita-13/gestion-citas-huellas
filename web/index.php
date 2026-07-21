<?php
require __DIR__ . '/config/main.php';

if ($pdo = connect()) {
    echo "Conexión exitosa a la base de datos.";
} else {
    echo "Error al conectar a la base de datos.";
}
?>