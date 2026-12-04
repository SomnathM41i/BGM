<?php require_once __DIR__ . '/includes/brand.php';

function sendSMTPMail($to, $subject, $htmlMessage)
{
    $host = 'ssl://smtp.hostinger.com';
    $port = 465;

    // SMTP login must be a REAL mailbox on Hostinger. Still the previous domain's mailbox:
    // TODO after creating a mailbox on the new domain (e.g. BRAND_SUPPORT_EMAIL), put its
    // address + password here.
    $username = 'support@' . 'shivrajmaratha.com';
    $password = 'aU2*BZ4l>';

    $from = $username;               // Hostinger requires From = authenticated mailbox
    $fromName = BRAND_NAME;

    $socket = fsockopen($host, $port, $errno, $errstr, 30);

    if (!$socket) {
        return [
            'success' => false,
            'error' => "Connection failed: $errstr ($errno)"
        ];
    }

    function smtpRead($socket)
    {
        $response = '';

        while ($line = fgets($socket, 515)) {
            $response .= $line;

            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        return $response;
    }

    function smtpCommand($socket, $command, $expected)
    {
        fwrite($socket, $command . "\r\n");

        $response = smtpRead($socket);

        if (strpos($response, $expected) !== 0) {
            throw new Exception($response);
        }

        return $response;
    }

    try {

        $response = smtpRead($socket);

        if (strpos($response, '220') !== 0) {
            throw new Exception($response);
        }

        smtpCommand($socket, "EHLO " . BRAND_DOMAIN . "", "250");

        smtpCommand(
            $socket,
            "AUTH LOGIN",
            "334"
        );

        smtpCommand(
            $socket,
            base64_encode($username),
            "334"
        );

        smtpCommand(
            $socket,
            base64_encode($password),
            "235"
        );

        smtpCommand(
            $socket,
            "MAIL FROM:<$from>",
            "250"
        );

        smtpCommand(
            $socket,
            "RCPT TO:<$to>",
            "250"
        );

        smtpCommand(
            $socket,
            "DATA",
            "354"
        );

        $headers  = "From: $fromName <$from>\r\n";
        $headers .= "To: <$to>\r\n";
        $headers .= "Subject: $subject\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Content-Transfer-Encoding: 8bit\r\n";

        $emailData = $headers . "\r\n" . $htmlMessage . "\r\n.";

        fwrite($socket, $emailData . "\r\n");

        $response = smtpRead($socket);

        if (strpos($response, '250') !== 0) {
            throw new Exception($response);
        }

        smtpCommand($socket, "QUIT", "221");

        fclose($socket);

        return [
            'success' => true,
            'error' => null
        ];

    } catch (Exception $e) {

        fclose($socket);

        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}