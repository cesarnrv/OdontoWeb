<?php
header('Content-Type: application/json');

$host = 'localhost';
$db = 'odontomagic';
$user = 'postgres';
$pass = '1n0v4d05';
$port = '5433';

$response = [
    'success' => false,
    'doctor' => null,
    'treatments' => [],
    'schedule' => []
];

try {
    if (!isset($_GET['id'])) {
        throw new Exception("ID de médico no proporcionado.");
    }

    $id_medico = $_GET['id'];

    $dsn = "pgsql:host=$host;port=$port;dbname=$db;";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 1. Get Doctor Details
    // "SELECT m.*, p.nombre, p.paterno, p.materno, p.ci, p.correo, p.numero_contacto 
    //  FROM medico m
    //  JOIN persona p ON m.id_persona = p.id_persona
    //  WHERE m.estado = 1"
    // AND filter by ID specific to this request
    $stmtDoctor = $pdo->prepare("
        SELECT m.*, p.nombre, p.paterno, p.materno, p.ci, p.correo, p.numero_contacto 
        FROM medico m
        JOIN persona p ON m.id_persona = p.id_persona
        WHERE m.estado = 1 AND m.id_medico = :id 
    ");
    $stmtDoctor->execute(['id' => $id_medico]);
    $doctor = $stmtDoctor->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        throw new Exception("Médico no encontrado.");
    }
    $response['doctor'] = $doctor;

    // 2. Get Treatments
    // "SELECT t.* FROM tratamiento t JOIN medico_tratamiento mt ON t.id_tratamiento = mt.id_tratamiento WHERE mt.id_medico = $1 AND mt.estado = 1 AND t.estado = 1"
    $stmtTreatments = $pdo->prepare("
        SELECT t.* 
        FROM tratamiento t 
        JOIN medico_tratamiento mt ON t.id_tratamiento = mt.id_tratamiento 
        WHERE mt.id_medico = :id AND mt.estado = 1 AND t.estado = 1
    ");
    $stmtTreatments->execute(['id' => $id_medico]);
    $response['treatments'] = $stmtTreatments->fetchAll(PDO::FETCH_ASSOC);

    // 3. Get Schedule
    // "SELECT * FROM medico_agenda WHERE id_medico = $1 AND estado = 1"
    $stmtSchedule = $pdo->prepare("SELECT dia, hora_inicio_atencion, hora_maxima_atencion  FROM medico_agenda WHERE id_medico = :id AND estado = 1");
    $stmtSchedule->execute(['id' => $id_medico]);
    $response['schedule'] = $stmtSchedule->fetchAll(PDO::FETCH_ASSOC);

    $response['success'] = true;

}
catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>