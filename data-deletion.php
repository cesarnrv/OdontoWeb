<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);
?>
<html lang="es">

<head>
    <title>Eliminación de Datos - OdontoMagic</title>
    <?php echo $twig->render('linkStyle.twig'); ?>
</head>

<body>

    <?php
    $_SESSION['page'] = 'data-deletion';
    if (!$_SESSION['usuario']) {
        echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
    } else {
        echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
    }
    ?>

    <main class="main container" style="max-width:900px; margin-top:40px; margin-bottom:40px;">

        <h1>Instrucciones para Eliminación de Datos</h1>
        <p><strong>Última actualización:</strong>
            <?php echo date("d/m/Y"); ?>
        </p>

        <p>
            En <strong>Clínica Dental ODONTOMAGIC</strong> respetamos su privacidad y su derecho
            a solicitar la eliminación de sus datos personales.
        </p>

        <h3>¿Qué datos puede solicitar eliminar?</h3>
        <ul>
            <li>Datos personales registrados en el sistema</li>
            <li>Número telefónico asociado</li>
            <li>Historial de citas agendadas</li>
            <li>Datos de contacto</li>
        </ul>

        <h3>¿Cómo solicitar la eliminación?</h3>
        <p>Puede solicitar la eliminación de sus datos de cualquiera de las siguientes formas:</p>

        <ul>
            <li>Enviando un correo a: <strong>odontomagic.lp@gmail.com</strong></li>
            <li>Solicitándolo directamente en recepción de la clínica</li>
            <li>Solicitándolo por WhatsApp al número oficial de atención</li>
        </ul>

        <h3>Tiempo de procesamiento</h3>
        <p>
            Las solicitudes de eliminación serán procesadas en un plazo máximo de <strong>5 días hábiles</strong>.
        </p>

        <h3>Importante</h3>
        <p>
            Al eliminar sus datos, es posible que no pueda continuar utilizando algunos servicios
            como gestión de citas o historial clínico.
        </p>

        <h3>Contacto</h3>
        <ul>
            <li><strong>Clínica Dental ODONTOMAGIC</strong></li>
            <li>La Paz, Bolivia</li>
            <li>Email: odontomagic.lp@gmail.com</li>
            <li>Teléfono: +591 77560399</li>
        </ul>

    </main>

    <?php echo $twig->render('footer.twig'); ?>
    <?php echo $twig->render('linkScript.twig'); ?>

</body>

</html>