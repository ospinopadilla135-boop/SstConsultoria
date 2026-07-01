<?php
// Si la página que incluye este navbar no definió $base, asumimos raíz del proyecto
if (!isset($base)) {
    $base = "";
}
?>
<!-- =========================================
     Barra de navegación compartida
     Se incluye en cada página con require_once
     ========================================= -->
<nav class="navbar">
    <div class="navbar-marca">
        <a href="<?php echo $base; ?>index.php">SST Consultoría</a>
    </div>
    <ul class="navbar-links">
        <li><a href="<?php echo $base; ?>index.php">Inicio</a></li>
        <li><a href="<?php echo $base; ?>servicios.php">Servicios</a></li>
        <li><a href="<?php echo $base; ?>sobre-mi.php">Sobre mí</a></li>
        <li><a href="<?php echo $base; ?>incidentes/listar.php">Incidentes</a></li>
        <li><a href="<?php echo $base; ?>contacto.php">Contacto / Registro</a></li>
    </ul>
</nav>