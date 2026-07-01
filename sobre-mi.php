<?php
// Página de perfil profesional
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre mí - SST Consultoría</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php require_once "includes/navbar.php"; ?>

    <main class="contenedor">
        <h1 class="fade-in">Sobre mí</h1>

        <section class="perfil fade-in">
            <p>Soy profesional en Salud y Seguridad en el Trabajo, con formación enfocada en la prevención de riesgos
               laborales, la promoción de ambientes de trabajo seguros y el cumplimiento de la normatividad vigente en SST.</p>
            <p>Mi objetivo es acompañar a las empresas en la construcción de una cultura de prevención sólida,
               reduciendo la accidentalidad y mejorando la calidad de vida de los trabajadores.</p>
        </section>

        <h2>Galería</h2>
        <!-- Slider simple con HTML/CSS -->
        <div class="slider">
            <img src="assets/img/slider-1.jpg" alt="Equipo de protección personal">
            <img src="assets/img/slider-2.jpg" alt="Capacitación de seguridad">
            <img src="assets/img/slider-3.jpg" alt="Inspección de área de trabajo">
        </div>

        <h2>Video introductorio</h2>
        <div class="video-contenedor">
            <iframe
                src="https://www.youtube.com/embed/y6jhr7QLNug"
                title="Concepto de Seguridad y Salud en el Trabajo - Universidad de Antioquia"
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>

    </main>

    <?php require_once "includes/footer.php"; ?>

</body>
</html>