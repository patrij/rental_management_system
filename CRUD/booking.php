<?php
require_once '../includes/session_helper.php'; require_once '../includes/db.php';
checkAuth(); 
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    die("CSRF token validation failed.");
}
if (!isset($_POST['book'])) { header('Location: ../user_dashboard.php'); exit(); }
$pdo=dbConnect(); $uid=$_SESSION['user_id'];
$mid=(int)($_POST['motorcycle_id']??0); $pick=$_POST['pickup_date']??'';
$ret=$_POST['return_date']??''; $loc=$_POST['pickup_location']??''; $pay=$_POST['payment_method']??'Cash';
if (!$mid||!$pick||!$ret||$ret<$pick) { header('Location: ../user_dashboard.php?error=invalid_dates'); exit(); }
$r=$pdo->prepare("SELECT price FROM motorcycle WHERE id=?"); $r->execute([$mid]); $row=$r->fetch();
$price=$row?(float)$row['price']:0;
$days=max(1,(int)ceil((strtotime($ret)-strtotime($pick))/86400));
$total=$days*$price;
try {
    $pdo->prepare("INSERT INTO bookings (user_id,motorcycle_id,pickup_date,return_date,pickup_location,payment_method,total_amount,status,created_at) VALUES (?,?,?,?,?,?,?,'Pending',NOW())")
        ->execute([$uid,$mid,$pick,$ret,$loc,$pay,$total]);
    header('Location: ../user_dashboard.php?success=booking_placed'); exit();
} catch (Exception $e) { header('Location: ../user_dashboard.php?error=booking_failed'); exit(); }
