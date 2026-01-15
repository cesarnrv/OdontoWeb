<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

// DB Connection
$host = 'localhost';
$db   = 'odontomagic';
$user = 'postgres';
$pass = '1n0v4d05';
$port = '5432';

$dsn = "pgsql:host=$host;port=$port;dbname=$db;";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     $stmt = $pdo->query("SELECT * FROM galeria WHERE estado = 1 ORDER BY created_at DESC");
     $items = $stmt->fetchAll();
} catch (\PDOException $e) {
     // Fallback if DB connection fails (show empty or error)
     $items = [];
     $error = $e->getMessage();
}

?>
<html lang="es">

<head>
  <title>Galerí­a - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="gallery-page">

  <?php
  $_SESSION['page'] = 'gallery';
  if (!isset($_SESSION['usuario'])) {
    echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION ?? []));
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
            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Galería</li> 
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Galería Multimedia</h1>
        <p>Conoce nuestras instalaciones, casos de éxito y actividades.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">
      <style>
        /* Custom GLightbox Card Style */
        .glightbox-clean .gslide-description {
          background: transparent !important;
        }
        .glightbox-clean .gdesc-inner {
            background-color: #fff;
            border-radius: 0 0 12px 12px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            /*  max-width: 600px; /* Card width */ */
            margin: 0 auto;
            text-align: left;
            color: #444;
        }
        .gdesc-inner h4 {
            color: #2b86ecff; /* Primary color approximation */
            font-size: 1.2rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .gdesc-inner .meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .gdesc-inner p {
            margin-bottom: 0;
            line-height: 1.5;
            font-size: 0.95rem;
        }
        .gslide-title { display: none !important; } /* Hide default title since we include it in desc */
      </style>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <!-- Filters (Optional: you can implement dynamic filters if added to DB later) -->
          <ul class="gallery-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">Todos</li>
            <li data-filter=".filter-image">Imágenes</li>
            <li data-filter=".filter-video">Videos</li>
          </ul><!-- End Gallery Filters -->

          <div class="row g-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

            <?php if (empty($items)): ?>
                <div class="col-12 text-center">
                    <p>No hay items en la galería por el momento.</p>
                    <?php if (isset($error)): ?>
                        <p class="text-danger small">Error de conexión: <?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($items as $item): 
                    $filterClass = ($item['tipo'] == 'video') ? 'filter-video' : 'filter-image';
                    $imgUrl = '../odontomagic/uploads/' . $item['url']; 
                    $displayUrl = '../odontomagic/uploads/' . $item['url'];
                    
                    // Format Date
                    $date = new DateTime($item['created_at']);
                    $dateStr = $date->format('d de F a las H:i'); // Simple format, ideally use IntlDateFormatter for Spanish
                    // Custom HTML Description for Lightbox
                    $descHtml = "
                        <h4>" . htmlspecialchars($item['titulo']) . "</h4>
                        <!-- <div class='meta'><i class='bi bi-calendar-event'></i> " . $dateStr . "</div> -->
                        <p>" . htmlspecialchars($item['descripcion']) . "</p>
                    ";
                ?>
                <div class="col-lg-4 col-md-6 gallery-item isotope-item <?php echo $filterClass; ?>">
                  <div class="gallery-card">
                    <div class="gallery-img">
                      <?php if($item['tipo'] == 'video'): ?>
                           <video src="<?php echo $displayUrl; ?>" class="img-fluid" controls style="max-height: 300px; width: 100%; object-fit: cover;"></video>
                      <?php else: ?>
                           <!-- Image Clickable -->
                           <a href="<?php echo $displayUrl; ?>" class="glightbox" data-gallery="gallery-images" data-description="<?php echo htmlspecialchars($descHtml); ?>">
                               <img src="<?php echo $displayUrl; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($item['titulo']); ?>" loading="lazy" style="height: 300px; width: 100%; object-fit: cover;">
                           </a>
                      <?php endif; ?>
                      
                      <div class="gallery-overlay">
                        <div class="gallery-info">
                          <h4><?php echo htmlspecialchars($item['titulo']); ?></h4>
                          <p><?php echo htmlspecialchars($item['descripcion']); ?></p>
                          <?php if($item['tipo'] != 'video'): ?>
                              <a href="<?php echo $displayUrl; ?>" class="glightbox gallery-link"
                                 data-gallery="gallery-images"
                                 data-description="<?php echo htmlspecialchars($descHtml); ?>">
                                <i class="bi bi-plus-circle"></i>
                              </a>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div><!-- End Gallery Item -->
                <?php endforeach; ?>
            <?php endif; ?>

          </div><!-- End Gallery Container -->
        </div>

      </div>

    </section><!-- /Gallery Section -->

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>

</html>