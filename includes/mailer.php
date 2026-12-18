<?php

declare(strict_types=1);

/**
 * Memeriksa apakah alamat email merupakan akun Gmail yang valid.
 */
function nara_is_gmail_address(string $email): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $atPos = strrpos($email, '@');
    if ($atPos === false) {
        return false;
    }

    $domain = strtolower(substr($email, $atPos + 1));
    return in_array($domain, ['gmail.com', 'googlemail.com'], true);
}

/**
 * Membaca respons multi-baris dari server SMTP.
 *
 * @param resource $socket
 * @return array{code: int, message: string}
 */
function nara_smtp_read_response($socket): array
{
    $message = '';
    $code = 0;

    while (!feof($socket)) {
        $line = fgets($socket, 1024);
        if ($line === false) {
            break;
        }
        $message .= $line;
        if (preg_match('/^(\d{3})([ -])/', $line, $matches)) {
            $code = (int) $matches[1];
            if ($matches[2] === ' ') {
                break;
            }
        } else {
            break;
        }
    }

    return ['code' => $code, 'message' => trim($message)];
}

/**
 * Mengirim satu perintah SMTP dan memvalidasi kode respons yang diharapkan.
 *
 * @param resource $socket
 * @param int[]    $expectedCodes
 */
function nara_smtp_command($socket, string $command, array $expectedCodes): array
{
    if ($command !== '') {
        fwrite($socket, $command . "\r\n");
    }

    $resp = nara_smtp_read_response($socket);
    if (!in_array($resp['code'], $expectedCodes, true)) {
        return [
            'ok'    => false,
            'error' => 'SMTP error (' . $resp['code'] . '): ' . $resp['message'],
        ];
    }

    return ['ok' => true, 'response' => $resp];
}

/**
 * Mengirim kode OTP verifikasi pendaftaran ke alamat Gmail asli via SMTP Gmail.
 *
 * @return array{ok: bool, error?: string}
 */
