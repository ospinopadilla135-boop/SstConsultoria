<?php
// =========================================
// contacto.php
// Formulario de contacto que también funciona como registro de usuarios
// Guarda los datos en la tabla usuarios_registrados
// =========================================

require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre  = $_POST['nombre'];
    $correo  = $_POST['correo'];
    $texto   = $_POST['mensaje'];

    // Consulta preparada para insertar el registro de forma segura
    $sql = "INSERT INTO usuarios_registrados (nombre, correo, mensaje) VALUES (?, ?, ?)";
    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($consulta, "sss", $nombre, $correo, $texto);

    if (mysqli_stmt_execute($consulta)) {
        $mensaje = "¡Gracias " . htmlspecialchars($nombre) . "! Tu registro fue recibido, pronto nos pondremos en contacto contigo.";
    } else {
        $mensaje = "Ocurrió un error al enviar tu registro: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto y Registro - SST Consultoría</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php require_once "includes/navbar.php"; ?>

    <main class="contenedor">
        <h1>Contáctanos</h1>
        <p>¿Necesitas asesoría en Salud y Seguridad en el Trabajo? Regístrate a continuación y nos pondremos en contacto contigo a la brevedad.</p>

        <?php if ($mensaje): ?>
            <p class="mensaje"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <form action="contacto.php" method="POST" class="formulario">

            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>

            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" placeholder="tucorreo@ejemplo.com" required>

            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="4" placeholder="Cuéntanos en qué podemos ayudarte" required></textarea>

            <button type="submit" class="boton">Registrarme</button>
        </form>
    </main>

    <?php require_once "includes/footer.php"; ?>

</body>
</html>