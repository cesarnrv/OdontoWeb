<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

if (!$_SESSION['usuario']) {
  header("Location: index.php");
  exit();
}

?>
<html lang="es">

<head>
  <title>Starter Page</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body>

  <?php
  $_SESSION['page'] = 'home';
  if ($_SESSION['usuario'] != '') {
    echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
  } else {
    echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
  }
  ?>

  <main class="main">
    <div class="page-title">

      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Categoria</a></li>
            <li class="breadcrumb-item active current">Starter Page</li>
          </ol>
        </nav>
      </div>
    </div>
    <section id="starter-section" class="starter-section section"> End Section Title -->

      <div class="container" data-aos="fade-up">
        <p>Use this page as a starter for your own custom pages.</p>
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