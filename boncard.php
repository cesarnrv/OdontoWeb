<?php
session_start();
require_once("../php/conexionmysql.php");

$stmt = $mysqli->prepare("
    SELECT  *, (select COUNT(x.idservicio) from servicio_catalogo x where x.estado_= 1 and x.idservicio = b.idcontrol_servicio) as cant_catalogo
    FROM persona a
    LEFT JOIN control_servicio b ON a.idpersona = b.idpersona
    WHERE a.estado_ is true and  b.estado_ is true and b.fecha_vencimiento >= CURDATE() and a.token = ?
");
$hasi = $_GET['i'];

$stmt->bind_param("s", $hasi);
$stmt->execute();
$result = $stmt->get_result();

$tarjetaEncontrada = false;
$cntresultados = $result->num_rows;
$datos['imagenFondo'] = "../assets/images/cards/nn.jpg";

// Verificar si hay resultados en la consulta
if ($result->num_rows > 0) {
    $tarjetaEncontrada = true;
    $row = $result->fetch_assoc();

    // Armar el nombre completo
    $datos['nombre'] = trim(
        ($row['honorifico'] ?? '') . ' ' .
            ($row['nombre'] ?? '') . ' ' .
            ($row['paterno'] ?? '') . ' ' .
            ($row['materno'] ?? '')
    );

    // Asignar campos
    $datos['plantilla']     = $row['plantilla']     ?? 1;
    $datos['color_base']    = $row['color_base']    ?? '#4DC88F';
    $datos['empresa']       = $row['empresa']       ?? '';
    $datos['cargo']         = $row['cargo']         ?? '';
    $datos['cargoCompleto'] = $row['detalle_cargo'] ?? '';
    $datos['telefono']      = $row['contacto1']     ?? '';
    $datos['telefono2']     = $row['contacto2']     ?? '';
    $datos['email']         = $row['correo']        ?? '';
    $datos['sitioWeb']      = $row['sitio_web']     ?? '';
    $datos['direccion']     = $row['direccion']     ?? '';
    $datos['latitud']       = $row['latitud']       ?? '';
    $datos['longitud']      = $row['longitud']      ?? '';
    $datos['tiktok']        = $row['tiktok']        ?? '';
    $datos['facebook']      = $row['facebook']      ?? '';
    $datos['cant_catalogo']      = $row['cant_catalogo']      ?? '';
    $datos['idcontrol_servicio']      = $row['idcontrol_servicio']      ?? '';
    $datos['ciudad']        = $row['ciudad']        ?? 'La Paz - Bolivia';

    // Imágenes
    if (!empty($row['path_fondo'])) {
        $datos['imagenFondo'] = "../assets/images/cards/" . $row['path_fondo'];
    }

    if (!empty($row['path_perfil'])) {
        $datos['fotoPerfil'] = "../assets/images/cards/" . $row['path_perfil'];
    }
}

$stmt->close();

function hexToRgb($hex)
{
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) == 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return [
        'r' => hexdec(substr($hex, 0, 2)),
        'g' => hexdec(substr($hex, 2, 2)),
        'b' => hexdec(substr($hex, 4, 2))
    ];
}

function rgbToHsl($r, $g, $b)
{
    $r /= 255;
    $g /= 255;
    $b /= 255;

    $max = max($r, $g, $b);
    $min = min($r, $g, $b);
    $l = ($max + $min) / 2;

    if ($max == $min) {
        $h = $s = 0;
    } else {
        $d = $max - $min;
        $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);

        switch ($max) {
            case $r:
                $h = (($g - $b) / $d + ($g < $b ? 6 : 0)) / 6;
                break;
            case $g:
                $h = (($b - $r) / $d + 2) / 6;
                break;
            case $b:
                $h = (($r - $g) / $d + 4) / 6;
                break;
        }
    }

    return ['h' => $h * 360, 's' => $s * 100, 'l' => $l * 100];
}

