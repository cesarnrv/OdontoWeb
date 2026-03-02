<!DOCTYPE html>
<?php
session_start();
require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);
?>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLINICA DENTAL ODONTOMAGIC - Información Institucional</title>

    <meta name="description"
        content="Información institucional oficial de CLINICA DENTAL ODONTOMAGIC, NIT 8308539012, clínica odontológica en La Paz Bolivia.">
    <meta name="robots" content="index, follow">

    <?php echo $twig->render('linkStyle.twig'); ?>
</head>

<body>

    <main class="container" style="max-width:900px;margin-top:40px;margin-bottom:60px;">

        <h1>CLINICA DENTAL ODONTOMAGIC</h1>
        <h3>Información Institucional Oficial</h3>

        <hr>

        <h4>Razón Social</h4>
        <p><strong>CLINICA DENTAL ODONTOMAGIC</strong></p>

        <h4>Número de Identificación Tributaria (NIT)</h4>
        <p><strong>8308539012</strong></p>

        <h4>Actividad Económica</h4>
        <p>862000 - ACTIVIDADES DE MÉDICOS Y ODONTÓLOGOS</p>

        <h4>Tipo de Contribuyente</h4>
        <p>EMPRESA UNIPERSONAL - REGIMEN GENERAL</p>

        <h4>Domicilio Fiscal</h4>
        <p>
            CALLE SANTA CRUZ, EDIFICIO MULTICENTRO SANTA CRUZ,
            PISO: MEZANINE, OFICINA: CLINICA, NRO 322,
            ZONA EL ROSARIO, ENTRE AV. ILLAMPU Y CALLE MELCHOR,
            LA PAZ - BOLIVIA
        </p>

        <h4>Contacto Oficial</h4>
        <ul>
            <li>Correo electrónico: <strong>odontomagic.lp@gmail.com</strong></li>
            <li>Teléfono: 77560399</li>
            <li>Ciudad: La Paz, Bolivia</li>
        </ul>

        <h4>Ubicación en Google Maps</h4>
        <p>
            <a href="https://www.google.com/maps/place/ODONTOMAGIC/data=!4m2!3m1!1s0x0:0x13a0bdadc6d6e731?sa=X&ved=1t:2428&ictx=111"
                target="_blank">
                Ver ubicación oficial en Google Maps
            </a>
        </p>

        <hr>

        <h3>Sobre la Clínica</h3>
        <p>
            CLINICA DENTAL ODONTOMAGIC es una institución odontológica ubicada en la ciudad de La Paz, Bolivia.
            Ofrece servicios especializados en odontología general y de especialidades,
            incluyendo rehabilitación oral, estética dental, cirugía y atención integral.
        </p>

        <p>
            La clínica opera bajo normativa tributaria vigente en Bolivia
            y se encuentra registrada y habilitada ante el Servicio de Impuestos Nacionales.
        </p>

        <hr>

        <p><small>Documento institucional publicado para fines de verificación empresarial ante plataformas
                digitales.</small></p>

    </main>

    <?php echo $twig->render('footer.twig'); ?>
    <?php echo $twig->render('linkScript.twig'); ?>

</body>

</html>