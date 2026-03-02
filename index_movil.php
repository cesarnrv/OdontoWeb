<!DOCTYPE html>
<?php
session_start();
require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);
?>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>OdontoMagic - Mobile</title>

    <!-- Design tokens and Styles -->
    <?php echo $twig->render('linkStyle.twig'); ?>

    <style>
        :root {
            --mobile-bg: #f0f7f9;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --primary-clinical: #0089b7;
            --accent-pink: #d8697f;
            --accent-gold: #ffc107;
        }

        body {
            background-color: var(--mobile-bg);
            background-image: url('assets/img/bggris.png');
            background-repeat: repeat;
            background-size: 300px;
            /* Tamaño ajustable para el patrón */
            background-attachment: fixed;
            background-blend-mode: soft-light;
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding-bottom: 80px;
        }

        .mobile-container {
            width: 100%;
            max-width: 480px;
            padding: 0 20px 20px 20px;
            box-sizing: border-box;
        }

        /* Header Logo Card - Sticky and Horizontal */
        .header-card {
            background: rgba(255, 255, 255, 0.75);
            padding: 8px 25px;
            display: flex;
            flex-direction: row;
            align-items: center;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1001;
            width: 100%;
            max-width: 480px;
            box-sizing: border-box;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 8px;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
        }

        .header-card img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            margin-right: 15px;
        }

        .header-card-content {
            display: flex;
            flex-direction: column;
        }

        .header-card h1 {
            font-size: 1.25rem;
            color: var(--primary-clinical);
            margin: 0;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .header-card p {
            color: #666;
            margin: 0;
            font-size: 0.75rem;
            font-weight: 400;
        }

        /* Carousel Section with Captions and Top Pagination */
        .carousel-card {
            width: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            margin-bottom: 10px;
            height: 250px;
            position: relative;
        }

        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            position: relative;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slide-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 75, 120, 0.85) 0%, rgba(0, 0, 0, 0.5) 60%, transparent 100%);
            padding: 20px 25px;
            color: #fff;
            text-align: left;
        }

        .slide-caption h3 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 800;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .slide-caption p {
            margin: 0;
            font-size: 0.9rem;
            color: #aaddff;
            font-weight: 500;
        }

        .swiper-pagination {
            top: 15px !important;
            bottom: auto !important;
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .swiper-pagination-bullet {
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.6);
            opacity: 1;
            margin: 0 !important;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .swiper-pagination-bullet-active {
            background: #00d4ff !important;
            width: 25px;
            border-radius: 5px;
        }

        /* Menu Section */
        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        .menu-item {
            background: #fff;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s;
        }

        .menu-item:active {
            transform: scale(0.98);
            background: #f9f9f9;
        }

        .menu-item i {
            font-size: 1.3rem;
            color: var(--primary-clinical);
            margin-right: 15px;
            width: 30px;
            text-align: center;
        }

        /* Promociones Button */
        .btn-promo {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            color: #fff !important;
            font-weight: 800;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
            font-size: 1.1rem;
            letter-spacing: 1px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Fixed Bottom Button */
        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 5px 20px;
            background: rgba(240, 247, 249, 0.9);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            z-index: 1000;
        }

        .btn-agendar {
            background: var(--primary-clinical);
            color: #fff;
            text-decoration: none;
            padding: 15px 0;
            border-radius: 12px;
            font-weight: 700;
            text-align: center;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 4px 15px rgba(0, 137, 183, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-agendar:hover {
            background: #0076a0;
            color: #fff;
        }
    </style>
</head>

<body>

    <!-- Header - Now outside container to be full width sticky if needed -->
    <div class="header-card" data-aos="fade-down">
        <img src="assets/img/logo.png" alt="OdontoMagic Logo">
        <div class="header-card-content">
            <h1>ODONTOMAGIC</h1>
            <p>Tu clínica dental de confianza</p>
        </div>
    </div>

    <div class="mobile-container">

        <!-- Carousel -->
        <div class="carousel-card" data-aos="zoom-in">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="assets/img/health/atencion1.jpg" alt="Dra. Yaquelin Geronimo">
                        <div class="slide-caption">
                            <h3>Dra. Yaquelin Geronimo</h3>
                            <p>Cirujano Dentista - Odontopediatría</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/img/health/atencion2.jpg" alt="Dr. Jorge Sahonero">
                        <div class="slide-caption">
                            <h3>Dr. Jorge Sahonero</h3>
                            <p>Rehabilitación Oral y Estética</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <img src="assets/img/health/atencion3.jpg" alt="Dra. Angela Laura">
                        <div class="slide-caption">
                            <h3>Dra. Angela Laura</h3>
                            <p>Odontología General Integral</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!-- Menu List -->
        <div class="menu-list" data-aos="fade-up">

            <!-- Promociones Button -->
            <a href="promotions.php" class="menu-item btn-promo">
                <i class="bi bi-tags-fill" style="color: #fff;"></i> PROMOCIONES
            </a>

            <a href="empresa.php" class="menu-item">
                <i class="bi bi-people"></i> Conócenos
            </a>
            <a href="services.php" class="menu-item">
                <i class="bi bi-hospital"></i> Nuestros servicios
            </a>
            <a href="doctors.php" class="menu-item">
                <i class="bi bi-person-badge"></i> Nuestros medicos
            </a>
            <a href="gallery.php" class="menu-item">
                <i class="bi bi-images"></i> Galería
            </a>
            <a href="contact.php" class="menu-item">
                <i class="bi bi-envelope"></i> Contáctanos
            </a>


        </div>
    </div>

    <!-- Fixed Footer -->
    <div class="fixed-footer">
        <a href="https://wa.me/59177560399" class="btn-agendar" target="_blank">
            <i class="bi bi-calendar-check"></i> AGENDAR CITA
        </a>
    </div>

    <!-- Scripts -->
    <?php echo $twig->render('linkScript.twig'); ?>

    <!-- Swiper Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper(".mySwiper", {
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                }
            });
        });
    </script>
</body>

</html>