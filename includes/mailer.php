<?php
/**
 * includes/mailer.php
 * ─────────────────────────────────────────────────────────────
 * Provides sendMail() — a thin wrapper around PHPMailer.
 * Requires: composer require phpmailer/phpmailer
 * ─────────────────────────────────────────────────────────────
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/mail_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * sendMail(string $toEmail, string $toName, string $subject, string $htmlBody)
 *
 * Returns true on success, or a string error message on failure.
 */
function sendMail(string $toEmail, string $toName, string $subject, string $htmlBody): bool|string
{
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = MAIL_DEBUG;
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = MAIL_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = MAIL_PORT;
        $mail->CharSet = 'UTF-8';

        // Sender & recipient
        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '</p>', '</div>'], "\n", $htmlBody));

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('[Zakay Mailer] Failed to send to ' . $toEmail . ': ' . $mail->ErrorInfo);
        return $mail->ErrorInfo;
    }
}

/**
 * mailResetTemplate()
 * Returns the full HTML email body for password reset.
 */
function mailResetTemplate(string $resetLink, string $username): string
{
    $appName = APP_NAME;
    $year = date('Y');

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset your password</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:40px 16px;">
    <tr><td align="center">

      <!-- Card -->
      <table width="100%" style="max-width:520px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">

        <!-- Header -->
        <tr>
          <td style="background:#000000;padding:32px 40px;text-align:center;">
            <span style="font-size:28px;font-weight:900;letter-spacing:-.04em;color:#ffffff;">{$appName}</span>
          </td>
        </tr>

        <!-- Body -->
        <tr>
          <td style="padding:40px 40px 28px;">
            <p style="margin:0 0 8px;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#aaa;">Password Reset</p>
            <h1 style="margin:0 0 16px;font-size:24px;font-weight:800;letter-spacing:-.03em;color:#000;">Reset your password</h1>
            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#555;">
              Hi <strong>{$username}</strong>,<br>
              We received a request to reset the password for your {$appName} account.
              Click the button below to choose a new password. This link expires in <strong>15 minutes</strong>.
            </p>

            <!-- CTA button -->
            <table cellpadding="0" cellspacing="0" style="margin:0 0 28px;">
              <tr>
                <td style="background:#000000;border-radius:8px;padding:14px 32px;">
                  <a href="{$resetLink}"
                     style="display:inline-block;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;letter-spacing:-.01em;">
                    Reset Password &rarr;
                  </a>
                </td>
              </tr>
            </table>

            <!-- Fallback URL -->
            <p style="margin:0 0 8px;font-size:13px;color:#888;">Button not working? Paste this link into your browser:</p>
            <p style="margin:0 0 28px;font-size:12px;word-break:break-all;">
              <a href="{$resetLink}" style="color:#000;font-weight:600;">{$resetLink}</a>
            </p>

            <!-- Warning -->
            <div style="background:#f9f9f9;border:1px solid #e8e8e8;border-radius:8px;padding:14px 18px;">
              <p style="margin:0;font-size:13px;color:#888;line-height:1.6;">
                🔒 If you didn't request a password reset, you can safely ignore this email.
                Your password will remain unchanged.
              </p>
            </div>
          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td style="padding:20px 40px 28px;border-top:1px solid #f0f0f0;">
            <p style="margin:0;font-size:12px;color:#bbb;text-align:center;">
              &copy; {$year} {$appName}. All rights reserved.<br>
              This is an automated message — please do not reply.
            </p>
          </td>
        </tr>

      </table>
      <!-- /Card -->

    </td></tr>
  </table>
</body>
</html>
HTML;
}