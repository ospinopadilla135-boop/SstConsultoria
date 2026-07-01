<?php
// =========================================
// editar.php
// Carga un incidente existente y permite actualizarlo (UPDATE del CRUD)
// =========================================

require_once "../conexion.php";

$mensaje = "";

// -----------------------------------------
// CASO 1: El formulario fue enviado (POST) -> actualizamos el registro
// -----------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id             = $_POST['id'];
    $fecha          = $_POST['fecha'];
    $trabajador     = $_POST['trabajador'];
    $area           = $_POST['area'];
    $tipo_incidente = $_POST['tipo_incidente'];
    $gravedad       = $_POST['gravedad'];
    $descripcion    = $_POST['descripcion'];
    $estado         = $_POST['estado'];

    $sql = "UPDATE incidentes
            SET fecha = ?, trabajador = ?, area = ?, tipo_incidente = ?, gravedad = ?, descripcion = ?, estado = ?
            WHERE id = ?";
    $consulta = mysqli_prepare($conexion, $sql);

    // 7 strings ("s") + 1 entero ("i") para el id
    mysqli_stmt_bind_param($consulta, "sssssssi", $fecha, $trabajador, $area, $tipo_incidente, $gravedad, $descripcion, $estado, $id);

    if (mysqli_stmt_execute($consulta)) {
        // Redirigimos al listado para ver el cambio reflejado
        header("Location: listar.php");
        exit(); // Detenemos la ejecución después de redirigir
    } else {
        $mensaje = "Ocurrió un error al actualizar: " . mysqli_error($conexion);
    }
}

// -----------------------------------------
// CASO 2: Solo estamos entrando a la página (GET) -> cargamos los datos actuales
// -----------------------------------------
// Tomamos el id que viene en la URL (ej: editar.php?id=3)
$id = $_GET['id'];

$sql = "SELECT * FROM incidentes WHERE id = ?";
$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "i", $id); // "i" = entero
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$incidente = mysqli_fetch_assoc($resultado);

// Si no existe un incidente con ese id, detenemos con un mensaje claro
if (!$incidente) {
    die("El incidente solicitado no existe.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar incidente - SST Consultoría</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php $base = "../"; require_once "../includes/navbar.php"; ?>

    <main class="contenedor">
        <h1>Editar Incidente</h1>

        <?php if ($mensaje): ?>
            <p class="mensaje"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form action="editar.php" method="POST" class="formulario">

            <!-- Campo oculto: viaja con el formulario para saber qué registro actualizar -->
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($incidente['id']); ?>">

            <label for="fecha">Fecha del incidente</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($incidente['fecha']); ?>" required>

            <label for="trabajador">Trabajador afectado</label>
            <input type="text" id="trabajador" name="trabajador" value="<?php echo htmlspecialchars($incidente['trabajador']); ?>" required>

            <label for="area">Área</label>
            <input type="text" id="area" name="area" value="<?php echo htmlspecialchars($incidente['area']); ?>" required>

            <label for="tipo_incidente">Tipo de incidente</label>
            <input type="text" id="tipo_incidente" name="tipo_incidente" value="<?php echo htmlspecialchars($incidente['tipo_incidente']); ?>" required>

            <label for="gravedad">Gravedad</label>
            <select id="gravedad" name="gravedad" required>
                <?php foreach (["Leve", "Moderado", "Grave"] as $opcion): ?>
                    <option value="<?php echo $opcion; ?>" <?php echo ($incidente['gravedad'] === $opcion) ? "selected" : ""; ?>>
                        <?php echo $opcion; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4"><?php echo htmlspecialchars($incidente['descripcion']); ?></textarea>

            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <?php foreach (["Reportado", "En investigación", "Cerrado"] as $opcion): ?>
                    <option value="<?php echo $opcion; ?>" <?php echo ($incidente['estado'] === $opcion) ? "selected" : ""; ?>>
                        <?php echo $opcion; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="boton">Actualizar Incidente</button>
        </form>

        <a href="listar.php">&larr; Volver al listado</a>
    </main>

    <?php require_once "../includes/footer.php"; ?>

</body>
</html>