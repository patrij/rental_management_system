<?php
/**
 * login_process.php (root)
 * Handles Login and Sign-Up from sign_in.php and sign_up.php.
 * Uses includes/db.php (the canonical PDO helper).
 */
require_once "includes/session_helper.php";
require_once "includes/db.php";
$pdo = dbConnect();

// =============================
// SIGN UP
// =============================
if (isset($_POST["signup"])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $username = htmlspecialchars(trim($_POST["name"] ?? ""), ENT_QUOTES, 'UTF-8');
    $email    = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST["password"] ?? "");

    if (empty($username) || empty($email) || empty($password)) {
        die("All fields are required. <a href='sign_up.php'>Go Back</a>");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format. <a href='sign_up.php'>Go Back</a>");
    }

    if (strlen($password) < 8) {
        die("Password must be at least 8 characters. <a href='sign_up.php'>Go Back</a>");
    }

    // Check duplicates
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    if ($stmt->fetch()) {
        die("Username already taken. <a href='sign_up.php'>Try another</a>");
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        die("Email already registered. <a href='sign_in.php'>Please login</a>");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = "client";

    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)"
    );
    $stmt->execute([
        ':username' => $username,
        ':email'    => $email,
        ':password' => $hashedPassword,
        ':role'     => $role,
    ]);

    $new_user_id = $pdo->lastInsertId();
    session_regenerate_id(true);
    $_SESSION["user_id"]  = $new_user_id;
    $_SESSION["username"] = $username;
    $_SESSION["email"]    = $email;
    $_SESSION["role"]     = $role;

    header("Location: user_dashboard.php?success=account_created");
    exit();
}

// =============================
// LOGIN
// =============================
if (isset($_POST["login"])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $email    = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST["password"] ?? "");

    if (empty($email) || empty($password)) {
        die("Email and password are required. <a href='sign_in.php'>Go Back</a>");
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"]  = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["email"]    = $user["email"];
        $_SESSION["role"]     = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } elseif ($user["role"] === "client") {
            header("Location: user_dashboard.php");
        } else {
            header("Location: sign_in.php");
        }
        exit();
    } else {
        echo "Invalid credentials. <a href='sign_in.php'>Try Again</a>";
    }
}
