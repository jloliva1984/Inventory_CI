<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require APPPATH . 'libraries/PHPMailer/src/Exception.php';
require APPPATH . 'libraries/PHPMailer/src/PHPMailer.php';
require APPPATH . 'libraries/PHPMailer/src/SMTP.php';

class My_PHPMailer
{
    public function send_mail($to, $subject, $message)
    {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
          //  $mail->SMTPDebug = 3; // Nivel de depuración
            $mail->Debugoutput = 'html';
            // $mail->Host = 'smtp.hostinger.com'; // Cambia según tu proveedor
            $mail->Host = 'smtp.titan.email'; // Cambia según tu proveedor
            $mail->SMTPAuth = true;
            $mail->Username = 'admin@ampprorentals.com'; // Tu correo SMTP
            // $mail->Username = 'admin@ampprorentals.com'; // Tu correo SMTP
            $mail->Password = 'Capecoral*2024'; // Contraseña SMTP
            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // O usa ENCRYPTION_STARTTLS para TLS
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // O usa ENCRYPTION_STARTTLS para TLS
            $mail->Port = 587; // Puerto SSL (465) o TLS (587)

            // Configuración del remitente y destinatario
            $mail->setFrom('admin@ampprorentals.com', 'LTLLC Septic Maintenance Tracker');
            $mail->addAddress($to); // Destinatario

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            return true; // Envío exitoso
        } catch (Exception $e) {
            return 'Error: ' . $mail->ErrorInfo;
        }
    }
}

