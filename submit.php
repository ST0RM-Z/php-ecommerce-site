<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
if($_POST){
$name = $_POST['name'];
$email = $_POST['email'];
$subject=$_POST['subject'];
$msg=$_POST['msg'];

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

//Load Composer's autoloader
//require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

if (!getenv('SMTP_USER') || !getenv('SMTP_PASSWORD')) {
    error_log('Contact form: SMTP_USER / SMTP_PASSWORD are not set');
    echo 'Message could not be sent: email is not configured on this server.';
    return;
}

try {
    //Server settings
   // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = getenv('SMTP_USER');                     //SMTP username
    $mail->Password   = getenv('SMTP_PASSWORD');                               //SMTP password
    $mail->SMTPSecure = 'tls';            //Enable implicit TLS encryption
    $mail->Port       = (int) (getenv('SMTP_PORT') ?: 587);                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    // Sender and inbox come from the environment; nothing is hardcoded.
    $mail->setFrom(getenv('SMTP_FROM') ?: getenv('SMTP_USER'), getenv('SMTP_FROM_NAME') ?: 'Website');
    $mail->addAddress($email, $name);     //Confirmation copy to the visitor
    if (getenv('CONTACT_TO')) {
        $mail->addAddress(getenv('CONTACT_TO'));   //Site owner's inbox
    }
    $mail->addReplyTo($email, $name);

    //Attachments
   // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
   // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body    = 'We receive your message ' .$msg;
    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';

    header("Location: contacts.php");// the redirect URL will be here


} catch (Exception $e) {
   echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}