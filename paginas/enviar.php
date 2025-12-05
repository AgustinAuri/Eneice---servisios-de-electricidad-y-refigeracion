<?php
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function redirect($q){ header("Location: /paginas/Contactanos.html?$q"); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('error=1');

$nombre = substr(trim($_POST['nombre'] ?? ''),0,200);
$email  = trim($_POST['email'] ?? '');
$telefono= substr(trim($_POST['telefono'] ?? ''),0,50);
$mensaje = trim($_POST['mensaje'] ?? '');

if (!$nombre || !$email || !$mensaje || !filter_var($email, FILTER_VALIDATE_EMAIL)) redirect('error=1');

if (preg_match("/[\r\n]/", $email) || preg_match("/[\r\n]/", $nombre)) redirect('error=1');

$mail = new PHPMailer(true);
try {
    // ============ MODIFICA ESTOS VALORES ============
    $smtpUser = '********';    // tu Gmail
    $smtpPass = '*********';  // pega aquí tu App Password
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $smtpPort;

    $mail->setFrom($smtpUser, 'Web ENEICE');
    $mail->addAddress('eneiceservicios@gmail.com'); // destinatario final
    $mail->addReplyTo($email, $nombre);

    $mail->isHTML(true);
    $mail->Subject = "Consulta web - {$nombre}";
    $mail->Body = "<p><strong>Nombre:</strong> {$nombre}</p>
                   <p><strong>Email:</strong> {$email}</p>
                   <p><strong>Teléfono:</strong> {$telefono}</p>
                   <p><strong>Mensaje:</strong><br>".nl2br(htmlspecialchars($mensaje))."</p>";
    $mail->AltBody = "Nombre: $nombre\nEmail: $email\nTelefono: $telefono\nMensaje:\n$mensaje";

    $mail->send();
    redirect('sent=1');
} catch (Exception $e) {
    error_log('PHPMailer Error: ' . $mail->ErrorInfo);
    error_log('Exception: ' . $e->getMessage());
    redirect('error=1');
}
?>