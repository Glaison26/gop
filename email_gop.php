<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// pego dados da configuração para envio de e-mail
include 'configuracoes_carrega.php';

//Load Composer's autoloader
require 'vendor/autoload.php';

//echo $c_email;
//die();

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $c_email_envio = $c_email_envio;
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = $c_host_email;                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = $c_email_envio;                     //SMTP username
    $mail->Password   = $c_senha_email;                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = $c_porta_email;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    //$mail->Port       = 587; 
    //Recipients
    $mail->setFrom($c_email_envio, 'GOP');
    //echo $c_email;
    //die;
    $mail->addAddress($c_email, 'GOP');     // endereco para onde será enviado
    // e-mail para cópia oculta
    if (!empty($c_email_copia))
        $mail->addBCC($c_email_copia, 'GOP');
   
    if (!empty($c_email_oficina))
        $mail->addCC($c_email_oficina, 'GOP');
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $c_assunto;
    $mail->Body    = $c_body;
    $mail->AltBody = strip_tags($c_body);
    $mail->Body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; font-size: 14px; }
                p { text-align: justify; line-height: 1.6; }
                h1 { font-size: 24px; margin-bottom: 15px; }
                h2 { font-size: 20px; margin-bottom: 10px; }
            </style>
        </head>
        <body>
            " . $c_body . "
        </body>
        </html>
    ";

    $mail->send();
    echo 'Message has been sent';
    // configuração para envio para manutenção
    if (!empty($c_email_manutencao)) {
        $mail->ClearAddresses();
        $mail->addAddress($c_email_manutencao, 'GOP');     // endereco da manutenção para onde será enviado
        $mail->send();
    }
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
