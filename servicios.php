<?php
// Página de servicios ofrecidos en SST
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - SST Consultoría</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php require_once "includes/navbar.php"; ?>

    <main class="contenedor">
        <h1>Nuestros Servicios</h1>
        <p>Acompañamos a tu empresa en cada etapa de la gestión de Salud y Seguridad en el Trabajo.</p>

        <section class="servicios-grid">

            <div class="tarjeta">
                <img src="assets/img/servicio-inspeccion.jpg" alt="Inspección de seguridad">
                <h3>Inspecciones de Seguridad</h3>
                <p>Evaluamos las condiciones físicas y locativas de tu empresa para identificar riesgos antes de que se conviertan en accidentes.</p>
            </div>

            <div class="tarjeta">
                <img src="assets/img/servicio-capacitacion.jpg" alt="Capacitación en seguridad">
                <h3>Capacitaciones</h3>
                <p>Formamos a tus colaboradores en el uso correcto de EPP, procedimientos seguros y respuesta ante emergencias.</p>
            </div>

            <div class="tarjeta">
                <img src="assets/img/servicio-riesgos.jpg" alt="Evaluación de riesgos">
                <h3>Evaluación de Riesgos</h3>
                <p>Identificamos, clasificamos y priorizamos los riesgos laborales para diseñar planes de acción efectivos.</p>
            </div>

            <div class="tarjeta">
                <img src="assets/img/servicio-investigacion.jpg" alt="Investigación de incidentes">
                <h3>Investigación de Incidentes</h3>
                <p>Analizamos las causas raíz de los incidentes reportados para prevenir que se repitan.</p>
            </div>

        </section>

        <a href="contacto.php" class="boton">Solicita una asesoría</a>
    </main>

    <?php require_once "includes/footer.php"; ?>

</body>
</html>