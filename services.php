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
  <title>Services - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="services-page">

  <?php
  $_SESSION['page'] = 'services';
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
            <li class="breadcrumb-item active current">Services</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Servicios</h1>
        <p>Tu salud bucal en las mejores manos. Ofrecemos tratamientos integrales con tecnología de vanguardia.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="services-tabs">
          <ul class="nav nav-tabs" role="tablist" data-aos="fade-up" data-aos-delay="200">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="services-general-tab" data-bs-toggle="tab"
                data-bs-target="#services-general" type="button" role="tab">Odontología General</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="services-rehab-tab" data-bs-toggle="tab"
                data-bs-target="#services-rehab" type="button" role="tab">Rehabilitación Bucal</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="services-surgery-tab" data-bs-toggle="tab"
                data-bs-target="#services-surgery" type="button" role="tab">Cirugía Bucal</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="services-prevention-tab" data-bs-toggle="tab"
                data-bs-target="#services-prevention" type="button" role="tab">Prevención</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="services-perio-tab" data-bs-toggle="tab"
                data-bs-target="#services-perio" type="button" role="tab">Periodoncia</button>
            </li>
          </ul>

          <div class="tab-content" data-aos="fade-up" data-aos-delay="300">

            <div class="tab-pane fade show active" id="services-general" role="tabpanel">
              <div class="row g-4">
                <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-tooth"></i>
                    </div>
                    <div class="service-details">
                      <h5>Operatoria Dental</h5>
                      <p>Devuelve la función y estética a tus dientes dañados.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Obturaciones estéticas en resina compuesta</li>
                        <li><i class="fa fa-check-circle"></i>Reconstrucción de piezas fracturadas</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-file-medical-alt"></i>
                    </div>
                    <div class="service-details">
                      <h5>Endodoncia</h5>
                      <p>Tratamientos especializados para salvar tus dientes.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Tratamientos de conductos</li>
                        <li><i class="fa fa-check-circle"></i>Eliminación de dolor e infección</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="services-rehab" role="tabpanel">
              <div class="row g-4">
                <div class="col-lg-6">
                  <div class="service-item featured">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-crown"></i>
                    </div>
                    <div class="service-details">
                      <h5>Prótesis Fija</h5>
                      <p>Restauraciones duraderas y estéticas.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Coronas y puentes</li>
                        <li><i class="fa fa-check-circle"></i>Preparación y colocación precisa</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-teeth"></i>
                    </div>
                    <div class="service-details">
                      <h5>Prótesis Removible</h5>
                      <p>Soluciones versátiles para el reemplazo de dientes.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Prótesis totales</li>
                        <li><i class="fa fa-check-circle"></i>Prótesis parciales</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-smile"></i>
                    </div>
                    <div class="service-details">
                      <h5>Estética Dental</h5>
                      <p>Mejora la apariencia de tu sonrisa.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Diseño de Sonrisa</li>
                        <li><i class="fa fa-check-circle"></i>Carillas estéticas</li>
                        <li><i class="fa fa-check-circle"></i>Blanqueamiento Dental (Consultorio y Ambulatorio)</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="services-surgery" role="tabpanel">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-user-md"></i>
                    </div>
                    <div class="service-details">
                      <h5>Cirugía bucal</h5>
                      <p>Procedimientos quirúrgicos seguros y efectivos.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Exodoncias simples</li>
                        <li><i class="fa fa-check-circle"></i>Extracción de restos radiculares</li>
                        <li><i class="fa fa-check-circle"></i>Extracciones de terceros molares (Muelas del juicio)</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="services-prevention" role="tabpanel">
              <div class="row g-4">
                <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-clipboard-list"></i>
                    </div>
                    <div class="service-details">
                      <h5>Diagnóstico</h5>
                      <p>Evaluación completa de tu salud bucal.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Elaboración de historias clínicas</li>
                        <li><i class="fa fa-check-circle"></i>Interpretación de radiografías periapicales y panorámicas</li>
                      </ul>
                    </div>
                  </div>
                </div>
                 <div class="col-lg-6">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-shield-alt"></i>
                    </div>
                    <div class="service-details">
                      <h5>Prevención</h5>
                      <p>Protege tus dientes antes de que aparezcan los problemas.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Aplicación tópica de flúor</li>
                        <li><i class="fa fa-check-circle"></i>Control de placa bacteriana</li>
                        <li><i class="fa fa-check-circle"></i>Sellantes de fosas y fisuras</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="services-perio" role="tabpanel">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="service-item">
                    <div class="service-icon-wrapper">
                      <i class="fa fa-soap"></i>
                    </div>
                    <div class="service-details">
                      <h5>Periodoncia y Limpieza</h5>
                      <p>Cuidado de las encías y limpieza profunda.</p>
                      <ul class="service-benefits">
                        <li><i class="fa fa-check-circle"></i>Limpieza Profunda</li>
                        <li><i class="fa fa-check-circle"></i>Detartraje supragingival y subgingival (ultrasonido y manual)</li>
                        <li><i class="fa fa-check-circle"></i>Profilaxis</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <div class="services-cta" data-aos="fade-up" data-aos-delay="400">
          <div class="row">
            <div class="col-lg-8 mx-auto text-center">
              <div class="cta-content">
                <i class="fa fa-calendar-check"></i>
                <h3>¿Listo para agendar tu cita?</h3>
                <p>Tu salud bucal es nuestra prioridad. Contáctanos hoy mismo para programar tu consulta con nuestros especialistas.</p>
                <div class="cta-buttons">
                  <a onclick="enviarWhatsap()" class="btn-book" style="cursor: pointer;">Reservar Cita</a>
                  <a href="contact.php" class="btn-contact">Contáctanos</a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Services Section -->

  </main>


  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>

</html>