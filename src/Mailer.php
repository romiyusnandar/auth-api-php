<?php

declare(strict_types=1);

namespace App;

use PHPMailer;

final class Mailer
{
    public static function sendWelcomeEmail(string $toEmail, string $username): bool
    {
        $mail = new PHPMailer();
        $mail->isMail();
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('no-reply@secure-file-portal.test', 'Secure File Portal');
        $mail->addAddress($toEmail, $username);
        $mail->Subject = 'Selamat datang di Secure File Portal';
        $mail->Body = "Halo {$username},\n\nAkun Anda berhasil dibuat. Selamat menggunakan Secure File Portal.";

        return $mail->send();
    }
}
