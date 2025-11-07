<?php
require_once 'db.php';
function e($v){ return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Export CSV option
if (isset($_GET['export']) && $_GET['export'] == '1') {
    $res = $mysqli->query("SELECT * FROM registrations ORDER BY created_at DESC");
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=webinar_registrations_' . date('Ymd_His') . '.csv');
    $out = fopen('php://output', 'w');
    if ($res && $res->num_rows > 0) {
        $first = $res->fetch_assoc();
        fputcsv($out, array_keys($first));
        fputcsv($out, array_values($first));
        while ($row = $res->fetch_assoc()) fputcsv($out, array_values($row));
    }
    fclose($out);
    exit;
}

// Fetch all registrations
$res = $mysqli->query("SELECT * FROM registrations ORDER BY created_at DESC");
$registrations = [];
if ($res) {
    while ($row = $res->fetch_assoc()) $registrations[] = $row;
}
$total = count($registrations);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Webinar Registrations</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <style>
    body { background: #f4f7fc; }
    main.container {
      max-width: 900px;
      background: #fff;
      margin: 40px auto;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    h1 { text-align: center; color: #004fcc; margin-bottom: 10px; font-size: 1.6rem; }
    .meta { text-align: center; color: #444; margin-bottom: 18px; font-weight: 500; }
    .btn-bar { text-align: center; margin-bottom: 15px; }
    .btn-bar a {
      display: inline-block;
      padding: 9px 14px;
      background: #0066ff;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      margin: 0 6px;
      font-size: 0.95rem;
      transition: background 0.2s;
    }
    .btn-bar a:hover { background: #004fcc; }

    .table-container {
      max-height: 420px; /* limit table height */
      overflow-y: auto;
      border-radius: 8px;
      border: 1px solid #e5e9f0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
    }
    th, td {
      padding: 6px 8px;
      border-bottom: 1px solid #e0e6f0;
      text-align: left;
      white-space: nowrap;
    }
    th {
      background: #eaf1ff;
      color: #003366;
      font-weight: 600;
      position: sticky;
      top: 0;
      z-index: 1;
    }
    tr:nth-child(even) td { background: #f9fbff; }
    tr:hover td { background: #f1f6ff; }

    .hidden { display: none; }
  </style>
</head>
<body>
  <main class="container">
    <h1>All Webinar Registrations</h1>
    <div class="meta">Total Registrations: <strong><?php echo $total; ?></strong></div>

    <div class="btn-bar">
      <a href="index.html">Back to Registration Form</a>
      <a href="view_all.php?export=1">Export to CSV</a>
    </div>

    <div class="table-container">
      <?php if (empty($registrations)): ?>
        <p style="text-align:center;color:#777;">No registrations found yet.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <?php foreach (array_keys($registrations[0]) as $col): ?>
                <?php if (in_array($col, ['id', 'reg_id', 'edit_token'])) continue; ?>
                <th><?php echo e(ucwords(str_replace('_',' ',$col))); ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($registrations as $r): ?>
              <tr>
                <?php foreach ($r as $key => $v): ?>
                  <?php if (in_array($key, ['id', 'reg_id', 'edit_token'])) continue; ?>
                  <td><?php echo e($v); ?></td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
