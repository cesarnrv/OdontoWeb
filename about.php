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
  <title>About - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="about-page">

  <?php
  $_SESSION['page'] = 'about';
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
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Inicio</a></li>
            <li class="breadcrumb-item"><a href="#">Categoria</a></li>
            <li class="breadcrumb-item active current">Nosotros</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Nosotros</h1>
        <p>Clinica dental ODONTOMAGIC: Comprometidos con tu sonrisa y salud bucal.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-6">
            <div class="content">
              <h2>Comprometidos con la Excelencia en Salud Dental</h2>
              <p>
                <strong>Clinica dental ODONTOMAGIC</strong><br>
                Nos encontramos en el corazón de La Paz, brindando atención odontológica de primer nivel.
                Nuestro objetivo es garantizar resultados duraderos y una experiencia de atención personalizada basada
                en la confianza y el detalle clínico.
              </p>
              <p>
                Contamos con un equipo de profesionales altamente calificados en diversas especialidades como
                Rehabilitación Oral, Estética, Odontopediatría, Cirugía y más.
                <br>
                <strong>Ubicación:</strong> Calle Santa Cruz, No 322, Edificio Multicentro Santa Cruz, Mezanine, Zona El
                Rosario, La Paz Bolivia.
              </p>

              <div class="stats-container" data-aos="fade-up" data-aos-delay="200">
                <div class="row gy-4">
                  <div class="col-sm-6 col-lg-12 col-xl-6">
                    <div class="stat-item">
                      <div class="stat-number">
                        <span data-purecounter-start="0" data-purecounter-end="7" data-purecounter-duration="1"
                          class="purecounter"></span>+
                      </div>
                      <div class="stat-label">Años de Experiencia Combinada</div>
                    </div>
                  </div>
                  <div class="col-sm-6 col-lg-12 col-xl-6">
                    <div class="stat-item">
                      <div class="stat-number">
                        <span data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1"
                          class="purecounter"></span>
                      </div>
                      <div class="stat-label">Doctores Especialistas</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="cta-buttons" data-aos="fade-up" data-aos-delay="300">
                <a href="doctors.php" class="btn-primary">Conoce a nuestros Doctores</a>
                <a href="services.php" class="btn-secondary">Ver Servicios</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="image-section" data-aos="fade-left" data-aos-delay="200">
              <div class="main-image">
                <a href="assets/img/health/nosotros.jpg" class="glightbox" data-gallery="about-gallery">
                  <img src="assets/img/health/nosotros.jpg" alt="Odontomagic" class="img-fluid">
                </a>
              </div>
              <div class="image-grid">
                <div class="grid-item">
                  <a href="assets/img/health/nosotros3.jpg" class="glightbox" data-gallery="about-gallery">
                    <img src="assets/img/health/nosotros3.jpg" alt="Medical facility" class="img-fluid">
                  </a>
                </div>
                <div class="grid-item">
                  <a href="assets/img/health/nosotros2.jpg" class="glightbox" data-gallery="about-gallery">
                    <img src="assets/img/health/nosotros2.jpg" alt="OdontoMagic" class="img-fluid">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="certifications-section" data-aos="fade-up" data-aos-delay="400">
          <div class="row">
            <div class="col-lg-12">
              <div class="section-header">
                <h3>Acreditaciones y Certificaciones</h3>
                <p>Estamos orgullosos de contar con un equipo en constante formación y actualización.</p>
              </div>
              <div class="certifications-grid">
                <div class="certification-item">
                  <img src="assets/img/clients/1.png" alt="Universidad de Brasil" class="img-fluid">
                </div>
                <div class="certification-item">
                  <img src="assets/img/clients/3.png" alt="UMSA" class="img-fluid">
                </div>
                <div class="certification-item">
                  <img src="assets/img/clients/2.png" alt="UNIVALLE" class="img-fluid">
                </div>
                <div class="certification-item">
                  <img src="assets/img/clients/4.png" alt="UAP" class="img-fluid">
                </div>
                <div class="certification-item">
                  <img src="assets/img/clients/5.png" alt="ODONTO" class="img-fluid">
                </div>

              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>

</html>