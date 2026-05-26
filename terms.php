<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);
?>
<html lang="es">

<head>
    <title>Condiciones del Servicio - OdontoMagic</title>
    <?php echo $twig->render('linkStyle.twig'); ?>
</head>

<body>

    <?php
    $_SESSION['page'] = 'terms';
    if (!$_SESSION['usuario']) {
        echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
    } else {
        echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
    }
    ?>

    <main class="main container" style="max-width:900px; margin-top:40px; margin-bottom:40px;">

        <h1>Condiciones del Servicio</h1>
        <p><strong>Última actualización:</strong>
            <?php echo date("d/m/Y"); ?>
        </p>

        <p>
            Bienvenido al sistema digital de <strong>Clínica Dental ODONTOMAGIC</strong>.
            Al utilizar nuestra plataforma usted acepta las siguientes condiciones:
        </p>

        <h3>1. Descripción del servicio</h3>
        <p>
            ODONTOMAGIC ofrece una plataforma digital para:
        </p>
        <ul>
            <li>Agendar y gestionar citas odontológicas</li>
            <li>Consultar horarios de atención médica</li>
            <li>Obtener información sobre especialidades odontológicas</li>
            <li>Consultar agenda disponible de doctores</li>
        </ul>

        <h3>2. Uso adecuado</h3>
        <p>El usuario se compromete a:</p>
        <ul>
            <li>Proporcionar información veraz</li>
            <li>No usar el sistema con fines fraudulentos</li>
            <li>No alterar ni intentar vulnerar el sistema</li>
        </ul>

        <h3>3. Citas médicas</h3>
        <p>
            Las citas están sujetas a disponibilidad.
            ODONTOMAGIC puede reprogramar o cancelar citas por motivos médicos u operativos.
        </p>

        <h3>4. Responsabilidad</h3>
        <p>
            La plataforma es un medio de gestión administrativa.
            El diagnóstico y tratamiento médico son responsabilidad exclusiva del profesional odontólogo.
        </p>

        <h3>5. Privacidad</h3>
        <p>
            El uso del sistema implica la aceptación de nuestra Política de Privacidad.
        </p>

        <h3>6. Uso de servicios de Meta</h3>
        <p>
            La plataforma puede utilizar servicios de Meta (Facebook / WhatsApp)
            para comunicación con pacientes, recordatorios de citas y notificaciones.
        </p>

        <h3>7. Modificaciones</h3>
        <p>
            ODONTOMAGIC puede actualizar estas condiciones en cualquier momento.
        </p>

        <h3>8. Contacto</h3>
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