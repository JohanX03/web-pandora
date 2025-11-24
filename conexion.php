<?php
$host = "localhost";       
$usuario = "root";         
$clave = "";               
$bd = "ventas";            

// Crear conexión
$conn = new mysqli($host, $usuario, $clave, $bd);

// Revisar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
echo "Conexión exitosa";
?>
