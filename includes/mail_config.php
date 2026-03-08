<?php
/**
 * includes/mail_config.php
 * ─────────────────────────────────────────────────────────────
 * Centralised PHPMailer settings for Zakay.
 *
 * INSTALLATION:
 *   1. In your project root run:  composer require phpmailer/phpmailer
 *      (This creates vendor/ and autoload.php)
 *
 *   2. Fill in your SMTP credentials below.
 *      Recommended free options:
 *        • Gmail  — use an App Password (requires 2FA enabled)
 *        • Brevo / Mailtrap (great for local testing)
 *
 * ─────────────────────────────────────────────────────────────
 */

// ── APP / SITE ───────────────────────────────────────────────
define('MAIL_FROM_ADDRESS', 'no-reply@zakay.com');   // Sender address
define('MAIL_FROM_NAME', 'Zakay');                // Sender display name
define('APP_NAME', 'Zakay');
define('APP_URL', 'http://localhost/Rental_Management_System'); // NO trailing slash

// ── SMTP CREDENTIALS ─────────────────────────────────────────
define('MAIL_HOST', 'smtp.gmail.com');   // smtp.gmail.com | smtp.mailtrap.io | smtp-relay.brevo.com
define('MAIL_PORT', 587);                // 587 = STARTTLS  |  465 = SSL/TLS
define('MAIL_ENCRYPTION', 'tls');              // 'tls' or 'ssl'
define('MAIL_USERNAME', 'jevotilla@gmail.com');     // Your SMTP login
define('MAIL_PASSWORD', 'fdke beuq vljo naoa');   // App Password (NOT your Gmail login password)

// ── DEBUG (set to 0 in production) ───────────────────────────
// 0 = off | 1 = client messages | 2 = client+server | 4 = verbose
define('MAIL_DEBUG', 0);