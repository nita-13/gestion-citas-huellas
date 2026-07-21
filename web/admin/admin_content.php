<?php
// Example of main content data. In a real application, this would be retrieved and saved in the database.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Contenido | Huellas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/panel-table.css"> <!-- Link to admin panel CSS -->
</head>
<body>
    <div class="container">
        <h2>Gestión de Contenido Principal</h2>
        <p>Edita aquí el texto y banners de la página de inicio.</p>
        <form>
            <!-- Welcome text for the homepage, editable in a textarea -->
            <label for="welcome_text">Texto de bienvenida:</label>
            <textarea id="welcome_text">Bienvenido a Huellas...</textarea>
            <br>
            <!-- Button to save homepage content changes (not functional in this example) -->
            <button type="submit" style="background:#FF7BAC;color:#fff;padding:0.7em 2em;border:none;border-radius:8px;">Guardar cambios</button>
        </form>
    </div>
</body>
</html>