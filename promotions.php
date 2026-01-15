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
     // Fetch Active Promotions within correct date range
     $stmt = $pdo->query("SELECT * FROM promocion 
     WHERE estado = 1 ORDER BY fecha_fin DESC");
     $items = $stmt->fetchAll();
} catch (\PDOException $e) {
     $items = [];
     $error = $e->getMessage();
}

?>
<html lang="es">

<head>
  <title>Promociones - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
  <style>
    .promo-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        background: #fff;
    }
    .promo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .promo-img-wrapper {
        position: relative;
        overflow: hidden;
        height: 250px;
    }
    .promo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .discount-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #ef4444; /* Red for urgency */
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .promo-body {
        padding: 20px;
    }
    .promo-date {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .promo-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
    }
    .promo-desc {
        color: #475569;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }
    .promo-footer {
        border-top: 1px solid #f1f5f9;
        padding-top: 15px;
        text-align: center;
    }
    
    /* Custom Button Color */
    .btn-custom {
        background-color: #11a5c5;
        border-color: #11a5c5;
        color: white;
    }
    .btn-custom:hover {
        background-color: #0d8ca7; /* Slightly darker shade */
        border-color: #0d8ca7;
        color: white;
    }
  </style>
</head>

<body class="promotions-page">

  <?php
  $_SESSION['page'] = 'promociones';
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
            <li class="breadcrumb-item active current">Promociones</li> 
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Ofertas Especiales</h1>
        <p>Aprovecha nuestras promociones vigentes y cuida tu sonrisa al mejor precio.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Promotions Section -->
    <section id="promotions" class="promotions section">
      <div class="container" data-aos="fade-up">

        <div class="row g-4">
            <?php if (empty($items)): ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="bi bi-percent" style="font-size: 4rem; color: #cbd5e1;"></i>
                        <h3 class="mt-3 text-secondary">No hay promociones activas en este momento</h3>
                        <p class="text-muted">¡Vuelve pronto para ver nuevas ofertas!</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($items as $item): 
                    $imgUrl = $item['path_promocion'] ? '../odontomagic/uploads/' . $item['path_promocion'] : 'assets/img/default-promo.jpg';
                    $hasDiscount = ($item['descuento_porcentaje'] > 0 || $item['descuento_monto'] > 0);
                    $discountText = "";
                    if ($item['descuento_porcentaje'] > 0) {
                        $discountText = "-" . floatval($item['descuento_porcentaje']) . "%";
                    } elseif ($item['descuento_monto'] > 0) {
                        $discountText = "-" . floatval($item['descuento_monto']) . " Bs";
                    }
                    
                    $validUntil = new DateTime($item['fecha_fin']);
                    $today = new DateTime();
                    $daysLeft = $today->diff($validUntil)->days;
                ?>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                  <div class="promo-card">
                    <div class="promo-img-wrapper">
                        <img src="<?php echo $imgUrl; ?>" class="promo-img" alt="<?php echo htmlspecialchars($item['nombre_promocion']); ?>">
                        <?php if($discountText): ?>
                            <div class="discount-badge"><?php echo $discountText; ?> OFF</div>
                        <?php endif; ?>
                    </div>
                    <div class="promo-body">
                        <div class="promo-date">
                            <i class="bi bi-clock"></i> Vence el <?php echo $validUntil->format('d/m/Y'); ?> 
                            <?php if($daysLeft <= 5): ?>
                                <span class="text-danger fw-bold">(¡Últimos días!)</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="promo-title"><?php echo htmlspecialchars($item['nombre_promocion']); ?></h3>
                        <p class="promo-desc"><?php echo htmlspecialchars($item['descripcion']); ?></p>
                        
                        <div class="promo-footer">
                            <a onclick="enviarWhatsap('Hola, me interesa la promoción: <?php echo htmlspecialchars($item['nombre_promocion']); ?>')" class="btn btn-custom w-100" style="cursor: pointer;">
                                <i class="bi bi-whatsapp"></i> Consultar ahora
                            </a>
                        </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

      </div>
    </section>

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>
</html>
