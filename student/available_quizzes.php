<?php
if (session_status()===PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../config/config.php';
require_once __DIR__.'/../lib/db.php';
require_once __DIR__.'/../lib/auth.php';
requireRole('student');

$db   = getDB();
$uid  = (int)($_SESSION['user_id']??0);
$dept = $_SESSION['dept'] ?? '';
$debug = isset($_GET['debug']);


$baseUrl = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\'); // e.g. /WEB_PROJECT
if ($baseUrl === '') $baseUrl = '/';
function web_path(string $rel): string {
    global $baseUrl;
    return rtrim($baseUrl, '/').'/'.ltrim($rel, '/');
}


function resolve_avatar(PDO $db, int $uid): array {
    $out = [
        'web' => null, 'fs' => null, 'raw' => '', 'note' => 'default'
    ];
    $defaultRel = 'public/assets/default.png';
    $out['web'] = web_path($defaultRel);
    $out['fs']  = __DIR__."/../$defaultRel";

    if ($uid <= 0) return $out;

    $stmt = $db->prepare("SELECT COALESCE(profile_pic,'') FROM users WHERE id=?");
    $stmt->execute([$uid]);
    $raw = trim((string)$stmt->fetchColumn());
    $out['raw'] = $raw;

    if ($raw === '') { $out['note'] = 'empty'; return $out; }

    $raw = str_replace('\\','/',$raw);

    if (preg_match('#^https?://#i',$raw)) { 
        $out['web']  = $raw;
        $out['fs']   = null;
        $out['note'] = 'absolute-url';
        return $out;
    }

    
    if (stripos($raw, '/public/') !== false) {
        $rel = substr($raw, stripos($raw, '/public/')+1); 
        $out['web']  = web_path($rel);
        $out['fs']   = __DIR__."/../$rel";
        $out['note'] = 'contains-/public/';
        return $out;
    }

    
    $rel = 'public/uploads/'.ltrim($raw,'/');
    $out['web']  = web_path($rel);
    $out['fs']   = __DIR__."/../$rel";
    $out['note'] = 'uploads-or-bare';
    return $out;
}

$av = resolve_avatar($db, $uid);
$avatar = $av['web'];
if (!empty($av['fs']) && is_file($av['fs'])) {
    $avatar .= '?v='.@filemtime($av['fs']); 
}


$st = $db->prepare("
  SELECT q.*
  FROM quizzes q
  WHERE q.dept_code = ?
    AND NOT EXISTS (
      SELECT 1 FROM quiz_attempts a
      WHERE a.quiz_id = q.id AND a.student_id = ?
    )
  ORDER BY q.created_at DESC
");
$st->execute([$dept, $uid]);
$rows = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Available Quizzes</title>
  <link rel="stylesheet" href="<?= htmlspecialchars(web_path('public/assets/app.css')) ?>">
</head>
<body class="container">
  <div class="header">
    <img class="avatar"
         src="<?= htmlspecialchars($avatar) ?>"
         alt="Profile"
         onerror="this.onerror=null;this.src='<?= htmlspecialchars(web_path('public/assets/default.png')) ?>';">
    <div><h2 style="margin:0">Available Quizzes (<?= htmlspecialchars($dept) ?>)</h2></div>
    <div class="spacer"></div>
    <a class="btn secondary" href="dashboard.php">Home</a>
  </div>

  <?php if ($debug): ?>
    <div class="card" style="margin-bottom:12px">
      <strong>Avatar debug</strong><br>
      baseUrl: <code><?= htmlspecialchars($baseUrl) ?></code><br>
      raw: <code><?= htmlspecialchars($av['raw']) ?></code><br>
      note: <code><?= htmlspecialchars($av['note']) ?></code><br>
      web: <code><?= htmlspecialchars($av['web']) ?></code><br>
      fs: <code><?= htmlspecialchars($av['fs'] ?? '') ?></code>
      <?php if (!empty($av['fs'])): ?> — exists:
        <code><?= is_file($av['fs']) ? 'yes' : 'no' ?></code>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <?php if(!$rows): ?>
    <div class="card"><p class="muted">No quizzes left to attempt. 🎉</p></div>
  <?php endif; ?>

  <?php foreach($rows as $q): ?>
    <div class="card" style="margin-bottom:12px">
      <h3 style="margin:0 0 8px"><?= htmlspecialchars($q['title']) ?></h3>
      <div class="muted">
        Course: <?= htmlspecialchars($q['course_id'] ?? '—') ?>
        • Duration: <?= (int)($q['duration_minutes'] ?? 0) ?> min
      </div>
      <div style="margin-top:10px">
        <a class="btn" href="take_quiz.php?quiz=<?= (int)$q['id'] ?>">Start</a>
      </div>
    </div>
  <?php endforeach; ?>
</body>
</html>
