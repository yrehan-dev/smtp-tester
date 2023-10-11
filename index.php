<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// ====== SMTP CONFIG ======
$smtpHost = 'your-host.tld';
$smtpPort = 587;
$smtpUsername = 'your-email@your-domain.tld';
$smtpPassword = 'your-password';
$smtpSecure = PHPMailer::ENCRYPTION_STARTTLS; // atau PHPMailer::ENCRYPTION_SMTPS

// ====== EMAIL DATA ======
$fromEmail = 'noreply@example.net';
$fromName  = 'John Doe';
$toEmail   = 'recipient@example.com';
$toName    = 'Jane Doe';
$subject   = 'Email Test';
$message   = 'This is a test email sent via SMTP.';

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUsername;
    $mail->Password   = $smtpPassword;
    $mail->SMTPSecure = $smtpSecure;
    $mail->Port       = $smtpPort;

    // Recipients
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($toEmail, $toName);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = nl2br($message);
    $mail->AltBody = $message;

    $mail->send();
    echo "Email berhasil dikirim.";
} catch (Exception $e) {
    echo "Gagal kirim email. Error: {$mail->ErrorInfo}";
}