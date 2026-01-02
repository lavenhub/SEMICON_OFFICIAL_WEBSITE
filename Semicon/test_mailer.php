<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* include PHPMailer */
require 'includes/phpmailer/PHPMailer.php';
require 'includes/phpmailer/SMTP.php';
require 'includes/phpmailer/Exception.php';

$mail = new PHPMailer(true);

try {
    // enable debug (IMPORTANT for testing)
    $mail->SMTPDebug = 2;          // remove after success
    $mail->Debugoutput = 'html';

    // SMTP config
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'semicondtu@gmail.com';      // YOUR GMAIL
    $mail->Password = 'nlrg ejdl vrfc doje';         // GMAIL APP PASSWORD
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // email details
    $mail->setFrom('semicondtu@gmail.com', 'Semicon Society');
    $mail->addAddress('shivay3115@gmail.com', 'Test User');

    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test Mail';
    $mail->Body = '
        <h2>PHPMailer Test Successful ✅</h2>
        <p>If you received this mail, SMTP is working correctly.</p>
    ';

    $mail->send();
    echo "<h3 style='color:green;'>Mail sent successfully!</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red;'>Mailer Error:</h3> " . $mail->ErrorInfo;
}
