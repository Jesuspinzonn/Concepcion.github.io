<?php
function redirect_with($msg) {
  $msg_enc = urlencode($msg);
  header("Location: html/contact.html?status={$msg_enc}");
  exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect_with('Acceso inválido.'); }
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
if (strlen($name) < 2) redirect_with('Nombre inválido.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) redirect_with('Correo inválido.');
if (strlen($subject) < 3) redirect_with('Asunto inválido.');
if (strlen($message) < 10) redirect_with('Mensaje inválido.');
$timestamp = date('Y-m-d H:i:s');
$line = "$timestamp | $name | $email | $subject | $message\n";
$dataDir = __DIR__ . '/data';
$file = $dataDir . '/contacts.txt';
if (!is_dir($dataDir)) { mkdir($dataDir, 0755, true); }
if (file_put_contents($file, $line, FILE_APPEND | LOCK_EX) === false) {
  redirect_with('Error al guardar datos.');
}
redirect_with('Gracias, tu mensaje fue enviado correctamente.');
?>
