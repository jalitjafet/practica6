<?php
// guardar_respuestas.php
require_once __DIR__ . '/conexion.php';

// Validación básica de método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Método no permitido';
  exit;
}

// Sanitizar/recoger datos
function getPost($key) {
  return isset($_POST[$key]) ? trim((string)$_POST[$key]) : '';
}

$nombre = getPost('nombre');
$email  = getPost('email');
$p1 = getPost('p1');
$p2 = getPost('p2');
$p3 = getPost('p3');
$p4 = getPost('p4');

if ($nombre === '' || $email === '' || $p1 === '' || $p2 === '' || $p3 === '' || $p4 === '') {
  http_response_code(400);
  echo 'Faltan campos obligatorios';
  exit;
}

// Capturar metadata
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

$sql = "INSERT INTO respuestas_pandas (nombre, email, p1, p2, p3, p4, ip, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
  http_response_code(500);
  echo 'Error en la base de datos (prepare)';
  exit;
}

$stmt->bind_param('ssssssss', $nombre, $email, $p1, $p2, $p3, $p4, $ip, $ua);

if ($stmt->execute()) {
  // Redirigir a una página de gracias (o mostrar un mensaje)
  header('Location: gracias.html');
  exit;
} else {
  http_response_code(500);
  echo 'Error al guardar tus respuestas. Intenta nuevamente.';
}

$stmt->close();
$conn->close();