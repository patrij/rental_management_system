<?php
/**
 * CRUD/update.php
 * Handles two POST operations:
 *   1. 'changepd' — Password reset: generate token + send PHPMailer email
 *   2. 'update'   — Motorcycle unit update (admin only)
 */

require_once "../includes/session_helper.php";
require_once "../includes/db.php";
$con = dbConnect();

// ── BLOCK 1: PASSWORD RESET — send email via PHPMailer ──────
if (isset($_POST['changepd'])) {
    $email = trim($_POST['email'] ?? '');

    // Always redirect to the same page — never reveal if email exists (anti-enumeration)
    $safeRedirect = "../forgot_password.php?sent=1";

    $stmt = $con->prepare("SELECT id, username FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        header("Location: $safeRedirect");
        exit;
    }

    // Generate selector + verifier token
    $selector = bin2hex(random_bytes(8));   // 16-char URL-safe prefix
    $verifier = bin2hex(random_bytes(32));  // 64-char secret
    $tokenHash = password_hash($verifier, PASSWORD_DEFAULT);
    $expires = date('Y-m-d H:i:s', time() + 900); // 15 minutes

    // Clean up old unused tokens for this user first
    $con->prepare("DELETE FROM password_resets WHERE user_id = ?")->execute([$user['id']]);

    $con->prepare(
        "INSERT INTO password_resets (user_id, selector, token_hash, expires_at)
         VALUES (:user_id, :selector, :token_hash, :expires_at)"
    )->execute([
                ':user_id' => $user['id'],
                ':selector' => $selector,
                ':token_hash' => $tokenHash,
                ':expires_at' => $expires,
            ]);

    // Build reset link
    require_once "../includes/mail_config.php";
    $resetLink = APP_URL . "/reset.php?selector=" . urlencode($selector)
        . "&verifier=" . urlencode($verifier);

    // Send via PHPMailer
    require_once "../includes/mailer.php";

    $username = htmlspecialchars($user['username'] ?? 'User');
    $html = mailResetTemplate($resetLink, $username);
    $result = sendMail($email, $username, APP_NAME . ' — Reset your password', $html);

    if ($result !== true) {
        // Log the real error server-side; user still sees success page
        error_log('[Zakay] Reset email failed for ' . $email . ': ' . $result);
    }

    header("Location: $safeRedirect");
    exit;
}

// ── BLOCK 2: MOTORCYCLE UPDATE (Admin only) ──────────────────
if (isset($_POST['update'])) {
    checkAdminAccess();

    $id = isset($_POST['motor_id']) ? (int) $_POST['motor_id'] : 0;

    if ($id <= 0) {
        die("Error: No valid ID provided for the update.");
    }

    $fields = [
        'status' => $_POST['status'] ?? '',
        'name' => $_POST['name'] ?? '',
        'price' => $_POST['price'] ?? '',
        'fuel' => $_POST['fuel'] ?? '',
        'type' => $_POST['type'] ?? '',
        'color' => $_POST['color'] ?? '',
    ];

    $updates = [];
    $params = [':id' => $id];

    foreach ($fields as $column => $value) {
        $trimmed = trim($value);
        if ($trimmed !== '') {
            $updates[] = "$column = :$column";
            $params[":$column"] = $trimmed;
        }
    }

    if (empty($updates)) {
        header("Location: ../admin_dashboard.php?msg=no_changes");
        exit();
    }

    try {
        $sql = "UPDATE motorcycle SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $con->prepare($sql);
        $stmt->execute($params);

        header("Location: ../admin_dashboard.php?tab=fleet&msg=Vehicle+updated");
        exit();
    } catch (PDOException $e) {
        error_log("Update Error: " . $e->getMessage());
        die("Database Error. Please try again.");
    }
}

// Fallback — direct access without POST
header("Location: ../admin_dashboard.php");
exit();