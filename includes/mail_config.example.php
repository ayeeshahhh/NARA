<?php

declare(strict_types=1);

/**
 * Template konfigurasi pengiriman email verifikasi via Gmail SMTP (smtp.gmail.com).
 *
 * Salin file ini menjadi `includes/mail_config.php`, lalu isi `smtp_user` dengan
 * alamat Gmail pengirim dan `smtp_pass` dengan App Password 16 karakter dari Google Account
 * (Google Account -> Security -> 2-Step Verification -> App passwords),
 * atau atur environment variable NARA_SMTP_USER dan NARA_SMTP_PASS.
 */
return [
    'smtp_host'   => getenv('NARA_SMTP_HOST') ?: 'smtp.gmail.com',
    'smtp_port'   => (int) (getenv('NARA_SMTP_PORT') ?: 465),
    'smtp_secure' => getenv('NARA_SMTP_SECURE') ?: 'ssl', // 'ssl' (port 465) atau 'tls' (port 587)
    'smtp_user'   => getenv('NARA_SMTP_USER') ?: '',
    'smtp_pass'   => getenv('NARA_SMTP_PASS') ?: '',
    'from_name'   => getenv('NARA_SMTP_FROM_NAME') ?: 'NARA Learning',
];
