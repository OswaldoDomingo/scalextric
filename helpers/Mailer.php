<?php
/**
 * /var/www/miguel/helpers/Mailer.php
 */
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mailer {
    public static function sendConfirmation(array $participant, array $race, string $participationNumber): bool {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;
            $mail->CharSet    = 'UTF-8';

            // Recipients
            $mail->setFrom(SMTP_FROM, APP_NAME);
            $mail->addAddress($participant['email'], $participant['name']);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Confirmación de inscripción - ' . $race['name'];

            $body = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;">';
            $body .= '<h1 style="color:#cc0000;">' . APP_NAME . '</h1>';
            $body .= '<h2>¡Inscripción confirmada!</h2>';
            $body .= '<p>Hola <strong>' . htmlspecialchars($participant['name']) . '</strong>,</p>';
            $body .= '<p>Tu inscripción para la carrera ha sido registrada correctamente.</p>';
            $body .= '<h3 style="color:#cc0000;">Detalles de la carrera:</h3>';
            $body .= '<ul>';
            $body .= '<li><strong>Carrera:</strong> ' . htmlspecialchars($race['name']) . '</li>';
            $body .= '<li><strong>Fecha:</strong> ' . htmlspecialchars($race['date']) . '</li>';
            $body .= '<li><strong>Hora de inicio:</strong> ' . htmlspecialchars($race['start_time']) . '</li>';
            $body .= '<li><strong>Ubicación:</strong> ' . htmlspecialchars($race['location']) . '</li>';
            $body .= '</ul>';
            $body .= '<h3 style="color:#cc0000;">Tus datos:</h3>';
            $body .= '<ul>';
            $body .= '<li><strong>Participante:</strong> ' . htmlspecialchars($participant['name']) . '</li>';
            $body .= '<li><strong>Coche:</strong> ' . htmlspecialchars($participant['car']) . '</li>';
            $body .= '<li><strong>Número de participación:</strong> <span style="font-size:24px;color:#cc0000;font-weight:bold;">' . htmlspecialchars($participationNumber) . '</span></li>';
            $body .= '</ul>';
            $body .= '<p style="color:#cc0000;font-weight:bold;">Sin este número no podrás participar en la carrera.</p>';
            $body .= '<p>¡Nos vemos en la pista!</p>';
            $body .= '</div>';

            $mail->Body = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo, 0, LOG_PATH . "/error.log");
            return false;
        }
    }
}