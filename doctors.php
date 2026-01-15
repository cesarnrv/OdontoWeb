<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

/* if (!$_SESSION['usuario']) {
  header("Location: index.php");
  exit();
}
 */
?>
<html lang="es">

<head>
  <title>Doctors - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="doctors-page">

  <?php
  $_SESSION['page'] = 'doctors';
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
            <li class="breadcrumb-item active current">Doctors</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Nuestros Doctores</h1>
        <p>Conoce al equipo de profesionales altamente calificados dedicados a cuidar de tu salud bucal.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Doctors Section -->
    <section id="doctors" class="doctors section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center align-items-center">

        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/1.jpg" alt="Yaquelin Brigida Geronimo Chambi" class="img-fluid">
                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="#" onclick="enviarWhatsap()" target="_blank" class="social-link"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dra. Yaquelin B. Geronimo Chambi</h4>
                <span class="doctor-specialty">Cirujano Dentista - Odontopediatría</span>
                <p class="doctor-bio">Especializada en Odontopediatría. Baso mi práctica en la escucha activa y la paciencia, buscando resultados de excelencia con un trato humano y personalizado.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">7+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/2.jpg" alt="Jorge Andres Sahonero Daza" class="img-fluid">
                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="https://wa.me/59176291395" target="_blank" class="social-link"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dr. Jorge Andres Sahonero Daza</h4>
                <span class="doctor-specialty">Cirujano Dentista - Rehabilitación Oral y Estética</span>
                <p class="doctor-bio">Odontólogo rehabilitador especializado en restauración integral y planificación de tratamientos multidisciplinarios con resultados duraderos.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">7+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/3.jpg" alt="Angela Ivana Laura Aranda" class="img-fluid">
                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="#" onclick="enviarWhatsap()" target="_blank" class="social-link"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dra. Angela Ivana Laura Aranda</h4>
                <span class="doctor-specialty">Cirujano Dentista - Odontología General Integral</span>
                <p class="doctor-bio">Comprometida con la salud integral, combino precisión técnica y alta calidad con un trato profundamente humano, creando un ambiente cálido y seguro.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">3+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->

          
 

        </div>

      </div>

    </section><!-- /Doctors Section -->

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>

</html>