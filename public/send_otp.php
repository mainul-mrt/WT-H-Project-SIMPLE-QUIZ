<?php

if (session_status() === PHP_SESSION_NONE) { session_start(); }

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/smtp_gmail.php'; 

$db = getDB();


$full_name = trim($_POST['full_name'] ?? '');
$user_id   = trim($_POST['user_id'] ?? '');

if ($full_name === '' || $user_id === '') {
  $_SESSION['msg'] = 'Please fill all fields.';
  header('Location: forgot.php'); exit;
}


$st = $db->prepare("
  SELECT id, email, full_name
  FROM users
  WHERE full_name = ? AND user_id = ?
  LIMIT 1
");
$st->execute([$full_name, $user_id]);
$user = $st->fetch(PDO::FETCH_ASSOC);

if (!$user) {
  $_SESSION['msg'] = 'No matching user found.';
  header('Location: forgot.php'); exit;
}


$otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);


unset($_SESSION['reset_uid'], $_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['reset_exp']);


$_SESSION['reset_uid']   = (int)$user['id'];
$_SESSION['reset_email'] = (string)$user['email'];
$_SESSION['reset_otp']   = $otp;
$_SESSION['reset_exp']   = time() + 600; 


$subject = 'Your Password Reset OTP';
$html = "
  <p>Hello <strong>" . htmlspecialchars($user['full_name']) . "</strong>,</p>
  <p>This is <strong>A.K.M Tamim Rahman, Administrator</strong> of <em>SIMPLE QUIZ APPLICATION</em>.</p>
  <p>Your OTP is:
     <span style='font-size:22px;font-weight:700;letter-spacing:3px'>{$otp}</span>
  </p>
  <p>This code will expire in 10 minutes.</p>
  <p>— A Simple Quiz • Explore Your Knowledge</p>
";
$text = "Hello {$user['full_name']}\n\n"
      . "Your OTP is: {$otp}\n"
      . "This code will expire in 10 minutes.\n\n"
      . "— A Simple Quiz";


$sent = smtp_gmail($user['email'], $subject, $html, $text);

if ($sent) {
  header('Location: reset.php'); 
  exit;
} else {
  $_SESSION['msg'] = 'Could not send OTP. Please try again later.';
  header('Location: forgot.php'); exit;
}
