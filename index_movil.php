<?php
session_start();
require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

// Colores típicos extraidos del index y referenciados para la clínica
$color_primary = '#0089b7';
$color_light = '#3adfff';
$color_dark = '#005b7a';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>OdontoMagic - Mobile</title>

    <!-- Design tokens and Styles -->
    <?php echo $twig->render('linkStyle.twig'); ?>

    <style>
        :root {
            --primary-clinical:
                <?php echo $color_primary; ?>
            ;
            --light-cyan:
                <?php echo $color_light; ?>
            ;
            --mobile-bg: #2c3031;
            /* Fondo oscuro estilo boncard */
            --gradient-start: #393f4b;
            --gradient-end: #858b99;
            --card-bg: var(--gradient-end);
        }

        body {
            background-color: var(--mobile-bg);
            background-image: url('assets/img/img1.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: #fff;
        }

        .mobile-container {
            width: 100%;
            max-width: 480px;
            /* margin: 20px auto 100px auto; */
            box-sizing: border-box;
            position: relative;
            border-radius: 20px;
            padding: 3px;
            overflow: hidden;
            z-index: 1;
        }

        .mobile-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent 70%, rgba(14, 184, 226, 0.5) 85%, #0eb8e2 100%);
            z-index: -1;
            animation: rotate 4s linear infinite;
        }

        .inner-card {
            background: var(--card-bg);
            border-radius: 17px;
            overflow: hidden;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            z-index: 2;
        }

        /* --- SECCION SUPERIOR: SLIDER & TITULOS --- */
        .top-section {
            position: relative;
            height: 380px;
            width: 100%;
            overflow: hidden;
        }

        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            overflow: hidden;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.85);
            /* ¡AQUI SE ACLARAN LAS FOTOS! Cambiar este 0.85 (1 es original, 0.5 oscuro) */
            transform: scale(1);
            transition: transform 6s ease-in-out;
        }

        .swiper-slide-active img {
            transform: scale(1.08);
            /* Efecto delicado de acercamiento (Ken Burns) */
        }

        /* Títulos centrados sobre el slider */
        .clinic-header {
            position: absolute;
            bottom: 85px;
            /* Reubicado cerca de los puntos de paginación inferiores */
            top: auto;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 10;
            padding: 0 20px;
        }

        .clinic-header h1 {
            color: #ffffff;
            font-size: 2.2rem;
            font-weight: 900;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.7);
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .clinic-header p {
            color: var(--light-cyan);
            font-size: 1.1rem;
            font-weight: 600;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
            margin: 0;
        }

        /* --- CURVA SEPARADORA (Estilo onda de boncard) --- */
        .shape-divider {
            position: absolute;
            bottom: -2px;
            /* Superposición para evitar gaps intermedios */
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 5;
        }

        .shape-divider svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 90px;
            /* Onda mucho más profunda y curveada */
        }

        .shape-divider .shape-fill {
            fill: var(--gradient-start);
            /* Fusionando el color inicial del gradiente de la tarjeta */
        }

        /* --- LOGOTIPO FLOTANTE --- */
        .floating-logo {
            position: absolute;
            top: -70px;
            /* Sube la mitad del logo por encima del borde curvo */
            right: 25px;
            /* A la derecha como en la imagen */
            /* width: 110px;
            height: 110px; */
            /* background: #2a3138; */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 20;
            /* padding: 5px; */
            /* box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4); */
            /* Borde similar a los destellos (cyan/red line emulation if needed) */
            /* border: 2px solid #5f6a73;
            background-clip: padding-box; */
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .floating-logo img {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* --- SECCION CONTENIDO DE TARJETA --- */
        .info-section {
            position: relative;
            padding: 45px 25px 90px 25px;
            /* Espacio superior compensando el logo, y bottom para el fixed footer */
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 10;
            background: linear-gradient(180deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
            flex: 1;
        }

        /* ESTILO LISTA BOTONES (Icono + Texto) */
        .menu-list-btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background: rgba(255, 255, 255, 0.9);
            color: #111;
            padding: 4px 10px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            animation: blue-pulse 2s infinite;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 5px;
            -webkit-tap-highlight-color: transparent;
        }

        @keyframes blue-pulse {
            0% {
                box-shadow: 0 0 4px 0 rgba(14, 184, 226, 0.4);
            }

            50% {
                box-shadow: 0 0 12px 4px rgba(14, 184, 226, 0.8);
            }

            100% {
                box-shadow: 0 0 4px 0 rgba(14, 184, 226, 0.4);
            }
        }

        .menu-list-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
            background: #ffffff;
        }

        .menu-list-btn i {
            font-size: 1.5rem;
            color: var(--primary-clinical);
            width: 40px;
            text-align: center;
            margin-right: 15px;
            background: rgba(0, 137, 183, 0.1);
            padding: 2px;
            border-radius: 50%;
        }

        /* Boton Pormociones Llamativo */
        .btn-promo,
        .btn-promo:visited,
        .btn-promo:hover,
        .btn-promo:active,
        .btn-promo:focus {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
            color: #fff !important;
            border: 2px solid transparent !important;
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.5);
            animation: pulse-promo 2s infinite !important;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-promo i {
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.2);
        }

        @keyframes pulse-promo {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7);
            }

            50% {
                box-shadow: 0 0 20px 5px rgba(255, 193, 7, 0.4);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        /* --- CERTIFICACIONES --- */
        .certifications-block {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            align-items: center;
        }

        .certifications-block h4 {
            width: 100%;
            text-align: center;
            font-size: 0.9rem;
            color: #ccc;
            margin-bottom: 15px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .certification-item {
            background: rgba(255, 255, 255, 0.89);
            padding: 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: calc(33% - 12px);
            /* Hasta 3 por fila */
            backdrop-filter: blur(5px);
        }

        .certification-item img {
            max-width: 100%;
            height: auto;
            max-height: 60px;
            object-fit: contain;
            /* filter: grayscale(100%) brightness(200%); */
            /* Las aclara e iguala el look para encajar en el fondo oscuro */
            opacity: 0.8;
        }

        /* --- PIE INFERIOR FIJO --- */
        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 20px;
            background: rgba(44, 48, 49, 0.95);
            backdrop-filter: blur(15px);
            display: flex;
            justify-content: center;
            z-index: 1000;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.3);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .btn-agendar {
            background: linear-gradient(135deg, var(--light-cyan) 0%, var(--primary-clinical) 100%);
            color: #fff;
            text-decoration: none;
            padding: 8px 0;
            border-radius: 30px;
            font-weight: 800;
            font-size: 1.2rem;
            text-align: center;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 4px 15px rgba(0, 137, 183, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-agendar i {
            font-size: 1.4rem;
        }

        .btn-agendar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 137, 183, 0.6);
            color: #fff;
        }

        /* Swiper Paginatión overriding */
        .swiper-pagination-bullet {
            background: #fff;
            opacity: 0.6;
        }

        .swiper-pagination-bullet-active {
            background: var(--light-cyan) !important;
            opacity: 1;
        }

        .swiper-pagination {
            bottom: 60px !important;
            /* Por encima de la curva */
        }
    </style>
</head>

<body>

    <div class="mobile-container">
        <div class="inner-card">
            <!-- SECCIÓN SUPERIOR: SLIDER & TITULOS -->
            <div class="top-section">
                <div class="clinic-header" data-aos="fade-down">
                    <h1>OdontoMagic</h1>
                    <p>Clínica Dental Especializada</p>
                </div>

                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="assets/img/health/atencion1.jpg" alt="OdontoMagic Atención 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="assets/img/health/atencion2.jpg" alt="OdontoMagic Atención 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="assets/img/health/atencion3.jpg" alt="OdontoMagic Atención 3">
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <!-- Efecto curvo al final del slider -->
                <div class="shape-divider">
                    <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 200"
                        preserveAspectRatio="none">
                        <path d="M0,70 C350,250 650,-60 1200,40 L1200,200 L0,200 Z" class="shape-fill"></path>
                    </svg>
                </div>
            </div>

            <!-- SECCIÓN DE CONTENIDO (Fondo de Boncard y Botones) -->
            <div class="info-section">

                <!-- Logotipo Circular alineado en la curva -->
                <div class="floating-logo" data-aos="zoom-in" data-aos-delay="200">
                    <img src="./assets/img/logomovil2.png" alt="Logo de Clínida">
                </div>

                <!-- Botones Menu (Icono + Texto) -->
                <a href="promotions.php" class="menu-list-btn btn-promo" data-aos="fade-up" data-aos-delay="100">
                    <i class="bi bi-star-fill"></i> PROMOCIONES
                </a>
                <a href="about.php" class="menu-list-btn" data-aos="fade-up" data-aos-delay="200">
                    <i class="bi bi-people-fill"></i> Conócenos
                </a>
                <a href="doctors.php" class="menu-list-btn" data-aos="fade-up" data-aos-delay="200">
                    <i class="bi bi-person-fill"></i> Nuestros médicos
                </a>
                <a href="services.php" class="menu-list-btn" data-aos="fade-up" data-aos-delay="300">
                    <i class="bi bi-heart-pulse-fill"></i> Nuestros servicios
                </a>
                <a href="gallery.php" class="menu-list-btn" data-aos="fade-up" data-aos-delay="400">
                    <i class="bi bi-image-fill"></i> Galería
                </a>
                <a href="contact.php" class="menu-list-btn" data-aos="fade-up" data-aos-delay="500">
                    <i class="bi bi-telephone-fill"></i> Contáctanos
                </a>

                <!-- Certificaciones por debajo de Contáctanos -->
                <div class="certifications-block" data-aos="fade-up" data-aos-delay="600">
                    <h4>Nuestras acreditaciones y alianzas</h4>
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

        <!-- Fixed Footer Inferior (Siempre Visible) -->
        <div class="fixed-footer">
            <a href="https://wa.me/59162935757" class="btn-agendar" target="_blank">
                <i class="bi bi-calendar2-check-fill"></i> AGENDAR CITA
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
                        delay: 4000,
                        disableOnInteraction: false,
                    },
                    speed: 1500, /* Transición ultra suave y delicada */
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    }
                });

                // Arreglo para iOS/Safari Bug de "BFCache" (Pantalla/botón blanco al ir atrás)
                window.addEventListener('pageshow', function (event) {
                    if (event.persisted) {
                        window.location.reload();
                    }
                });
            });
        </script>
</body>

</html>