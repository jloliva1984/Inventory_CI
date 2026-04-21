<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Email (SMTP) Configuration
|--------------------------------------------------------------------------
| Fill in your SMTP credentials below.
| For Gmail use App Passwords (not your account password).
|
|   smtp_host => 'ssl://smtp.gmail.com'
|   smtp_port => 465
*/

$config['useragent']    = 'CodeIgniter';
$config['protocol']     = 'smtp';                    // 'mail' | 'sendmail' | 'smtp'
$config['smtp_host']    = 'ssl://smtp.gmail.com';    // <- change
$config['smtp_port']    = 465;                       // <- change (587 for TLS)
$config['smtp_user']    = 'your@email.com';          // <- change
$config['smtp_pass']    = 'your_app_password';       // <- change
$config['smtp_timeout'] = 10;
$config['mailtype']     = 'html';
$config['charset']      = 'utf-8';
$config['wordwrap']     = TRUE;
$config['newline']      = "\r\n";
$config['crlf']         = "\r\n";
