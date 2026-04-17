<?php
// SMTP settings for PHPMailer
// This file is gitignored. Fill with your SMTP credentials.

// For Resend (https://resend.com) SMTP usage:
// - Host: smtp.resend.com
// - Username: apikey
// - Password: <your Resend API key>
// - Port: 465 (SSL) or 587 (STARTTLS)

// Example using SSL on port 465:
$mail_host = 'smtp.resend.com';
$mail_port = 465; // use 465 for SSL, 587 for STARTTLS
$mail_user = 'resend';
$mail_password = 're_HZ34u9UJ_LEVWfsHqenHVZLqTxMkWnGye';
// From address to use for outgoing mail. Use a Resend-verified address, e.g. onboarding@resend.dev
$mail_from = 'onboarding@resend.dev';

// If you prefer STARTTLS (port 587) and PHPMailer ENCRYPTION_STARTTLS,
// set $mail_port = 587 and update mailengine.class.php to use
// PHPMailer::ENCRYPTION_STARTTLS instead of 'ssl' (see notes below).

?>