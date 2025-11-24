<?php
session_start(); 

// Conexión a la base de datos
$conn = new mysqli('localhost', 'root', '', 'ventas');

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $conn->real_escape_string($_POST['nombre'] ?? '');
    $apellido = $conn->real_escape_string($_POST['apellido'] ?? '');
    $correo = $conn->real_escape_string($_POST['correo'] ?? '');
    $fecha_nacimiento = $conn->real_escape_string($_POST['fecha_nacimiento'] ?? '');

    if(empty($nombre) || empty($apellido) || empty($correo) || empty($fecha_nacimiento)) {
        die("Por favor completa todos los campos.");
    }

    $sql = "INSERT INTO usuario (usuario_nombre, usuario_apellido, usuario_email) 
            VALUES ('$nombre', '$apellido', '$correo')";

    if ($conn->query($sql) === TRUE) {
   
        $_SESSION['usuario_registrado'] = true;
        $_SESSION['nombre_usuario'] = $nombre;

        header("Location: index2.php");
        exit();
    } else {
        die("Error al guardar el registro: " . $conn->error);
    }

} else {
    die("Formulario no enviado correctamente.");
}

$conn->close();
?>

