<?php
// =========================================
// listar.php
// Muestra todos los incidentes registrados (READ del CRUD)
// =========================================

// Conexión a la base de datos (subimos un nivel con ../)
require_once "../conexion.php";

// Consulta: traer todos los incidentes, los más recientes primero
$sql = "SELECT * FROM incidentes ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $sql);

// Verificar que la consulta no haya fallado
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidentes registrados - SST Consultoría</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php $base = "../"; require_once "../includes/navbar.php"; ?>

    <main class="contenedor">
        <h1>Incidentes Laborales Registrados</h1>

        <a href="crear.php" class="boton">+ Registrar nuevo incidente</a>

        <table class="tabla-incidentes">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Trabajador</th>
                    <th>Área</th>
                    <th>Tipo</th>
                    <th>Gravedad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Recorremos cada fila del resultado con mysqli_fetch_assoc
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['fecha']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['trabajador']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['area']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['tipo_incidente']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['gravedad']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['estado']) . "</td>";
                    echo "<td>
                            <a href='editar.php?id=" . $fila['id'] . "'>Editar</a> |
                            <a href='eliminar.php?id=" . $fila['id'] . "' onclick=\"return confirm('¿Seguro que deseas eliminar este incidente?');\">Eliminar</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </main>

    <?php require_once "../includes/footer.php"; ?>

</body>
</html>