function hslToRgb($h, $s, $l)
{
    $h /= 360;
    $s /= 100;
    $l /= 100;

    if ($s == 0) {
        $r = $g = $b = $l;
    } else {
        $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
        $p = 2 * $l - $q;

        $r = hueToRgb($p, $q, $h + 1 / 3);
        $g = hueToRgb($p, $q, $h);
        $b = hueToRgb($p, $q, $h - 1 / 3);
    }

    return [
        'r' => round($r * 255),
        'g' => round($g * 255),
        'b' => round($b * 255)
    ];
}

function hueToRgb($p, $q, $t)
{
    if ($t < 0) $t += 1;
    if ($t > 1) $t -= 1;
    if ($t < 1 / 6) return $p + ($q - $p) * 6 * $t;
    if ($t < 1 / 2) return $q;
    if ($t < 2 / 3) return $p + ($q - $p) * (2 / 3 - $t) * 6;
    return $p;
}

function rgbToHex($r, $g, $b)
{
    return sprintf("#%02x%02x%02x", $r, $g, $b);
}

function adjustColor($hex, $lightness = 0, $saturation = 0)
{
    $rgb = hexToRgb($hex);
    $hsl = rgbToHsl($rgb['r'], $rgb['g'], $rgb['b']);

    $hsl['l'] = max(0, min(100, $hsl['l'] + $lightness));
    $hsl['s'] = max(0, min(100, $hsl['s'] + $saturation));

    $rgb = hslToRgb($hsl['h'], $hsl['s'], $hsl['l']);
    return rgbToHex($rgb['r'], $rgb['g'], $rgb['b']);
}

// Contar íconos visibles
$iconosVisibles = 0;
if (!empty($datos['telefono'])) $iconosVisibles++;
if (!empty($datos['email'])) $iconosVisibles++;
if (!empty($datos['sitioWeb'])) $iconosVisibles++;
if (!empty($datos['direccion']) && !empty($latitud) && !empty($longitud)) $iconosVisibles++;
if (!empty($datos['tiktok'])) $iconosVisibles++;
if (!empty($datos['facebook'])) $iconosVisibles++;
if (!empty($datos['facebook'])) $iconosVisibles++;
if (!empty($datos['cant_catalogo']) && $datos['cant_catalogo'] > 0) $iconosVisibles++;


// Determinar clase según cantidad      
/* $datos['gridClass']  = 'grid-2x2 ';      
if ($iconosVisibles == 2 or $iconosVisibles >= 4)   
    $datos['gridClass']  = 'grid-3x2'; */
// Generar paleta de colores basada en el color base    
$color_primary = $datos['color_base']; // Color principal   
$color_light = adjustColor($datos['color_base'], 15, 0); // Más claro   
$color_lighter = adjustColor($datos['color_base'], 25, 5); // Aún más claro 
$color_dark = adjustColor($datos['color_base'], -10, 5); // Más oscuro  
$color_darker = adjustColor($datos['color_base'], -20, 10); // Aún más oscuro   
$color_vibrant = adjustColor($datos['color_base'], 0, 15); // Más saturado    

