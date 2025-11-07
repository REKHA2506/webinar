<?php
require_once 'db.php';
session_start();
function e($v){ return htmlspecialchars($v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

$reg = isset($_GET['reg']) ? trim($_GET['reg']) : '';
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
if (!$reg || !$token) { http_response_code(400); echo "Invalid link."; exit; }

$stmt = $mysqli->prepare("SELECT * FROM registrations WHERE reg_id = ? AND edit_token = ? LIMIT 1");
$stmt->bind_param('ss', $reg, $token);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { http_response_code(403); echo "Invalid or expired link."; exit; }

if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf_token'];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Your Registration</title><link rel="stylesheet" href="style.css">
<style>.btn{padding:8px 12px;border-radius:8px;border:0;cursor:pointer}.danger{background:#c33;color:#fff}</style>
</head><body>
<main class="container">
  <h1>Your Registration</h1>
  <div class="result-card">
    <p><strong><?php echo e($row['fullname']); ?></strong></p>
    <p><?php echo e($row['email']); ?> | <?php echo e($row['phone']); ?></p>
    <hr>
    <p><strong>Reg ID:</strong> <?php echo e($row['reg_id']); ?></p>
    <p><strong>Topic:</strong> <?php echo e($row['topic']); ?></p>
    <p><strong>Session:</strong> <?php echo e($row['session_time']); ?></p>
    <p><strong>Organisation:</strong> <?php echo e($row['organisation']); ?></p>
    <p><strong>Interests:</strong> <?php echo e($row['interests']); ?></p>
    <p><strong>Submitted:</strong> <?php echo e($row['created_at']); ?></p>
  </div>

  <div style="margin-top:12px">
    <a class="btn" href="edit_self.php?reg=<?php echo urlencode($reg); ?>&token=<?php echo urlencode($token); ?>">Edit</a>

    <form method="post" action="delete_self.php" style="display:inline-block;margin-left:8px" onsubmit="return confirm('Delete your registration?');">
      <input type="hidden" name="reg" value="<?php echo e($reg); ?>">
      <input type="hidden" name="token" value="<?php echo e($token); ?>">
      <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
      <button type="submit" class="btn danger">Delete</button>
    </form>
  </div>

  <p style="margin-top:14px"><a href="index.html">Back to form</a></p>
</main>
</body></html>
