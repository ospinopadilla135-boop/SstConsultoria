<?php
// =========================================
// crear.php
// Formulario para registrar un nuevo incidente (CREATE del CRUD)
// =========================================

require_once "../conexion.php";

$mensaje = ""; // aquí guardaremos un mensaje de éxito o error para mostrar al usuario

// Si el formulario fue enviado (método POST), procesamos los datos
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Recogemos los datos del formulario
    $fecha          = $_POST['fecha'];
    $trabajador     = $_POST['trabajador'];
    $area           = $_POST['area'];
    $tipo_incidente = $_POST['tipo_incidente'];
    $gravedad       = $_POST['gravedad'];
    $descripcion    = $_POST['descripcion'];
    $estado         = $_POST['estado'];

    // 2. Preparamos la consulta con "?" en lugar de los valores
    //    Esto protege contra inyección SQL (mysqli_prepare + bind_param)
    $sql = "INSERT INTO incidentes (fecha, trabajador, area, tipo_incidente, gravedad, descripcion, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $consulta = mysqli_prepare($conexion, $sql);

    // 3. Vinculamos los valores reales a los "?"
    //    "s" significa que cada valor es tipo string (texto)
    mysqli_stmt_bind_param($consulta, "sssssss", $fecha, $trabajador, $area, $tipo_incidente, $gravedad, $descripcion, $estado);

    // 4. Ejecutamos la consulta
    if (mysqli_stmt_execute($consulta)) {
        $mensaje = "Incidente registrado con éxito.";
    } else {
        $mensaje = "Ocurrió un error al registrar el incidente: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar incidente - SST Consultoría</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <?php $base = "../"; require_once "../includes/navbar.php"; ?>

    <main class="contenedor">
        <h1>Registrar Nuevo Incidente</h1>

        <?php if ($mensaje): ?>
            <p class="mensaje"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <form action="crear.php" method="POST" class="formulario">

            <label for="fecha">Fecha del incidente</label>
            <input type="date" id="fecha" name="fecha" required>

            <label for="trabajador">Trabajador afectado</label>
            <input type="text" id="trabajador" name="trabajador" placeholder="Nombre completo" required>

            <label for="area">Área</label>
            <input type="text" id="area" name="area" placeholder="Ej: Bodega, Planta, Oficina" required>

            <label for="tipo_incidente">Tipo de incidente</label>
            <input type="text" id="tipo_incidente" name="tipo_incidente" placeholder="Ej: Caída, Corte, Golpe" required>

            <label for="gravedad">Gravedad</label>
            <select id="gravedad" name="gravedad" required>
                <option value="Leve">Leve</option>
                <option value="Moderado">Moderado</option>
                <option value="Grave">Grave</option>
            </select>

            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" placeholder="Describe lo ocurrido"></textarea>

            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="Reportado">Reportado</option>
                <option value="En investigación">En investigación</option>
                <option value="Cerrado">Cerrado</option>
            </select>

            <button type="submit" class="boton">Guardar Incidente</button>
        </form>

        <a href="listar.php">&larr; Volver al listado</a>
    </main>

    <?php require_once "../includes/footer.php"; ?>

</body>
</html>