function nara_send_gmail_otp(string $toEmail, string $recipientName, string $otp): array
{
    if (!nara_is_gmail_address($toEmail)) {
        return ['ok' => false, 'error' => 'Alamat email harus menggunakan domain @gmail.com yang valid.'];
    }

    $configPath = __DIR__ . '/mail_config.php';
    $config = is_file($configPath) ? require $configPath : [];
    if (!is_array($config)) {
        $config = [];
    }

    $smtpHost   = trim((string) ($config['smtp_host'] ?? 'smtp.gmail.com'));
    $smtpPort   = (int) ($config['smtp_port'] ?? 465);
    $smtpSecure = strtolower(trim((string) ($config['smtp_secure'] ?? 'ssl')));
    $smtpUser   = trim((string) ($config['smtp_user'] ?? ''));
    $smtpPass   = str_replace(' ', '', trim((string) ($config['smtp_pass'] ?? '')));
    $fromName   = trim((string) ($config['from_name'] ?? 'NARA Learning'));

    $safeFromName = str_replace(["\r", "\n"], '', $fromName);
    $encodedFrom = '=?UTF-8?B?' . base64_encode($safeFromName) . '?=';
    $subject = 'Kode Verifikasi Akun NARA: ' . $otp;
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $safeRecipient = htmlspecialchars($recipientName !== '' ? $recipientName : 'Pengguna NARA', ENT_QUOTES, 'UTF-8');
    $safeOtp = htmlspecialchars($otp, ENT_QUOTES, 'UTF-8');

    $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#F4F8FD;font-family:Arial,Helvetica,sans-serif;color:#17324D;">
  <div style="max-width:480px;margin:0 auto;background:#FFFFFF;border-radius:16px;padding:28px;border:1px solid #D7E6F7;">
    <h2 style="margin:0 0 10px;color:#06529E;font-size:20px;">Verifikasi Pendaftaran NARA</h2>
    <p style="margin:0 0 16px;font-size:14px;line-height:1.6;">
      Halo <strong>{$safeRecipient}</strong>, masukkan kode verifikasi berikut untuk menyelesaikan pendaftaran akun NARA Anda:
    </p>
    <div style="margin:20px 0;padding:16px;background:#EEF6FF;border:1px dashed #60A5FA;border-radius:12px;text-align:center;">
      <span style="font-size:30px;font-weight:800;letter-spacing:8px;color:#06529E;">{$safeOtp}</span>
    </div>
    <p style="margin:0 0 10px;font-size:13px;color:#475569;line-height:1.5;">
      Kode ini berlaku selama <strong>10 menit</strong>. Demi keamanan, jangan bagikan kode ini kepada siapa pun.
    </p>
    <p style="margin:0;font-size:12px;color:#64748B;">
      Jika Anda tidak merasa melakukan pendaftaran di NARA, silakan abaikan email ini.
    </p>
  </div>
</body>
</html>
HTML;

    if ($smtpUser === '' || $smtpPass === '') {
        // Jika pengguna sudah mengonfigurasi sendmail di php.ini XAMPP, gunakan mail() bawaan.
        $sendmailPath = trim((string) ini_get('sendmail_path'));
        if ($sendmailPath !== '' && function_exists('mail')) {
            $fallbackHeaders = [
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'From: ' . $encodedFrom . ' <no-reply@localhost>',
            ];
            if (@mail($toEmail, $encodedSubject, $htmlBody, implode("\r\n", $fallbackHeaders))) {
                return ['ok' => true];
            }
        }

        return [
            'ok'    => false,
            'error' => 'Konfigurasi Gmail pengirim belum diisi di includes/mail_config.php (isi smtp_user dengan Gmail Anda dan smtp_pass dengan App Password Gmail 16 karakter).',
        ];
    }

    if (!extension_loaded('openssl')) {
        return [
            'ok'    => false,
            'error' => 'Ekstensi PHP OpenSSL belum aktif. Aktifkan extension=openssl pada php.ini XAMPP.',
        ];
    }

    $transport = ($smtpSecure === 'ssl') ? 'ssl://' . $smtpHost : 'tcp://' . $smtpHost;
    $context = stream_context_create([
        'ssl' => [
            'verify_peer'       => true,
            'verify_peer_name'  => true,
            'allow_self_signed' => false,
        ],
    ]);

    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client(
        $transport . ':' . $smtpPort,
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT,
        $context
    );

    if (!is_resource($socket)) {
        return [
            'ok'    => false,
            'error' => 'Tidak dapat terhubung ke server Gmail SMTP (' . $errstr . ').',
        ];
    }

    stream_set_timeout($socket, 15);

    try {
        $step = nara_smtp_command($socket, '', [220]);
        if (!$step['ok']) {
            return $step;
        }

        $hostOnly = explode(':', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'))[0];
        $ehloHost = preg_replace('/[^a-zA-Z0-9.-]/', '', $hostOnly) ?: 'localhost';
        $step = nara_smtp_command($socket, 'EHLO ' . $ehloHost, [250]);
        if (!$step['ok']) {
            return $step;
        }

        if ($smtpSecure === 'tls') {
            $step = nara_smtp_command($socket, 'STARTTLS', [220]);
            if (!$step['ok']) {
                return $step;
            }
            $cryptoMethod = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }
            if (!@stream_socket_enable_crypto($socket, true, $cryptoMethod)) {
                return ['ok' => false, 'error' => 'Gagal mengaktifkan koneksi TLS ke Gmail SMTP.'];
            }
            $step = nara_smtp_command($socket, 'EHLO ' . $ehloHost, [250]);
            if (!$step['ok']) {
                return $step;
            }
        }

        $step = nara_smtp_command($socket, 'AUTH LOGIN', [334]);
        if (!$step['ok']) {
            return $step;
        }

        $step = nara_smtp_command($socket, base64_encode($smtpUser), [334]);
        if (!$step['ok']) {
            return $step;
        }

        $step = nara_smtp_command($socket, base64_encode($smtpPass), [235]);
        if (!$step['ok']) {
            return [
                'ok'    => false,
                'error' => 'Autentikasi Gmail SMTP gagal. Pastikan smtp_user dan App Password Gmail 16 digit sudah benar.',
            ];
        }

        $step = nara_smtp_command($socket, 'MAIL FROM:<' . $smtpUser . '>', [250]);
        if (!$step['ok']) {
            return $step;
        }

        $step = nara_smtp_command($socket, 'RCPT TO:<' . $toEmail . '>', [250, 251]);
        if (!$step['ok']) {
            return $step;
        }

        $step = nara_smtp_command($socket, 'DATA', [354]);
        if (!$step['ok']) {
            return $step;
        }

        $headers = [
            'Date: ' . date('r'),
            'From: ' . $encodedFrom . ' <' . $smtpUser . '>',
            'To: <' . $toEmail . '>',
            'Subject: ' . $encodedSubject,
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];

        $bodyChunked = rtrim(chunk_split(base64_encode($htmlBody), 76, "\r\n"));
        $rawMessage = implode("\r\n", $headers) . "\r\n\r\n" . $bodyChunked . "\r\n.";

        $step = nara_smtp_command($socket, $rawMessage, [250]);
        if (!$step['ok']) {
            return $step;
        }

        @fwrite($socket, "QUIT\r\n");
        return ['ok' => true];
    } finally {
        @fclose($socket);
    }
}
