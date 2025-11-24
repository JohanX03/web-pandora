<?php
session_start();

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'ventas');

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar formulario si se envió
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $conn->real_escape_string($_POST['nombre'] ?? '');
    $apellido = $conn->real_escape_string($_POST['apellido'] ?? '');
    $correo = $conn->real_escape_string($_POST['correo'] ?? '');
    $direccion = $conn->real_escape_string($_POST['direccion'] ?? '');
    $ciudad = $conn->real_escape_string($_POST['ciudad'] ?? '');
    $provincia = $conn->real_escape_string($_POST['provincia'] ?? '');
    $telefono = $conn->real_escape_string($_POST['telefono'] ?? '');

    // Validar campos obligatorios
    if (empty($nombre) || empty($apellido) || empty($correo)) {
        $error = "Por favor completa los campos obligatorios.";
    } else {
        // Insertar en la tabla cliente
        $sql = "INSERT INTO cliente (
                    cliente_nombre, cliente_apellido, cliente_email, 
                    cliente_direccion, cliente_ciudad, cliente_provincia, cliente_telefono
                ) VALUES (
                    '$nombre', '$apellido', '$correo', 
                    '$direccion', '$ciudad', '$provincia', '$telefono'
                )";

        if ($conn->query($sql) === TRUE) {
            $mensaje = "Registro guardado correctamente.";
        } else {
            $error = "Error al guardar el registro: " . $conn->error;
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrooos</title>
    <link rel="stylesheet" href="styleregis.css">
</head>
<body>
<div class="cartp_imagenes_arriba">
    <img src="imagenes/PAnDORAAAA.webp" class="cartp_img_izquierda">
    <img src="imagenes/ambiente.svg" class="cartp_img_derecha">
</div>
<div class="cartp_barra_envio">
    DATOS DEL COMPRADOR
</div>
<div class="registrooos-container">
    <h2>Registro de Cliente</h2>
    <?php if(!empty($mensaje)) echo "<p style='color:green;'>$mensaje</p>"; ?>
    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="" method="POST">
        <label for="nombre">Nombre*</label>
        <input type="text" id="nombre" name="nombre" required>
        <label for="apellido">Apellido*</label>
        <input type="text" id="apellido" name="apellido" required>
        <label for="correo">Correo Electrónico*</label>
        <input type="email" id="correo" name="correo" required>
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion">
        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad">
        <label for="provincia">Provincia</label>
        <input type="text" id="provincia" name="provincia">
        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono">
        <button type="submit" class="btn-registrooos">Finalizar Registro</button>
    </form>
</div>
</body>
</html>