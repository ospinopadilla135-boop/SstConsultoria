<?php
// =========================================
// eliminar.php
// Elimina un incidente de la base de datos (DELETE del CRUD)
// =========================================

require_once "../conexion.php";

// 1. Tomamos el id que viene en la URL (ej: eliminar.php?id=3)
//    Este link viene del botón "Eliminar" en listar.php
$id = $_GET['id'];

// 2. Preparamos la consulta de eliminación (con ? para evitar inyección SQL)
$sql = "DELETE FROM incidentes WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $id); // "i" = entero

// 3. Ejecutamos
if (mysqli_stmt_execute($consulta)) {
    // Si se eliminó correctamente, volvemos al listado
    header("Location: listar.php");
    exit();
} else {
    die("Ocurrió un error al eliminar el incidente: " . mysqli_error($conexion));
}
?>