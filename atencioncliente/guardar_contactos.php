<?php
session_start();

// 1. Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'ventas');

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// 2. Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir valores de tu formulario
    $nombre      = $conn->real_escape_string($_POST['cliente_nombre'] ?? '');
    $apellido    = $conn->real_escape_string($_POST['cliente_apellido'] ?? '');
    $email       = $conn->real_escape_string($_POST['cliente_email'] ?? '');
    $telefono    = $conn->real_escape_string($_POST['cliente_telefono'] ?? '');
    $descripcion = $conn->real_escape_string($_POST['descripcion'] ?? '');

    // Validación básica
    if (empty($nombre) || empty($apellido) || empty($email) || empty($telefono) || empty($descripcion)) {
        die("Por favor completa todos los campos.");
    }

    // Valores obligatorios de tu tabla
    $tipo_doc  = "SIN-DOC";
    $num_doc   = "00000000";
    $provincia = "NO APLICA";
    $ciudad    = "NO APLICA";

    // 3. Query de inserción
    $sql = "INSERT INTO cliente 
        (cliente_tipo_documento, cliente_numero_documento, cliente_nombre, cliente_apellido, 
         cliente_provincia, cliente_ciudad, cliente_direccion, cliente_telefono, cliente_email)
        VALUES 
        ('$tipo_doc', '$num_doc', '$nombre', '$apellido', 
         '$provincia', '$ciudad', '$descripcion', '$telefono', '$email')";

    // 4. Ejecutar
    if ($conn->query($sql) === TRUE) {

        // Guardamos datos para mostrar alerta en otra página si quieres
        $_SESSION['mensaje'] = "Contacto registrado con éxito";
        $_SESSION['contacto_nombre'] = $nombre;

        // Redirigir (esto puedes cambiarlo)
        header("Location: contacto_exito.php");
        exit();
    } 
    else {
        die("Error al guardar: " . $conn->error);
    }

} else {
    die("Formulario no enviado.");
}

$conn->close();
?>


