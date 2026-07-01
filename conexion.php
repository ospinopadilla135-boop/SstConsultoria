<?php


// 1. Datos de conexión

$servidor = "localhost";   
$usuario  = "root";        
$clave    = "";            
$basedatos = "sst_proyecto";

// 2. Crear la conexión
$conexion = mysqli_connect($servidor, $usuario, $clave, $basedatos);


if (!$conexion) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

// Forzar UTF-8 para que tildes y ñ no se dañen
mysqli_set_charset($conexion, "utf8mb4");
?>