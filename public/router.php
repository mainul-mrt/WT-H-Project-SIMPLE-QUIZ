<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['role'])) { header("Location: index.php"); exit; }
switch ($_SESSION['role']) {
  case 'student': header("Location: ../student/dashboard.php"); break;
  case 'faculty': header("Location: ../faculty/dashboard.php"); break;
  case 'admin':   header("Location: ../admin/dashboard.php");   break;
  default: header("Location: index.php");
}
exit;
