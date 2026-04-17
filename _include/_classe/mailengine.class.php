<?php

/*storage of some propertys
$mail->SMTPAuth=true;
$mail->SMTPAutoTLS=false;
$mail->SMTPSecure=PHPMailer::ENCRYPTION_STARTTLS;

*/

//loading the mailing module
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
$vendorAutoload = null;
$searchDir = __DIR__;
for ($i = 0; $i < 6; $i++) {
	$candidate = $searchDir . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
	if (file_exists($candidate)) {
		$vendorAutoload = $candidate;
		break;
	}
	$searchDir = dirname($searchDir);
	if ($searchDir === dirname($searchDir)) break;
}
if ($vendorAutoload) {
	require_once $vendorAutoload;
} else {
	trigger_error('Composer autoload not found. Run `composer install` or `composer require phpmailer/phpmailer` in the project root (where composer.json should live).', E_USER_ERROR);
}
$mailPassword = __DIR__ . '/../../.settings/mail_password.php';
if (file_exists($mailPassword)) {
	require_once $mailPassword;
} else {
	trigger_error('Mail configuration file not found. Please create .settings/mail_password.php with your SMTP credentials.', E_USER_ERROR);
}

class mailengine {
    public $mail = null;
    
    public function __construct($dest, $hiddencarbone, $subject, $body) {
        // AJOUTEZ CETTE LIGNE pour importer les variables définies dans mail_password.php
        global $mail_host, $mail_port, $mail_user, $mail_password, $mail_from;

        $mail = new PHPMailer(true);
        $this->mail = $mail;
        
        // Maintenant ces variables ne seront plus vides
        $mail->isSMTP();
        $mail->Host = $mail_host; 
        $mail->Port = $mail_port;
        $mail->SMTPAuth = true;
        $mail->Username = $mail_user;
        $mail->Password = $mail_password;

        // Forcer le Hostname pour éviter les fuites de domaine non vérifié
        $mail->Hostname = 'resend.com';

        if (intval($mail_port) === 465) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }
        
        try {
            if(defined('STDIN')) $mail->SMTPDebug = SMTP::DEBUG_SERVER;

            // Utiliser onboarding@resend.dev tant que le domaine n'est pas vert sur Resend
            $from = "onboarding@resend.dev"; 
            $mail->setFrom($from, "l'administrateur de Prismalab");
            $mail->Sender = $from;

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->isHTML(true);
            $mail->addAddress($dest);
            // validate recipient email
            if (!filter_var($dest, FILTER_VALIDATE_EMAIL)) {
                $errFile = __DIR__ . '/../../.settings/mail_errors.log';
                $entry = date('c') . "\tInvalid recipient address: " . var_export($dest, true) . PHP_EOL;
                @file_put_contents($errFile, $entry, FILE_APPEND | LOCK_EX);
                throw new Exception('Invalid address: ' . $dest);
            }
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
            
        } catch(Exception $e) {
            $errFile = __DIR__ . '/../../.settings/mail_errors.log';
            $entry = date('c') . "\tException: " . $e->getMessage() . "\tErrorInfo: " . $mail->ErrorInfo . PHP_EOL;
            @file_put_contents($errFile, $entry, FILE_APPEND | LOCK_EX);
            echo 'Mail error: ' . $e->getMessage();
        }
    }
}