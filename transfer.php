<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '15056324';
$db_name = 'slip_db';

$redirect = 'index.php?status=error&msg=';

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senderEmail = filter_var($_POST['senderEmail'], FILTER_SANITIZE_EMAIL);
    $recipientEmail = filter_var($_POST['recipientEmail'], FILTER_SANITIZE_EMAIL);
    
    if (!filter_var($senderEmail, FILTER_VALIDATE_EMAIL) || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
        header("Location: " . $redirect . urlencode("Invalid email format."));
        exit;
    }

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['attachment']['tmp_name'];
        $fileName = $_FILES['attachment']['name'];
        
        try {
            $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
            $pdo->exec("USE `$db_name`");
            $pdo->exec("CREATE TABLE IF NOT EXISTS transfers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                sender_email VARCHAR(255) NOT NULL,
                recipient_email VARCHAR(255) NOT NULL,
                filename VARCHAR(255) NOT NULL,
                status ENUM('success', 'failed') NOT NULL DEFAULT 'success',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
        } catch(PDOException $e) {
        }

        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'deadlox0080@gmail.com';
                $mail->Password   = 'hmjpgjevphxerlun';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom($senderEmail, 'Project Slip');
                $mail->addAddress($recipientEmail);
                $mail->addReplyTo($senderEmail);

                $mail->addAttachment($fileTmpPath, $fileName);

                $mail->isHTML(false);
                $mail->Subject = 'Slip Transfer: ' . $fileName;
                $mail->Body    = "A file was sent to you via SlipFile | Suraj Gupta\n\nSender: $senderEmail\nFile: $fileName";

                $mail->send();
                
                if (isset($pdo)) {
                    $stmt = $pdo->prepare("INSERT INTO transfers (sender_email, recipient_email, filename, status) VALUES (?, ?, ?, 'success')");
                    $stmt->execute([$senderEmail, $recipientEmail, $fileName]);
                }
                
                header("Location: index.php?status=success");
                exit;
            } catch (Exception $e) {
                if (isset($pdo)) {
                    $stmt = $pdo->prepare("INSERT INTO transfers (sender_email, recipient_email, filename, status) VALUES (?, ?, ?, 'failed')");
                    $stmt->execute([$senderEmail, $recipientEmail, $fileName]);
                }
                header("Location: " . $redirect . urlencode("Mailer Error: " . $mail->ErrorInfo));
                exit;
            }
        } else {
            $boundary = md5(uniqid(time()));
            $headers = "From: " . $senderEmail . "\r\n";
            $headers .= "Reply-To: " . $senderEmail . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: multipart/mixed; boundary=\"" . $boundary . "\"\r\n";

            $body = "--" . $boundary . "\r\n";
            $body .= "Content-Type: text/plain; charset=ISO-8859-1\r\n";
            $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
            $body .= "A file was sent to you via SlipFile | Suraj Gupta\n\nSender: $senderEmail\nFile: $fileName\r\n\r\n";

            $fileContent = chunk_split(base64_encode(file_get_contents($fileTmpPath)));
            $body .= "--" . $boundary . "\r\n";
            $body .= "Content-Type: application/octet-stream; name=\"" . $fileName . "\"\r\n";
            $body .= "Content-Disposition: attachment; filename=\"" . $fileName . "\"\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= $fileContent . "\r\n\r\n";
            $body .= "--" . $boundary . "--";

            if (mail($recipientEmail, 'Slip Transfer: ' . $fileName, $body, $headers)) {
                if (isset($pdo)) {
                    $stmt = $pdo->prepare("INSERT INTO transfers (sender_email, recipient_email, filename, status) VALUES (?, ?, ?, 'success')");
                    $stmt->execute([$senderEmail, $recipientEmail, $fileName]);
                }
                header("Location: index.php?status=success");
            } else {
                if (isset($pdo)) {
                    $stmt = $pdo->prepare("INSERT INTO transfers (sender_email, recipient_email, filename, status) VALUES (?, ?, ?, 'failed')");
                    $stmt->execute([$senderEmail, $recipientEmail, $fileName]);
                }
                header("Location: " . $redirect . urlencode("Email send failed."));
            }
        }
    } else {
        header("Location: " . $redirect . urlencode("No file uploaded."));
    }
}
?>
