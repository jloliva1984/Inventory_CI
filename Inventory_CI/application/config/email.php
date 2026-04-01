<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp'; // Usar el protocolo SMTP
$config['smtp_host'] = 'smtp.hostinger.com'; // Servidor SMTP de Hostinger
// $config['smtp_user'] = 'manager@ampprorentals.com'; // Tu dirección de correo
$config['smtp_user'] = 'admin@gmail.com'; // Tu dirección de correo
$config['smtp_pass'] = 'Capecoral*2024'; // Contraseña de tu correo
// $config['smtp_port'] = 587; // Puerto SMTP (usa 465 si configuras SSL)
// $config['smtp_crypto'] = 'tls'; // Usa 'ssl' si estás en el puerto 465
$config['smtp_port'] = 465; // Puerto SMTP (usa 465 si configuras SSL)
$config['smtp_crypto'] = 'ssl'; // Usa 'ssl' si estás en el puerto 465
$config['mailtype'] = 'html'; // Formato del correo (html o text)
$config['charset']  = 'utf-8'; // Juego de caracteres
$config['newline']  = "\r\n"; // Salto de línea

?>