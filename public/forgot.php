<?php
if (session_status()===PHP_SESSION_NONE) session_start();
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="assets/app.css">
</head>
<body class="container">
  <div class="card" style="max-width:480px;margin:60px auto;">
    <h2>Forgot Password</h2>
    <?php if ($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post" action="send_otp.php">
      <label>Full Name</label>
      <input name="full_name" required>
      <label>User ID</label>
      <input name="user_id" required>
      <div style="margin-top:12px">
        <button class="btn">Send OTP</button>
        <a class="btn secondary" href="index.php">Back to Login</a>
      </div>
    </form>
  </div>
</body>
</html>
