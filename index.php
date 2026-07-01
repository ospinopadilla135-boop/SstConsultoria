<?php
// Página de inicio
// Incluimos el navbar y footer compartidos
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - SST Consultoría</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php require_once "includes/navbar.php"; ?>

    <main>
        <section class="hero">
            <h1>Salud y Seguridad en el Trabajo</h1>
            <p>Protegiendo el bienestar de los trabajadores mediante prevención, seguimiento y gestión de incidentes laborales.</p>
        </section>

        <section class="intro">
            <h2>¿Qué es la SST?</h2>
            <p>La Salud y Seguridad en el Trabajo (SST) es la disciplina encargada de prevenir accidentes y enfermedades
               laborales, promoviendo ambientes de trabajo seguros y saludables para todos los colaboradores.</p>
        </section>
    </main>

    <?php require_once "includes/footer.php"; ?>

</body>
</html>