<?php
require_once "../includes/session_helper.php";
checkAdminAccess();

require_once "../includes/db.php";
$pdo = dbConnect();

if (isset($_POST['add'])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    try {
        $pdo->beginTransaction();

        // 1. Insert Motorcycle Data
        $stmt = $pdo->prepare("INSERT INTO motorcycle (name, color, fuel, type, price) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['color'],
            $_POST['fuel'],
            $_POST['type'],
            $_POST['price']
        ]);
        $motor_id = $pdo->lastInsertId();

        // 2. Setup Star Logic
        $starredIndex = isset($_POST['main_image_index']) ? (int) $_POST['main_image_index'] : -1;
        $upload_dir = __DIR__ . '/../uploads/motors/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // 3. Process Files
        if (!empty($_FILES['motor_images']['tmp_name'][0])) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB

            foreach ($_FILES['motor_images']['tmp_name'] as $key => $tmp_name) {
                if ($key < 4 && $_FILES['motor_images']['error'][$key] === 0) {
                    
                    // Validate file size
                    if ($_FILES['motor_images']['size'][$key] > $max_size) {
                        continue;
                    }

                    // Validate MIME type
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime_type = $finfo->file($tmp_name);
                    if (!in_array($mime_type, $allowed_types)) {
                        continue;
                    }

                    // IF no star was clicked, first image is main. ELSE, follow the star.
                    if ($starredIndex === -1) {
                        $is_main = ($key === 0) ? 1 : 0;
                    } else {
                        $is_main = ($key === $starredIndex) ? 1 : 0;
                    }

                    $ext = pathinfo($_FILES['motor_images']['name'][$key], PATHINFO_EXTENSION);
                    $filename = "motor_" . $motor_id . "_img" . $key . "_" . bin2hex(random_bytes(4)) . "." . $ext;

                    if (move_uploaded_file($tmp_name, $upload_dir . $filename)) {
                        $db_path = 'uploads/motors/' . $filename;
                        $img_stmt = $pdo->prepare("INSERT INTO motorcycle_images (motorcycle_id, image_path, is_main) VALUES (?, ?, ?)");
                        $img_stmt->execute([$motor_id, $db_path, $is_main]);
                    }
                }
            }
        }

        $pdo->commit();
        header("Location: ../admin_dashboard.php?success=1");
        exit;

    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Upload Error: " . $e->getMessage());
        die("Technical Error. Please try again later.");
    }
}
?>
