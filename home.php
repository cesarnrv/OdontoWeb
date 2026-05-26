<?php
session_start();
require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

// DB Connection for Promotions
$host = 'localhost';
$db = 'odontomagic';
$user = 'postgres';
$pass = '1n0v4d05';
$port = '5433';
$items = [];

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SELECT * FROM promocion WHERE estado = 1 AND CURRENT_DATE BETWEEN fecha_inicio AND fecha_fin ORDER BY fecha_inicio DESC LIMIT 5");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\Exception $e) {
    // Silent fail
}
?>
<!-- <?php
/* session_start(); require_once './assets/vendor/autoload.php'; $loader = new Twig_Loader_Filesystem('./views'); $twig = new Twig_Environment($loader); */
?> -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>OdontoMagic</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <?php
    echo $twig->render('linkStyle.twig');
    ?>
</head>

<body class="index-page">

    <?php
    $_SESSION['page'] = 'home';
    if (isset($_SESSION['usuario']) and $_SESSION['usuario'] != '') {
        echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
    } else {
        echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
    }
    ?>


    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">
            <div class="container-fluid p-0">
                <div class="hero-wrapper">
                    <div class="hero-image">
                        <img src="assets/img/health/background.jpg" alt="Atención Odontológica avanzada"
                            class="img-fluid">
                    </div>

                    <div class="hero-content">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-7 col-md-10" data-aos="fade-right" data-aos-delay="100">
                                    <div class="content-box">
                                        <span class="badge-accent" data-aos="fade-up" data-aos-delay="150">Especialistas
                                            Odontólogos</span>
                                        <h1 data-aos="fade-up" data-aos-delay="200">Atención odontológica avanzada, para
                                            una sonrisa saludable</h1>
                                        <p data-aos="fade-up" data-aos-delay="250">Contamos con especialistas con una
                                            amplia trayectoria profesional, que buscan en todo momento brindar una
                                            atención integral y personalizada.</p>

                                        <div class="cta-group" data-aos="fade-up" data-aos-delay="300">
                                            <a onclick="enviarWhatsap()" class="btn btn-primary"
                                                style="cursor: pointer;">Agenda tu cita!</a>
                                            <a href="services.php" class="btn btn-outline">Mira nuestros servicios</a>
                                        </div>

                                        <div class="info-badges" data-aos="fade-up" data-aos-delay="350">
                                            <div class="badge-item">
                                                <i class="bi bi-telephone-fill"></i>
                                                <div class="badge-content">
                                                    <span style="color: #ffd3d3;">Linea de emergencia</span>
                                                    <strong>+591 77560399</strong>
                                                </div>
                                            </div>
                                            <div class="badge-item">
                                                <i class="bi bi-clock-fill"></i>
                                                <div class="badge-content">
                                                    <span>Horarios de atención</span>
                                                    <strong>LUN-VIE: 10AM-20PM</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="features-wrapper">
                                <div class="row gy-4">

                                    <div class="col-lg-4">
                                        <div class="feature-item" data-aos="fade-up" data-aos-delay="450">
                                            <div class="feature-icon">
                                                <i class="bi bi-emoji-grimace-fill"></i>
                                            </div>
                                            <div class="feature-text">
                                                <h3>Ortodoncia</h3>
                                                <p>Pensamos en tu economia, por lo que nuestros costos son competitivos,
                                                    sin sacrificar la calidad que nos caracteriza.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="feature-item" data-aos="fade-up" data-aos-delay="500">
                                            <div class="feature-icon">
                                                <i class="bi bi-heart-pulse-fill"></i>
                                            </div>
                                            <div class="feature-text">
                                                <h3>Cirugía bucal</h3>
                                                <p>Nuestros ambientes están equipados con tecnología de vanguardia para
                                                    garantizar la máxima seguridad y eficiencia en cada procedimiento
                                                    quirúrgico.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="feature-item" data-aos="fade-up" data-aos-delay="550">
                                            <div class="feature-icon">
                                                <i class="bi bi-capsule"></i>
                                            </div>
                                            <div class="feature-text">
                                                <h3>Diagnosticos</h3>
                                                <p>Con la experiencia y equipos con las que contamos, te brindaremos un
                                                    diagnostico acertado y fiable.</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Hero Section -->

        <!-- Home About Section -->
        <section id="home-about" class="home-about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-5 align-items-center">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="about-image">
                            <img src="assets/img/health/img1.jpg" alt="Instalaciones modernas"
                                class="img-fluid rounded-3 mb-4">
                            <div class="experience-badge">
                                <span class="years">7+</span>
                                <span class="text">Años de Excelencia</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="about-content">
                            <h2>Comprometidos con una atención excepcional al paciente</h2>
                            <p class="lead">Por lo que ofrecemos servicios de calidad, con personal altamente capacitado
                                y tecnología avanzada.</p>

                            <p>Nuestra renovación de equipos e implementación de nuevas tecnologías nos impulsa a seguir
                                innovando para ofrecerte el mejor servicio, con menores costos y mejores resultados.</p>

                            <div class="row g-4 mt-4">
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                                    <div class="feature-item">
                                        <div class="icon">
                                            <i class="bi bi-emoji-laughing"></i>
                                        </div>
                                        <h4>Compormetidos con tu sonrisa.</h4>
                                        <p>Por que una sonrisa saludable es el resultado de una atención excepcional.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                                    <div class="feature-item">
                                        <div class="icon">
                                            <i class="bi bi-star"></i>
                                        </div>
                                        <h4>Odontólogos de excelencia</h4>
                                        <p>Nuestros Odontólogos son altamente capacitados y con amplia experiencia en el
                                            campo de la odontología.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="cta-wrapper mt-4">
                                <a href="about.php" class="btn btn-primary">Lee más de nosotros</a>
                                <a href="doctors.php" class="btn btn-outline">Nuestros Odontólogos</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5 pt-4 certifications-row" data-aos="fade-up" data-aos-delay="600">
                    <div class="col-12 text-center mb-4">
                        <h4 class="certification-title">Acreditaciones y Certificaciones</h4>
                    </div>
                    <div class="col-12">
                        <div class="certifications">
                            <div class="certification-item" data-aos="zoom-in" data-aos-delay="700">
                                <img src="assets/img/clients/1.png" alt="Universidad de Brasil">
                            </div>
                            <div class="certification-item" data-aos="zoom-in" data-aos-delay="900">
                                <img src="assets/img/clients/3.png" alt="UMSA">
                            </div>
                            <div class="certification-item" data-aos="zoom-in" data-aos-delay="800">
                                <img src="assets/img/clients/2.png" alt="UNIVALLE">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Home About Section -->

        <!-- Featured Departments Section -->
        <section id="featured-departments" class="featured-departments section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Especialidades Destacadas</h2>
                <p>Contamos con una gran variedad de especialidades médicas odontologícas para atenderte con excelencia.
                </p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/atencion1.jpg" alt="Cirugías" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="bi bi-headset-vr"></i>
                                </div>
                                <h3>Cirugía Bucal</h3>
                                <p>Ofrecemos cirugías dentales avanzadas con tecnología de punta para garantizar
                                    resultados óptimos y una experiencia segura para nuestros pacientes.</p>
                                <!-- <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a> -->
                            </div>
                        </div>
                    </div><!-- End Department Card -->

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/atencion2.jpg" alt="Periodoncia" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="bi bi-vector-pen"></i>
                                </div>
                                <h3>Periodoncia</h3>
                                <p>Tratamiento especializado en enfermedades de las encías y estructuras que rodean los
                                    dientes, con técnicas avanzadas para restaurar la salud bucal.</p>
                                <!-- <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a> -->
                            </div>
                        </div>
                    </div><!-- End Department Card -->

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/atencion3.jpg" alt="Orthopedics Department"
                                    class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="bi bi-palette2"></i>
                                </div>
                                <h3>Protesis</h3>
                                <p>Aplicacion de protesis fijas o removibles, con técnicas avanzadas para restaurar la
                                    salud bucal.</p>
                                <!-- <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a> -->
                            </div>
                        </div>
                    </div><!-- End Department Card -->

                    <!-- <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/pediatrics-3.webp" alt="Pediatrics Department" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="fas fa-baby"></i>
                                </div>
                                <h3>Pediatrics</h3>
                                <p>Specialized healthcare for children from infancy through adolescence, offering comprehensive medical
                                    care in a child-friendly environment with experienced pediatric specialists.</p>
                                <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div> 

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/oncology-4.webp" alt="Oncology Department" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h3>Oncology</h3>
                                <p>Comprehensive cancer care with multidisciplinary approach, offering advanced treatment options,
                                    clinical trials, and compassionate support throughout the cancer journey.</p>
                                <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div> 

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="department-card">
                            <div class="department-image">
                                <img src="assets/img/health/emergency-2.webp" alt="Emergency Department" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <div class="department-icon">
                                    <i class="fas fa-ambulance"></i>
                                </div>
                                <h3>Emergency Care</h3>
                                <p>Round-the-clock emergency medical services with rapid response capabilities, state-of-the-art
                                    equipment, and experienced emergency physicians for critical care.</p>
                                <a href="department-details.html" class="btn-learn-more">
                                    <span>Learn More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div> -->


                    <!-- End Department Card -->

                </div>

            </div>

        </section><!-- /Featured Departments Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 data-aos="fade-up" data-aos-delay="200">Tu salud bucal es nuestra prioridad</h2>
                        <p data-aos="fade-up" data-aos-delay="250">No esperes a que empeore, realiza tu cita ahora
                            mismo.</p>

                        <div class="cta-buttons" data-aos="fade-up" data-aos-delay="300">
                            <a onclick="enviarWhatsap()" class="btn-primary" style="cursor: pointer;">Agendar cita</a>
                            <a href="doctors.php" class="btn-secondary">Ver medicos</a>
                        </div>
                    </div>
                </div>

                <div class="row features-row" data-aos="fade-up" data-aos-delay="400">

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="feature-card">
                            <div class="icon-wrapper">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            <h5>24/7 Consulta de emergencia</h5>
                            <p>Tienes preguntas sobre molestias y dolores que tienes?</p>
                            <a onclick="enviarWhatsap()" class="feature-link" style="cursor: pointer;">
                                <span>Pregúntanos</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="feature-card">
                            <div class="icon-wrapper">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <h5>Agenda tu cita facil!</h5>
                            <p>Contamos un nuestro sistema automatizado con iA para agendar tus citas, y un sistema para
                                que revises las que ya agendaste.
                            </p>
                            <a onclick="enviarWhatsap()" class="feature-link" style="cursor: pointer;">
                                <span>Agendar</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="feature-card">
                            <div class="icon-wrapper">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5>Nuestro equipo</h5>
                            <p>Profesionales de alta trayectoria, comprometidos con tu salud bucal y tu bienestar oral.
                            </p>
                            <a href="doctors.php" class="feature-link">
                                <span>Conoce a nuestros médicos</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <div class="emergency-alert" data-aos="zoom-in" data-aos-delay="500">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="emergency-content">
                                <div class="emergency-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div class="emergency-text">
                                    <h4>Quieres una cita de emergencia?</h4>
                                    <p>Contactanos y agenda una cita de emergencia</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-end">
                            <a onclick="enviarWhatsap()" class="emergency-btn" style="cursor: pointer;">
                                <i class="bi bi-telephone-fill"></i>
                                Escribenos al (+591) 62935757
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Call To Action Section -->

    </main>

    <?php
    echo $twig->render('footer.twig');
    ?>

    <?php
    echo $twig->render('linkScript.twig');
    ?>

    <!-- Promo Modal -->
    <?php if (!empty($items)): ?>
        <div class="modal fade" id="promoModal" tabindex="-1" aria-labelledby="promoModalLabel" aria-hidden="true"
            data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="background: transparent;">
                    <div class="modal-header border-0 position-absolute w-100 px-4 pt-4"
                        style="z-index: 10; background: transparent;">
                        <button type="button" class="btn-close bg-white shadow-sm opacity-100 ms-auto"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($items as $index => $item):
                                    $isActive = ($index === 0) ? 'active' : '';
                                    $imgUrl = $item['path_promocion'] ? '../odontomagic/uploads/' . $item['path_promocion'] : 'assets/img/hero-bg.jpg';
                                    ?>
                                    <div class="carousel-item <?php echo $isActive; ?>">
                                        <!-- Image Container: Full width, auto height -->
                                        <div class="w-100 position-relative">
                                            <img src="<?php echo $imgUrl; ?>" class="d-block w-100"
                                                style="max-height: 70vh; width: 100%; object-fit: contain;"
                                                alt="<?php echo htmlspecialchars($item['nombre_promocion']); ?>">
                                        </div>

                                        <!-- Content Below Image with Glass Effect -->
                                        <div class="p-4 text-center"
                                            style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-radius: 0 0 20px 20px; border-top: 1px solid rgba(255,255,255,0.5);">
                                            <h3 class="fw-bold mb-2"
                                                style="color: #333; text-shadow: 0 1px 1px rgba(255,255,255,0.8);">
                                                <?php echo htmlspecialchars($item['nombre_promocion']); ?>
                                            </h3>
                                            <p class="mb-3 text-muted mx-auto fw-medium" style="max-width: 90%;">
                                                <?php echo htmlspecialchars($item['descripcion']); ?>
                                            </p>

                                        </div>
                                    </div>
                                    <?php
                                endforeach; ?>
                            </div>
                            <?php if (count($items) > 1): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel"
                                    data-bs-slide="prev" style="width: 50px;">
                                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3 bg-opacity-25"
                                        aria-hidden="true"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel"
                                    data-bs-slide="next" style="width: 50px;">
                                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3 bg-opacity-25"
                                        aria-hidden="true"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                                <?php
                            endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var myModal = new bootstrap.Modal(document.getElementById('promoModal'));
                myModal.show();
            });
        </script>
        <?php
    endif; ?>


</body>


</html>