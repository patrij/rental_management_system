<?php
require_once "../includes/session_helper.php";
require_once "../includes/db.php";
$con = dbConnect();

if (isset($_POST["signup"])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    // 1. Sanitize and Validate
    $username = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        die("Please fill out all fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Check duplicates
    $stmt = $con->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute([':username' => $username, ':email' => $email]);
    if ($stmt->fetch()) {
        die("Username or Email already taken. <a href='../sign_up.php'>Go Back</a>");
    }

    // 2. Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = 'client';

    try {
        // 3. Prepare and Execute
        $sql = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)";
        $stmt = $con->prepare($sql);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);

        header("Location: ../sign_in.php?success=accountcreated");
        exit;

    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        die("Database error occurred.");
    }
}
?>
