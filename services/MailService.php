<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../vendor/autoload.php";

class MailService {

    private function baseMailer() {

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['EMAIL_USER'];
        $mail->Password   = $_ENV['EMAIL_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = (int) $_ENV['EMAIL_PORT'];

        $mail->setFrom($_ENV['EMAIL_USER'], "Zoey Semiconductors Careers");
        $mail->addAddress($_ENV['EMAIL_USER']);

        return $mail;
    }

    public function sendApplicationEmail($jobId, $applicantEmail, $jobDescription, $file) {

        $mail = $this->baseMailer();

        $mailBody = "Email: {$applicantEmail}\n\nJob description:\n{$jobDescription}";

        $mail->Subject = $jobId;
        $mail->Body    = $mailBody;

        $mail->addStringAttachment(
            file_get_contents($file['tmp_name']),
            $file['name']
        );

        $mail->send();
    }

    public function sendTrackEmail($applicantEmail) {

        $mail = $this->baseMailer();

        $mailBody = "Email: {$applicantEmail}";

        $mail->Subject = "track";
        $mail->Body    = $mailBody;

        $mail->send();
    }
}