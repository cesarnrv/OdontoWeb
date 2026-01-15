<?php
header('Content-Type: application/manifest+json');
header('Cache-Control: no-store');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = $_SERVER['REQUEST_URI'] ?? '/index.php';

$startUrl = $scheme . "://" . $host . $path;


$queryString = $_SERVER['QUERY_STRING'] ?? '';
if ($queryString) {
    $startUrl .= '?' . $queryString;
}

// Por seguridad, si no hay nada, usar index.php
if (empty($startUrl) || $startUrl === '/') {
    $startUrl = '/index.php';
}

$manifest = [
    "name" => "Clinica OdontoMagic",
    "short_name" => "OdontoMagic",
    "start_url" => $startUrl,
    "display" => "standalone",
    "background_color" => "#22293B",
    "theme_color" => "#323232",
    "icons" => [
        [
            "src" => "favicon.ico",
            "sizes" => "64x64 32x32 24x24 16x16",
            "type" => "image/x-icon"
        ],
        [
            "src" => "icon-192x192.png",
            "sizes" => "192x192",
            "type" => "image/png"
        ],
        [
            "src" => "icon-512x512.png",
            "sizes" => "512x512",
            "type" => "image/png"
        ]
    ]
];

echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
