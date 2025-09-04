<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // تأكد من تحميل مكتبة PHPMailer
require 'config/config.php';   // تحميل إعدادات SMTP (مثل SMTP_USER و SMTP_PASS)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);

    try {
        // إعدادات SMTP لهوستنجر
        $mail->isSMTP();
        $mail->Host = 'smtp.hostinger.com';
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER; // بريد الشركة الرسمي من ملف config.php
        $mail->Password = SMTP_PASS; // كلمة المرور من ملف config.php
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // استخدام SMTPS مع بورت 465
        $mail->Port = 465;

        // إعدادات البريد
        $mail->setFrom(SMTP_USER, $_POST["name"]); // المرسل هو البريد الرسمي للموقع
        $mail->addReplyTo($_POST["email"], $_POST["name"]); // للرد على بريد المستخدم
        $mail->addAddress(SMTP_USER); // الرسالة تُرسل لبريد الشركة

        $mail->Subject = 'رسالة جديدة من موقعك';
        $mail->Body = "الاسم: " . $_POST["name"] . "\n"
            . "البريد الإلكتروني: " . $_POST["email"] . "\n\n"
            . "الرسالة:\n" . $_POST["message"];

        // إرسال البريد
        $mail->send();
        echo "تم إرسال الرسالة بنجاح!";
    } catch (Exception $e) {
        echo "حدث خطأ أثناء الإرسال: {$mail->ErrorInfo}";
    }
}
