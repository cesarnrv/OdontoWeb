<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);
?>
<html lang="es">

<head>
    <title>Política de Privacidad - OdontoMagic</title>
    <?php echo $twig->render('linkStyle.twig'); ?>
</head>

<body>

    <?php
    $_SESSION['page'] = 'privacy';
    if (!$_SESSION['usuario']) {
        echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
    } else {
        echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
    }
    ?>

    <main class="main container" style="max-width:900px; margin-top:40px; margin-bottom:40px;">

        <h1>Política de Privacidad</h1>
        <p><strong>Última actualización:</strong>
            <?php echo date("d/m/Y"); ?>
        </p>

        <p>
            En <strong>Clínica Dental ODONTOMAGIC</strong>, ubicada en la ciudad de La Paz, Bolivia,
            nos comprometemos a proteger la privacidad y seguridad de los datos personales de nuestros pacientes y
            usuarios.
            Esta Política describe cómo recopilamos, usamos y protegemos su información.
        </p>

        <h3>1. Información que recopilamos</h3>
        <ul>
            <li>Nombre y apellidos</li>
            <li>Número de teléfono</li>
            <li>Correo electrónico</li>
            <li>Información necesaria para la gestión de citas odontológicas</li>
            <li>Datos de uso de la plataforma (agenda, consultas, accesos)</li>
        </ul>

        <h3>2. Uso de la información</h3>
        <p>La información recopilada se utiliza únicamente para:</p>
        <ul>
            <li>Gestionar citas odontológicas y agenda médica</li>
            <li>Contactar al paciente sobre su consulta o atención</li>
            <li>Brindar información sobre servicios y especialidades</li>
            <li>Mejorar la calidad de atención</li>
        </ul>

        <h3>3. Compartición de datos</h3>
        <p>
            ODONTOMAGIC no vende ni comparte datos personales con terceros,
            excepto cuando sea requerido por ley o necesario para la prestación del servicio médico.
        </p>

        <h3>4. Protección de la información</h3>
        <p>
            Aplicamos medidas de seguridad técnicas y administrativas para proteger su información
            contra accesos no autorizados, pérdida o alteración.
        </p>

        <h3>5. Uso de servicios de Meta (Facebook / WhatsApp)</h3>
        <p>
            Nuestra aplicación puede utilizar servicios de Meta para comunicación con pacientes.
            Los datos enviados a través de estas plataformas están sujetos también a las políticas de privacidad de
            Meta.
        </p>

        <h3>6. Derechos del usuario</h3>
        <p>Usted puede solicitar en cualquier momento:</p>
        <ul>
            <li>Acceso a sus datos</li>
            <li>Corrección de información</li>
            <li>Eliminación de datos personales</li>
        </ul>

        <h3>7. Contacto</h3>
        <p>
            Si tiene preguntas sobre esta Política de Privacidad puede contactarnos en:
        </p>
        <ul>
            <li><strong>Clínica Dental ODONTOMAGIC</strong></li>
            <li>La Paz, Bolivia</li>
            <li>Email: odontomagic.lp@gmail.com</li>
            <li>Teléfono: +591 77560399</li>
            <li>Teléfono: +591 62935757</li>
        </ul>

    </main>

    <?php echo $twig->render('footer.twig'); ?>
    <?php echo $twig->render('linkScript.twig'); ?>

</body>

</html>