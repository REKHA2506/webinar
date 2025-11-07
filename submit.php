<?php
// submit.php
require_once 'db.php';

// helper
function post($k){ return isset($_POST[$k]) ? trim($_POST[$k]) : ''; }
function e($v){ return htmlspecialchars($v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

// collect fields (match your index.html)
$fullname     = post('fullname');
$dob          = post('dob');
$gender       = post('gender');
$email        = post('email');
$phone        = post('phone');
$organisation = post('organisation');
$jobtitle     = post('jobtitle');
$city         = post('city');
$country      = post('country');
$linkedin     = post('linkedin');
$topic        = post('topic');
$session_time = post('session');
$attendance   = post('attendance');
$language     = post('language');
$experience   = post('experience');
$interests    = post('interests');
$referral     = post('referral');
$questions    = post('questions');

$recording = isset($_POST['recording']) && $_POST['recording'] === 'yes' ? 1 : 0;
$newsletter = isset($_POST['newsletter']) && $_POST['newsletter'] === 'yes' ? 1 : 0;
$consent = isset($_POST['consent']) && $_POST['consent'] === 'yes' ? 1 : 0;

// server-side validation
$errors = [];
if (strlen($fullname) < 3) $errors[] = "Full name must be at least 3 characters.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
if (strlen(preg_replace('/\D+/', '', $phone)) < 6) $errors[] = "Invalid phone.";
if ($topic === '') $errors[] = "Choose a topic.";
if ($session_time === '') $errors[] = "Choose a session.";
if ($attendance === '') $errors[] = "Choose attendance type.";
if (!$consent) $errors[] = "You must agree to the terms.";

// show errors if any
if (!empty($errors)) {
  ?>
  <!doctype html><html><head><meta charset="utf-8"><title>Errors</title><link rel="stylesheet" href="style.css"></head>
  <body><main class="container"><h1>Form errors</h1><ul style="color:#b02a37;">
  <?php foreach($errors as $err) echo "<li>".e($err)."</li>"; ?>
  </ul><p><a href="javascript:history.back()">Go back</a></p></main></body></html>
  <?php
  exit;
}

// generate reg_id and token
$reg_id = 'WID-' . strtoupper(substr(md5($fullname . microtime(true) . random_bytes(4)), 0, 10));
$edit_token = bin2hex(random_bytes(16));

// insert into registrations (columns must exist)
$sql = "INSERT INTO registrations
  (reg_id, fullname, dob, gender, email, phone, organisation, jobtitle, city, country, linkedin,
   topic, session_time, attendance, language, experience, interests, referral, questions,
   recording, newsletter, consent, edit_token)
 VALUES
  (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);
if (!$stmt) {
  die("DB prepare error: " . $mysqli->error);
}

// 19 strings + 3 ints + 1 string token = 23 params
$types = str_repeat('s', 19) . 'iii' . 's'; // 19s + 3i + 1s
$stmt->bind_param(
  $types,
  $reg_id, $fullname, $dob, $gender, $email, $phone, $organisation, $jobtitle, $city, $country, $linkedin,
  $topic, $session_time, $attendance, $language, $experience, $interests, $referral, $questions,
  $recording, $newsletter, $consent, $edit_token
);

if (!$stmt->execute()) {
  die("DB insert failed: " . $stmt->error);
}
$stmt->close();

// build edit url
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$base = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
$edit_url = $protocol . '://' . $host . $base . '/self.php?reg=' . urlencode($reg_id) . '&token=' . urlencode($edit_token);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration Confirmed</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <h1>Registration Confirmed</h1>
  <div class="result-card">
    <p><strong>Registration ID:</strong> <?php echo e($reg_id); ?></p>
    <p><strong>Name:</strong> <?php echo e($fullname); ?></p>
    <p><strong>Email:</strong> <?php echo e($email); ?></p>
    <hr>
    <h3>Your secure edit/view link</h3>
    <p>Keep this link safe — anyone with it can view or change your registration.</p>
    <div class="link-box"><a href="<?php echo e($edit_url); ?>"><?php echo e($edit_url); ?></a></div>
    <div style="margin-top:12px">
      <button onclick="window.print()" class="btn primary">Print / Save</button>
      <a class="btn ghost" href="index.html">Register another</a>
    </div>
  </div>
</main>
</body>
</html>
