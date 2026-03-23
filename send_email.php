<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

if(!function_exists('sendViolationMail')){

function sendViolationMail($student_name,$roll,$count){

$mail = new PHPMailer(true);

try{

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = '22155cme055@gmail.com';
$mail->Password = 'xkgbmknlbkmzvmbe
';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('22155cme055@gmail.com','Dress Code System');

$mail->addAddress('22155cme055@gmail.com');

$mail->Subject = "Frequent Dress Code Violator";

$mail->Body = "
Student Name: $student_name
Roll No: $roll
Total Violations: $count

This student has crossed the violation limit.
";

$mail->send();

}catch(Exception $e){

echo "Mailer Error: ".$mail->ErrorInfo;

}

}

}