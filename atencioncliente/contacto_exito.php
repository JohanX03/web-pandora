<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto enviado</title>
</head>
<body>
    <h1>¡Registro exitoso!</h1>
    
    <?php if (isset($_SESSION['contacto_nombre'])): ?>
        <p>Gracias, <?php echo $_SESSION['contacto_nombre']; ?>. Tu información fue guardada correctamente.</p>
    <?php endif; ?>

</body>
</html>
