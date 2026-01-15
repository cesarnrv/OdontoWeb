<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

/* if (!$_SESSION['usuario']) {
  header("Location: index.php");
  exit();
} */

?>
<html lang="es">

<head>
  <title>Contact - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="contact-page">

  <?php
  $_SESSION['page'] = 'contact';
  if (!$_SESSION['usuario']) {
    echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
  } else {
    echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
  }
  ?>
  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Categoria</a></li>
            <li class="breadcrumb-item active current">Contact</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Contacto</h1>
        <p>Estamos aquí para ayudarte. Contáctanos para agendar tu cita o resolver tus dudas.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <div class="container">
        <div class="contact-wrapper">
          <div class="contact-info-panel">
            <div class="contact-info-header">
              <h3>Información de Contacto</h3>
              <p>Visítanos o llámanos para cuidar de tu salud dental.</p>
            </div>

            <div class="contact-info-cards">
              <div class="info-card">
                <div class="icon-container">
                  <i class="bi bi-pin-map-fill"></i>
                </div>
                <div class="card-content">
                  <h4>Nuestra Ubicación</h4>
                  <p>Calle Santa Cruz, No 322, Edificio Multicentro Santa Cruz, Mezanine, Zona El Rosario, La Paz Bolivia.</p>
                </div>
              </div>

              <div class="info-card">
                <div class="icon-container">
                  <i class="bi bi-envelope-open"></i>
                </div>
                <div class="card-content">
                  <h4>Email</h4>
                  <p>odontomagic.info@gmail.com</p>
                </div>
              </div>

              <div class="info-card">
                <div class="icon-container">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="card-content">
                  <h4>Llámanos</h4>
                  <p>+591-62935757</p>
                </div>
              </div>

              <div class="info-card">
                <div class="icon-container">
                  <i class="bi bi-clock-history"></i>
                </div>
                <div class="card-content">
                  <h4>Horarios de Atención</h4>
                  <p>Lunes - Viernes: 15:00 - 20:30</p>
                  <p>Sábado: 10:00 - 13:00 y 15:00 - 18:00</p>
                </div>
              </div>
            </div>

            <div class="social-links-panel">
              <h5>Síguenos</h5>
              <div class="social-icons">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-linkedin"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
          </div>

          <div class="contact-form-panel">
            <div class="map-container">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1912.6366085526017!2d-68.14295536125345!3d-16.496142199999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTbCsDI5JzQ2LjEiUyA2OMKwMDgnMzAuNyJX!5e0!3m2!1ses!2sbo!4v1676961268712!5m2!1ses!2sbo"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>

            <div class="form-container">
              <h3>Envíanos un Mensaje</h3>
              <p>Si tienes alguna consulta o duda, puedes escribirnos al correo <strong>odontomagic.info@gmail.com</strong> o utilizar el formulario.</p>

              <form action="forms/contact.php" method="post" class="php-email-form">
                <div class="form-floating mb-3">
                  <input type="text" class="form-control" id="nameInput" name="name" placeholder="Full Name"
                    required="">
                  <label for="nameInput">Nombre completo</label>
                </div>

                <div class="form-floating mb-3">
                  <input type="email" class="form-control" id="emailInput" name="email" placeholder="Email Address"
                    required="">
                  <label for="emailInput">Email</label>
                </div>

                <div class="form-floating mb-3">
                  <input type="text" class="form-control" id="subjectInput" name="subject" placeholder="Subject"
                    required="">
                  <label for="subjectInput">Asunto</label>
                </div>

                <div class="form-floating mb-3">
                  <textarea class="form-control" id="messageInput" name="message" rows="5" placeholder="Your Message"
                    style="height: 150px" required=""></textarea>
                  <label for="messageInput">Mensaje</label>
                </div>

                <div class="my-3">
                  <div class="loading">Cargando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Tu mensaje ha sido enviado. Gracias!</div>
                </div>

                <div class="d-grid">
                  <button type="submit" class="btn-submit">Enviar <i class="bi bi-send-fill ms-2"></i></button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>

</html>