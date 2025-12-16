<?php
// Simple form handler for project deliverable (simulated)
// Saves submissions to data/submissions.csv and redirects to a thank-you page.

// Basic validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index_completo.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Very small validation
if (!$name || !$email || !$message) {
    // Redirect back with basic error (could be improved)
    header('Location: index_completo.html#contacto');
    exit;
}

$dir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$csvFile = $dir . DIRECTORY_SEPARATOR . 'submissions.csv';
$now = date('Y-m-d H:i:s');
$row = [ $now, $name, $email, $subject, str_replace(["\r", "\n"], [' ', ' '], $message) ];

$fp = fopen($csvFile, 'a');
if ($fp) {
    fputcsv($fp, $row);
    fclose($fp);
}

// Attempt to send an email notification. Supports two modes:
// 1) SMTP via PHPMailer (recommended) if composer and config are provided
// 2) fallback to PHP mail() if SMTP not configured

$mailSent = false;
$mailLog = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'email.log';

// Load optional config (create config.php from config.php.example)
if (file_exists(__DIR__ . DIRECTORY_SEPARATOR . 'config.php')) {
    include __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
}

// Try PHPMailer if composer autoload exists and SMTP config provided
if (file_exists(__DIR__ . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php') && !empty($GLOBALS['SMTP_HOST'] ?? '')) {
    try {
        require_once __DIR__ . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
        // Use PHPMailer
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        // Server settings
        $mail->isSMTP();
        $mail->Host = $GLOBALS['SMTP_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $GLOBALS['SMTP_USER'];
        $mail->Password = $GLOBALS['SMTP_PASS'];
        $mail->SMTPSecure = $GLOBALS['SMTP_SECURE'] ?? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $GLOBALS['SMTP_PORT'] ?? 587;

        // Recipients
        $from = $GLOBALS['MAIL_FROM'] ?? 'no-reply@example.local';
        $fromName = $GLOBALS['MAIL_FROM_NAME'] ?? 'CBTis 258';
        $mail->setFrom($from, $fromName);
        $mail->addAddress($GLOBALS['MAIL_TO'] ?? 'cbtis258.dir@dgeti.sems.gob.mx');
        $mail->addReplyTo($email, $name);

        // Content (message to admin)
        $mail->isHTML(false);
        $mail->Subject = $subject ?: 'Contacto sitio CBTIS 258';
        $mail->Body    = "Nombre: {$name}\nCorreo: {$email}\nAsunto: {$subject}\n\nMensaje:\n{$message}";

        $mail->send();
        $mailSent = true;
        file_put_contents($mailLog, date('c') . " - Email sent via SMTP to " . ($GLOBALS['MAIL_TO'] ?? 'cbtis258.dir@dgeti.sems.gob.mx') . "\n", FILE_APPEND);

        // Send confirmation to sender (using same SMTP connection)
        try {
            $confirm = clone $mail;
            $confirm->clearAllRecipients();
            $confirm->addAddress($email, $name);
            $confirm->Subject = 'Confirmación: hemos recibido tu mensaje';

            // Prefer HTML template if available
            $templatePath = __DIR__ . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'email_templates' . DIRECTORY_SEPARATOR . 'confirm.html';
            if (file_exists($templatePath)) {
                $tpl = file_get_contents($templatePath);
                $tpl = str_replace('{{name}}', htmlspecialchars($name, ENT_QUOTES, 'UTF-8'), $tpl);
                $tpl = str_replace('{{subject}}', htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'), $tpl);
                $confirm->isHTML(true);
                $confirm->Body = $tpl;
                // Plain text alternative
                $confirm->AltBody = "Hola {$name} - Hemos recibido tu mensaje con asunto: '{$subject}'. Nos pondremos en contacto contigo a la brevedad.";
            } else {
                $confirm->isHTML(false);
                $confirm->Body = "Hola {$name},\n\nHemos recibido tu mensaje con asunto: '{$subject}'.\nNos pondremos en contacto contigo a la brevedad.\n\nAtentamente,\nCBTis 258";
            }

            $confirm->send();
            file_put_contents($mailLog, date('c') . " - Confirmation email sent to sender ({$email}) via SMTP\n", FILE_APPEND);
        } catch (Exception $e) {
            file_put_contents($mailLog, date('c') . " - Confirmation email error: " . $e->getMessage() . "\n", FILE_APPEND);
        }
    } catch (Exception $e) {
        file_put_contents($mailLog, date('c') . " - PHPMailer error: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}

// Fallback to PHP mail() if not sent
if (!$mailSent) {
    $to = $GLOBALS['MAIL_TO'] ?? 'cbtis258.dir@dgeti.sems.gob.mx';
    $headers = 'From: ' . ($GLOBALS['MAIL_FROM'] ?? $email) . "\r\n" . 'Reply-To: ' . $email . "\r\n";
    $ok = @mail($to, $subject ?: 'Contacto sitio CBTIS 258', $message, $headers);
    file_put_contents($mailLog, date('c') . " - mail() result: " . ($ok ? 'OK' : 'FAIL') . "\n", FILE_APPEND);

    // Send confirmation to sender via mail() as fallback
    if ($ok) {
        $confirmSubj = 'Confirmación: hemos recibido tu mensaje';
            // Try HTML template for confirmation if available
            $templatePath = __DIR__ . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'email_templates' . DIRECTORY_SEPARATOR . 'confirm.html';
            if (file_exists($templatePath)) {
                $tpl = file_get_contents($templatePath);
                $tpl = str_replace('{{name}}', htmlspecialchars($name, ENT_QUOTES, 'UTF-8'), $tpl);
                $tpl = str_replace('{{subject}}', htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'), $tpl);
                $confirmBody = $tpl;
                $headersConfirm = 'MIME-Version: 1.0' . "\r\n";
                $headersConfirm .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
                $headersConfirm .= 'From: ' . ($GLOBALS['MAIL_FROM'] ?? $to) . "\r\n";
                $confirmOk = @mail($email, $confirmSubj, $confirmBody, $headersConfirm);
            } else {
                $confirmBody = "Hola {$name},\n\nHemos recibido tu mensaje con asunto: '{$subject}'.\nNos pondremos en contacto contigo a la brevedad.\n\nAtentamente,\nCBTis 258";
                $confirmOk = @mail($email, $confirmSubj, $confirmBody, 'From: ' . ($GLOBALS['MAIL_FROM'] ?? $to) . "\r\n");
            }
            file_put_contents($mailLog, date('c') . " - confirmation mail() result: " . ($confirmOk ? 'OK' : 'FAIL') . "\n", FILE_APPEND);
    }
}

// Redirect to a thank-you page
header('Location: docs/form-success.html');
exit;
?>
