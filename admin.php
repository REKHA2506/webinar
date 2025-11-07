<?php
session_start();
require_once 'db.php';

// CHANGE THIS to a strong password
$ADMIN_PASSWORD = 'ChangeThisStrongPass!';

if (isset($_POST['login_password'])) {
    if ($_POST['login_password'] === $ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        header('Location: admin.php');
        exit;
    } else {
        $login_error = "Incorrect password.";
    }
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: admin.php');
    exit;
}

// require login
if (empty($_SESSION['admin_logged_in'])) {
    ?>
    <!doctype html>
    <html><head><meta charset="utf-8"><title>Admin Login</title>
    <link rel="stylesheet" href="style.css"></head>
    <body>
    <main class="container">
      <h1>Admin Login</h1>
      <?php if(!empty($login_error)): ?>
        <div style="color:#b02a37;margin-bottom:12px;"><?php echo htmlspecialchars($login_error); ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="field">
          <label>Password</label>
          <input type="password" name="login_password" required>
        </div>
        <div class="actions">
          <button type="submit">Login</button>
        </div>
      </form>
      <p class="muted">This is a simple local admin. Replace with real auth for production.</p>
    </main>
    </body></html>
    <?php
    exit;
}

// handle optional message
$notice = '';
if (isset($_GET['deleted'])) $notice = "Registration deleted.";
if (isset($_GET['saved'])) $notice = "Registration saved.";

// fetch rows
$res = $mysqli->query("SELECT * FROM registrations ORDER BY created_at DESC");
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Registrations - Admin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table{width:100%;border-collapse:collapse;margin-top:12px}
    th,td{border:1px solid #e8eefb;padding:8px;text-align:left;vertical-align:top}
    th{background:#f3f7ff}
    .actions-inline{display:flex;gap:6px}
    .btn{padding:6px 10px;border-radius:6px;border:0;cursor:pointer}
    .danger{background:#b02a37;color:#fff}
  </style>
</head>
<body>
<main class="container">
  <h1>Registrations (Admin)</h1>
  <p class="small muted">Logged in. <a href="?logout=1">Logout</a></p>
  <?php if($notice): ?><div style="color:green;margin-bottom:10px;"><?php echo htmlspecialchars($notice); ?></div><?php endif; ?>
  <div style="margin-bottom:12px;">
    <a class="btn" href="upsert.php">+ Add New</a>
    <a class="btn" href="export_csv.php" style="margin-left:8px">Export CSV</a>
  </div>

  <?php if(empty($rows)): ?>
    <div class="result-card">No registrations yet.</div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Reg ID</th>
          <th>Name / Email / Phone</th>
          <th>Topic / Session</th>
          <th>Org / Job / City</th>
          <th>Interests</th>
          <th>Created At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['reg_id']); ?></td>
            <td>
              <strong><?php echo htmlspecialchars($r['fullname']); ?></strong><br>
              <a href="mailto:<?php echo htmlspecialchars($r['email']); ?>"><?php echo htmlspecialchars($r['email']); ?></a><br>
              <?php echo htmlspecialchars($r['phone']); ?>
            </td>
            <td><?php echo htmlspecialchars($r['topic']); ?><br><small><?php echo htmlspecialchars($r['session_time']); ?></small></td>
            <td><?php echo htmlspecialchars($r['organisation']); ?><br><?php echo htmlspecialchars($r['jobtitle']); ?><br><?php echo htmlspecialchars($r['city']); ?></td>
            <td><?php echo htmlspecialchars($r['interests']); ?></td>
            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
            <td>
              <div class="actions-inline">
                <a class="btn" href="upsert.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
                <form method="post" action="delete.php" onsubmit="return confirm('Delete this registration?');" style="display:inline-block">
                  <input type="hidden" name="delete_id" value="<?php echo (int)$r['id']; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                  <button type="submit" class="btn danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</main>
</body>
</html>
