<?php
header('Content-Type: application/json');

$host = 'localhost';
$db = 'odontomagic';
$user = 'postgres';
$pass = '1n0v4d05';
$port = '5433';

$response = [
    'success' => false,
    'doctors' => []
];

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $stmt = $pdo->prepare("
        SELECT a.id_medico, b.nombre, b.paterno, b.materno, a.formacion, a.anios_experiencia, a.especialidad, a.path_fotografia
        FROM medico a 
        LEFT JOIN persona b ON a.id_persona = b.id_persona
        WHERE a.estado = 1 order by a.id_medico
    ");
    $stmt->execute();
    $response['doctors'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $response['success'] = true;

}
catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