extract($datos);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="../favicon.ico">

    <link rel="manifest" href="../manifest.php">
    <title>BOLIViA</title>
    <link rel="stylesheet" href="../assets/css/styleBonCard.css">

    <!-- <link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Estilos dinámicos basados en el color base -->
    <style>
        .contact-grid {
            display: flex;
            flex-wrap: wrap;
            /* permite varias filas */
            justify-content: center;
            /* centra horizontalmente */
            align-items: center;
            /* centra verticalmente */
            gap: 18px;
            margin: 1.5vh 0;
        }

        .contact-icon i {
            font-size: 3vh;
            color: <?php echo $color_primary; ?>;
            animation: pulseGlow 2s infinite;
        }

        .contact-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(255, 255, 255, 0.82);
            border-radius: 50%;
            width: 7vh;
            height: 7vh;
            text-decoration: none;
            transition: transform 0.3s ease, background 0.3s ease;
            animation: pulse 6s infinite ease-in-out;
        }

        .contact-icon i {
            font-size: 3vh;
            color: <?php echo $color_primary; ?>;
        }

        /* Efecto hover */
        .contact-icon:hover {
            transform: scale(1.15);
        }

        /* Palpitar con destello */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(<?php echo hexdec(substr($color_primary, 1, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 3, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 5, 2)); ?>, 0.6);
                /*  transform: scale(1); */
            }

            50% {
                box-shadow: 0 0 20px 5px rgba(<?php echo hexdec(substr($color_primary, 1, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 3, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 5, 2)); ?>, 0.4);
                /* transform: scale(1.08); */
            }

            100% {
                box-shadow: 0 0 0 0 rgba(<?php echo hexdec(substr($color_primary, 1, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 3, 2)); ?>,
                        <?php echo hexdec(substr($color_primary, 5, 2)); ?>, 0);
                /* transform: scale(1); */
            }
        }

        /* Estilos dinámicos generados con PHP basados en color_base */
        .container::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            background: repeating-conic-gradient(from var(--a),
                    <?php echo $color_lighter; ?> 0%,
                    <?php echo $color_vibrant; ?> 10%,
                    transparent 10%,
                    transparent 80%,
                    <?php echo $color_light; ?> 100%);
            animation: animate 5.5s linear infinite;
        }

        form .inputBox input[type="button"] {
            background: <?php echo $color_primary; ?>;
            font-weight: 500;
            cursor: pointer;
        }

        form .inputBox input[type="button"]:hover {
            background: <?php echo  $color_dark; ?>;
        }

        .cargo-completo {
            font-size: 2vh;
            font-weight: 400;
            color: <?php echo $color_primary; ?>;
            margin: 0;
            line-height: 1.3;
            font-weight: 500;
        }

        .contact-item:hover {
            color: <?php echo $color_lighter; ?>;
        }

        /* Botón guardar contacto */
        .save-contact-btn {
            width: 100%;
            padding: 2.8vh;
            margin-top: auto;
            background: linear-gradient(135deg, <?php echo $color_lighter; ?> 0%, <?php echo $color_primary; ?> 100%);
            border: none;
            border-radius: 5vh;
            color: #1a1a1a;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px <?php echo $color_primary; ?>66;
        }

        .save-contact-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px <?php echo $color_primary; ?>80;
            background: linear-gradient(135deg, <?php echo $color_primary; ?> 0%, <?php echo $color_dark; ?> 100%);
        }

        .save-contact-btn:active {
            transform: translateY(0);
            box-shadow: 0 5px 15px <?php echo $color_primary; ?>4D;
        }

        /* Estilos para botones flotantes (plantilla 3) */
        .floating-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 2vh 0;
        }

        .floating-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            width: 50px;
            height: 50px;
            text-decoration: none;
            color: <?php echo $color_primary; ?>;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border-left: 5px solid #4CAF50;
        }

        .floating-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            background: <?php echo $color_light; ?>;
        }

        .floating-btn i {
            font-size: 2.5vh;
        }

        /* Estilos para botones rotables (plantilla 5) */
        .rotatable-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            width: 50px;
            height: 50px;
            text-decoration: none;
            color: <?php echo $color_primary; ?>;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            border-left: 5px solid #4CAF50;
            animation: rotate 2s linear infinite;
        }

        .rotatable-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            background: <?php echo $color_light; ?>;
        }

        .rotatable-btn i {
            font-size: 2.5vh;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Estilos para botones rombo (plantilla 4) */
        .rhombus-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px 5mm;
            margin: 4px 0;
        }

        .rhombus-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 117px;
            height: 30px;
            text-decoration: none;
            color: <?php echo $color_primary; ?>;
            font-weight: 700;
            font-size: 12px;
            border-radius: 15px;
            border: none;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 10px <?php echo $color_primary; ?>66;
            /* box-shadow: 0 0 6px #00CC00, 0 4px 15px rgba(0, 0, 0, 0.2); */

            transition: all 0.3s ease;
        }

        .rhombus-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 10px <?php echo $color_primary; ?>66;
            /* box-shadow: 0 0 10px #00CC00, 0 6px 20px rgba(0, 0, 0, 0.3); */
            /* background: <?php echo $color_light; ?>; */
        }

        <?php if (!$tarjetaEncontrada): ?>

        /* Estilos para el caso de tarjeta no encontrada */
        .container.not-found::before {
            background: repeating-conic-gradient(from var(--a), #ff4444 0%, #cc0000 10%, transparent 10%, transparent 80%, #ff0000 100%) !important;
        }



        .error-message {
            text-align: center;
            color: #ffffff;
            font-size: 3.5vh;
            font-weight: 700;
            padding: 4vh 3vh;
            line-height: 1.6;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
        }

        .error-icon {
            font-size: 80px;
            margin-bottom: 20px;
            color: #ff4444;
        }

        <?php endif; ?>
    </style>
</head>

<body>
    <div class="container <?php echo !$tarjetaEncontrada ? 'not-found' : ''; ?>">
        <?php if ($tarjetaEncontrada) {
            echo generarPlantilla($datos);
        } else {

            echo '<form id="signinForm" style="background-image: url(' . $datos['imagenFondo'] . ');">
                <div class="info-section" style="justify-content: center; align-items: center; text-align: center; margin-top:30% !important;">
                    <div class="error-icon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <div class="error-message">
                        TARJETA NO ENCONTRADA<br>
                        POR FAVOR, ACTUALICE SU SERVICIO!<br>
                        <a href="https://wa.me/59178400889" style="color:#30a038;text-decoration: none;" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                            <span>
                                +591 78400889
                            </span>
                        </a>
                    </div>
                </div>
            </form>';
        }
        function generarPlantilla($datos)
        {
            // Extrae variables del array asociativo
            extract($datos);

            // Inicia el HTML
            $html = '<form id="signinForm" style="background-image: url(\'' . htmlspecialchars($imagenFondo) . '\');">';
            $html .= '<div class="info-section">';

            // Nombre
            $html .= '<h1 class="name">' . htmlspecialchars($nombre) . '</h1>';

            // Cargo y empresa
            $html .= '<div class="position-info">';
            $html .= '<p class="cargo-completo">' . htmlspecialchars($cargoCompleto) . '</p>';
            $html .= '<p class="empresa">' . htmlspecialchars($empresa) . '</p>';
            $html .= '</div>';


            // Información de contacto
            $html .= '<div class="contact-info">';

            switch ($plantilla) {
                case '1': {
                        // Teléfono
                        if (!empty($telefono)) {
                            $html .= '<a href="https://wa.me/591' . $telefono . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-whatsapp"></i>';
                            $html .= '<span>+591 ' . htmlspecialchars($telefono) . '</span>';
                            $html .= '</a>';
                        }

                        // Email
                        if (!empty($email)) {
                            $html .= '<a href="mailto:' . htmlspecialchars($email) . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-envelope"></i>';
                            $html .= '<span>' . htmlspecialchars($email) . '</span>';
                            $html .= '</a>';
                        }

                        // Sitio web
                        if (!empty($sitioWeb)) {
                            $html .= '<a href="https://' . htmlspecialchars($sitioWeb) . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-globe"></i>';
                            $html .= '<span>' . htmlspecialchars($sitioWeb) . '</span>';
                            $html .= '</a>';
                        }

                        // Dirección (solo si existen coordenadas)
                        if (!empty($direccion) && !empty($latitud) && !empty($longitud)) {
                            $html .= '<a href="https://www.google.com/maps?q=' . $latitud . ',' . $longitud . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fa-solid fa-location-dot"></i>';
                            $html .= '<span>' . htmlspecialchars($direccion) . '<br>' . htmlspecialchars($ciudad) . '</span>';
                            $html .= '</a>';
                        }

                        // TikTok
                        if (!empty($tiktok)) {
                            $html .= '<a href="' . htmlspecialchars($tiktok) . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-tiktok"></i>';
                            $html .= '<span>TikTok</span>';
                            $html .= '</a>';
                        }

                        // Facebook
                        if (!empty($facebook)) {
                            $html .= '<a href="' . htmlspecialchars($facebook) . '" class="contact-item" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-facebook"></i>';
                            $html .= '<span>Facebook</span>';
                            $html .= '</a>';
                        }

                        // Botón
                        $html .= '</div>'; // contact-info

                    }

                    break;
                case '2': {
                        // Contenedor principal de los íconos
                        $html .= '<div class="contact-grid">';
                        // Teléfono (WhatsApp)
                        if (!empty($telefono)) {
                            $html .= '<a href="https://wa.me/591' . $telefono . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-whatsapp"></i>';
                            $html .= '</a>';
                        }

                        // Email
                        if (!empty($email)) {
                            $html .= '<a href="mailto:' . htmlspecialchars($email) . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-envelope"></i>';
                            $html .= '</a>';
                        }

                        // Sitio web
                        if (!empty($sitioWeb)) {
                            $html .= '<a href="https://' . htmlspecialchars($sitioWeb) . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-globe"></i>';
                            $html .= '</a>';
                        }

                        // Dirección (si existen coordenadas)
                        if (!empty($direccion) && !empty($latitud) && !empty($longitud)) {
                            $html .= '<a href="https://www.google.com/maps?q=' . $latitud . ',' . $longitud . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fa-solid fa-location-dot"></i>';
                            $html .= '</a>';
                        }

                        // TikTok
                        if (!empty($tiktok)) {
                            $html .= '<a href="' . htmlspecialchars($tiktok) . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-tiktok"></i>';
                            $html .= '</a>';
                        }

                        // Facebook
                        if (!empty($facebook)) {
                            $html .= '<a href="' . htmlspecialchars($facebook) . '" class="contact-icon" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-facebook"></i>';
                            $html .= '</a>';
                        }
                        // Ctalogo
                        if (!empty($cant_catalogo) && $cant_catalogo > 0) {
                            $html .= '<a onclick="abrirCatalogo(' . $idcontrol_servicio . ')" class="contact-icon"   rel="noopener">';
                            $html .= '<i class="fa fa-shopping-cart" aria-hidden="true"></i>';
                            $html .= '</a>';
                        }

                        $html .= '</div>'; // contact-grid
                    }
                    break;
                case '3': {
                        // Botones flotantes
                        $html .= '<div class="floating-buttons">';

                        // Teléfono (WhatsApp)
                        if (!empty($telefono)) {
                            $html .= '<a href="https://wa.me/591' . $telefono . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-whatsapp"></i>';
                            $html .= '</a>';
                        }

                        // Email
                        if (!empty($email)) {
                            $html .= '<a href="mailto:' . htmlspecialchars($email) . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-envelope"></i>';
                            $html .= '</a>';
                        }

                        // Sitio web
                        if (!empty($sitioWeb)) {
                            $html .= '<a href="https://' . htmlspecialchars($sitioWeb) . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-globe"></i>';
                            $html .= '</a>';
                        }

                        // Dirección (si existen coordenadas)
                        if (!empty($direccion) && !empty($latitud) && !empty($longitud)) {
                            $html .= '<a href="https://www.google.com/maps?q=' . $latitud . ',' . $longitud . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa-solid fa-location-dot"></i>';
                            $html .= '</a>';
                        }

                        // TikTok
                        if (!empty($tiktok)) {
                            $html .= '<a href="' . htmlspecialchars($tiktok) . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-tiktok"></i>';
                            $html .= '</a>';
                        }

                        // Facebook
                        if (!empty($facebook)) {
                            $html .= '<a href="' . htmlspecialchars($facebook) . '" class="floating-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-facebook"></i>';
                            $html .= '</a>';
                        }

                        // Catálogo
                        if (!empty($cant_catalogo) && $cant_catalogo > 0) {
                            $html .= '<a onclick="abrirCatalogo(' . $idcontrol_servicio . ')" class="floating-btn" rel="noopener">';
                            $html .= '<i class="fa fa-shopping-cart"></i>';
                            $html .= '</a>';
                        }

                        $html .= '</div>'; // floating-buttons
                    }
                    break;
                case '4': {
                        // Botones rombo
                        $html .= '<div class="rhombus-buttons">';

                        // Teléfono (WhatsApp)
                        if (!empty($telefono)) {
                            $html .= '<a href="https://wa.me/591' . $telefono . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'WhatsApp';
                            $html .= '</a>';
                        }

                        // Email
                        if (!empty($email)) {
                            $html .= '<a href="mailto:' . htmlspecialchars($email) . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'Email';
                            $html .= '</a>';
                        }

                        // Sitio web
                        if (!empty($sitioWeb)) {
                            $html .= '<a href="https://' . htmlspecialchars($sitioWeb) . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'Sitio Web';
                            $html .= '</a>';
                        }

                        // Dirección (si existen coordenadas)
                        if (!empty($direccion) && !empty($latitud) && !empty($longitud)) {
                            $html .= '<a href="https://www.google.com/maps?q=' . $latitud . ',' . $longitud . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'Dirección';
                            $html .= '</a>';
                        }

                        // TikTok
                        if (!empty($tiktok)) {
                            $html .= '<a href="' . htmlspecialchars($tiktok) . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'TikTok';
                            $html .= '</a>';
                        }

                        // Facebook
                        if (!empty($facebook)) {
                            $html .= '<a href="' . htmlspecialchars($facebook) . '" class="rhombus-btn" target="_blank" rel="noopener">';
                            $html .= 'Facebook';
                            $html .= '</a>';
                        }

                        // Catálogo
                        if (!empty($cant_catalogo) && $cant_catalogo > 0) {
                            $html .= '<a onclick="abrirCatalogo(' . $idcontrol_servicio . ')" class="rhombus-btn" rel="noopener">';
                            $html .= 'Catálogo';
                            $html .= '</a>';
                        }

                        $html .= '</div>'; // rhombus-buttons
                    }
                    break;
                case '5': {
                        // Botones rotables
                        $html .= '<div class="floating-buttons">';

                        // Teléfono (WhatsApp)
                        if (!empty($telefono)) {
                            $html .= '<a href="https://wa.me/591' . $telefono . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-whatsapp"></i>';
                            $html .= '</a>';
                        }

                        // Email
                        if (!empty($email)) {
                            $html .= '<a href="mailto:' . htmlspecialchars($email) . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-envelope"></i>';
                            $html .= '</a>';
                        }

                        // Sitio web
                        if (!empty($sitioWeb)) {
                            $html .= '<a href="https://' . htmlspecialchars($sitioWeb) . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa fa-globe"></i>';
                            $html .= '</a>';
                        }

                        // Dirección (si existen coordenadas)
                        if (!empty($direccion) && !empty($latitud) && !empty($longitud)) {
                            $html .= '<a href="https://www.google.com/maps?q=' . $latitud . ',' . $longitud . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fa-solid fa-location-dot"></i>';
                            $html .= '</a>';
                        }

                        // TikTok
                        if (!empty($tiktok)) {
                            $html .= '<a href="' . htmlspecialchars($tiktok) . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-tiktok"></i>';
                            $html .= '</a>';
                        }

                        // Facebook
                        if (!empty($facebook)) {
                            $html .= '<a href="' . htmlspecialchars($facebook) . '" class="rotatable-btn" target="_blank" rel="noopener">';
                            $html .= '<i class="fab fa-facebook"></i>';
                            $html .= '</a>';
                        }

                        // Catálogo
                        if (!empty($cant_catalogo) && $cant_catalogo > 0) {
                            $html .= '<a onclick="abrirCatalogo(' . $idcontrol_servicio . ')" class="rotatable-btn" rel="noopener">';
                            $html .= '<i class="fa fa-shopping-cart"></i>';
                            $html .= '</a>';
                        }

                        $html .= '</div>'; // floating-buttons
                    }
                    break;
                default:

                    break;
            }

            $html .= '<div class="inputBox">';
            $html .= '<input type="button" id="signin" value="Agregar contacto" >';
            $html .= '</div>';

            $html .= '</div>'; // info-section
            $html .= '</form>';

            // Devuelve el HTML final
            return $html;
        }

        ?>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="./catalogo-modal.js"></script>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            console.log("[v0] DOM cargado");

            // Esperar un pequeño delay para asegurar que el elemento existe
            setTimeout(function() {
                const signinBtn = document.getElementById('signin');
                console.log("[v0] Elemento signin encontrado:", signinBtn);

                if (signinBtn) {
                    console.log("[v0] Asignando event listener a guardarContacto");
                    signinBtn.addEventListener('click', function(event) {
                        console.log("[v0] Click detectado, llamando guardarContacto");
                        guardarContacto(event);
                    });
                } else {
                    console.error("[v0] ERROR: Elemento signin NO encontrado en el DOM");
                }
            }, 100);
        });

        const contactData = {
            nombre: "<?php echo addslashes($nombre); ?>",
            cargo: "<?php echo addslashes($cargo); ?>",
            cargoCompleto: "<?php echo addslashes($cargoCompleto); ?>",
            empresa: "<?php echo addslashes($empresa); ?>",
            telefono: "<?php echo $telefono; ?>",
            telefono2: "<?php echo $telefono2; ?>",
            email: "<?php echo addslashes($email); ?>",
            sitioWeb: "<?php echo addslashes($sitioWeb); ?>",
            direccion: "<?php echo addslashes($direccion); ?>",
            ciudad: "<?php echo addslashes($ciudad); ?>",
            fotoPerfil: "<?php echo addslashes($fotoPerfil); ?>"
        };

        function detectarSistemaOperativo() {
            const userAgent = navigator.userAgent || navigator.vendor || window.opera;

            if (/android/i.test(userAgent)) {
                return 'Android';
            }

            if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
                return 'iOS';
            }

            return 'Otro';
        }

        function mostrarInstruccionesAndroid() {
            const modal = document.createElement('div');
            modal.id = 'androidModal';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
                animation: fadeIn 0.3s ease;
            `;

            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: #d2d6d9ff;
                padding: 30px;
                border-radius: 15px;
                max-width: 90%;
                width: 400px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
                animation: slideUp 0.3s ease;
            `;

            modalContent.innerHTML = `
                <div style="text-align: center; ">
                    <i class="fas fa-download" style="font-size: 48px; color: #4CAF50; margin-bottom: 20px;"></i>
                    <h2 style="margin: 0 0 15px 0; color: #333; font-size: 22px;">¡Archivo Descargado!</h2>
                    <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                        Para agregar el contacto a tu teléfono:
                    </p>
                    <ol style="text-align: left; color: #666; line-height: 1.8; padding-left: 20px; margin-bottom: 25px;">
                        <li>Abre la carpeta de <strong>Descargas</strong></li>
                        <li>Toca el archivo <strong>${contactData.nombre.replace(/\s+/g, '_')}.vcf</strong></li>
                        <li>Selecciona la cuenta donde guardar el contacto</li>
                        <li>Presiona <strong>Guardar</strong></li>
                    </ol>
                    <button onclick="cerrarModal()" style="
                        background: linear-gradient(135deg, #1a323bff 0%, #1d2d3dff 100%);
                        color: white;
                        border: none;
                        padding: 12px 30px;
                        border-radius: 25px;
                        font-size: 16px;
                        cursor: pointer;
                        width: 100%;
                        font-weight: 600;
                        transition: transform 0.2s;
                    " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        Entendido
                    </button>
                </div>
            `;

            modal.appendChild(modalContent);
            document.body.appendChild(modal);

            // Agregar animaciones CSS
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                @keyframes slideUp {
                    from { transform: translateY(50px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }

        function cerrarModal() {
            const modal = document.getElementById('androidModal');
            if (modal) {
                modal.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => modal.remove(), 300);
            }
        }

        function convertirImagenABase64(url) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'Anonymous';
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0);
                    try {
                        const dataURL = canvas.toDataURL('image/jpeg', 0.8);
                        const base64 = dataURL.split(',')[1];
                        resolve(base64);
                    } catch (e) {
                        reject(e);
                    }
                };
                img.onerror = function() {
                    reject(new Error('No se pudo cargar la imagen'));
                };
                img.src = url;
            });
        }
        async function guardarContacto() {
            event.preventDefault();

            const nombrePartes = contactData.nombre.split(' ');
            let apellido = '';
            let nombre = '';

            if (nombrePartes.length > 1) {
                apellido = nombrePartes[nombrePartes.length - 1];
                nombre = nombrePartes.slice(0, -1).join(' ');
            } else {
                nombre = contactData.nombre;
            }
            let photoBase64 = '';
            try {
                photoBase64 = await convertirImagenABase64(contactData.fotoPerfil);
            } catch (error) {
                console.log('[v0] No se pudo cargar la foto de perfil:', error);
            }

            let vcard = `BEGIN:VCARD
VERSION:3.0
N;CHARSET=UTF-8:${apellido};${nombre};;;
FN;CHARSET=UTF-8:${contactData.nombre}`;

            if (photoBase64) {
                vcard += `
PHOTO;ENCODING=b;TYPE=JPEG:${photoBase64}`;
            }

            vcard += `
ORG;CHARSET=UTF-8:${contactData.empresa}
TITLE;CHARSET=UTF-8:${contactData.cargoCompleto}
TEL;TYPE=CELL:+591${contactData.telefono}`;

            if (contactData.telefono2) {
                vcard += `
TEL;TYPE=CELL:+591${contactData.telefono2}`;
            }

            vcard += `
EMAIL;TYPE=INTERNET:${contactData.email}
URL:${contactData.sitioWeb}
ADR;TYPE=WORK;CHARSET=UTF-8:;;${contactData.direccion};${contactData.ciudad};;;Bolivia
item1.URL:https://wa.me/591${contactData.telefono}
item1.X-ABLABEL:WhatsApp`;

            if (contactData.telefono2) {
                vcard += `
item2.URL:https://wa.me/591${contactData.telefono2}
item2.X-ABLABEL:WhatsApp 2`;
            }

            vcard += `
NOTE;CHARSET=UTF-8:${contactData.cargo} - ${contactData.empresa}
END:VCARD`;

            const blob = new Blob([vcard], {
                type: 'text/vcard;charset=utf-8'
            });

            const sistemaOperativo = detectarSistemaOperativo();
            const fileName = `${contactData.nombre.replace(/\s+/g, '_')}.vcf`;

            if (sistemaOperativo === 'Android' && navigator.share && navigator.canShare) {
                try {
                    const file = new File([blob], fileName, {
                        type: 'text/vcard'
                    });

                    if (navigator.canShare({
                            files: [file]
                        })) {
                        await navigator.share({
                            files: [file],
                            title: 'Guardar Contacto',
                            text: `Contacto de ${contactData.nombre}`
                        });
                        return;
                    }
                } catch (error) {
                    console.log('[v0] Web Share API no disponible o cancelada:', error);
                }
            }

            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);

            if (sistemaOperativo === 'Android') {
                setTimeout(() => {
                    mostrarInstruccionesAndroid();
                }, 500);
            }
        }
    </script>

</body>

</html>