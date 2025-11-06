<?php
// submit.php - Save registration to MySQL and display confirmation
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

function get_post($k) {
    return isset($_POST[$k]) ? trim($_POST[$k]) : '';
}

$fullname     = get_post('fullname');
$email_raw    = get_post('email');
$email        = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
$phone        = get_post('phone');
$organisation = get_post('organisation');
$jobtitle     = get_post('jobtitle');
$city         = get_post('city');
$country      = get_post('country');
$linkedin     = get_post('linkedin');
$topic        = get_post('topic');
$session      = get_post('session');
$attendance   = get_post('attendance');
$language     = get_post('language');
$experience   = get_post('experience');
$referral     = get_post('referral');
$questions    = get_post('questions');
$interests_arr = isset($_POST['interests']) && is_array($_POST['interests']) ? $_POST['interests'] : [];
$interests    = $interests_arr ? implode(', ', $interests_arr) : '';
$recording    = (isset($_POST['recording']) && $_POST['recording'] === 'yes') ? 1 : 0;
$newsletter   = (isset($_POST['newsletter']) && $_POST['newsletter'] === 'yes') ? 1 : 0;
$consent      = (isset($_POST['consent']) && $_POST['consent'] === 'yes') ? 1 : 0;

// Basic server-side validation
$errors = [];
if (strlen($fullname) < 2) $errors[] = "Full name looks too short.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
if (strlen($phone) < 6) $errors[] = "Invalid phone number.";
if (empty($topic)) $errors[] = "Webinar topic is required.";
if (empty($session)) $errors[] = "Preferred session is required.";
if (!$consent) $errors[] = "Consent is required to register.";

// generate registration id
function gen_reg_id($name, $email) {
    $hash = substr(md5($name . $email . microtime(true)), 0, 8);
    return 'WID-' . strtoupper($hash);
}
$reg_id = gen_reg_id($fullname, $email);

if (empty($errors)) {
    $sql = "INSERT INTO registrations
        (reg_id, fullname, email, phone, organisation, jobtitle, city, country, linkedin,
         topic, session_time, attendance, language, experience, interests, referral, questions,
         recording, newsletter, consent)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        $errors[] = "DB prepare failed: " . $mysqli->error;
    } else {
        $p_reg_id = $reg_id;
        $p_fullname = $fullname;
        $p_email = $email;
        $p_phone = $phone;
        $p_organisation = $organisation;
        $p_jobtitle = $jobtitle;
        $p_city = $city;
        $p_country = $country;
        $p_linkedin = $linkedin;
        $p_topic = $topic;
        $p_session_time = $session;
        $p_attendance = $attendance;
        $p_language = $language;
        $p_experience = $experience;
        $p_interests = $interests;
        $p_referral = $referral;
        $p_questions = $questions;
        $p_recording = $recording;
        $p_newsletter = $newsletter;
        $p_consent = $consent;

        $types = str_repeat('s', 17) . 'iii';
        $bind = $stmt->bind_param(
            $types,
            $p_reg_id, $p_fullname, $p_email, $p_phone, $p_organisation, $p_jobtitle, $p_city, $p_country, $p_linkedin,
            $p_topic, $p_session_time, $p_attendance, $p_language, $p_experience, $p_interests, $p_referral, $p_questions,
            $p_recording, $p_newsletter, $p_consent
        );

        if (!$bind) {
            $errors[] = "bind_param failed: " . $stmt->error;
        } else {
            if (!$stmt->execute()) {
                $errors[] = "DB insert failed: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registration Confirmation</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="container">
    <h1>Webinar Registration</h1>

    <?php if (!empty($errors)): ?>
      <div class="result-card" style="border:1px solid #f8d7da;background:#fff0f0;">
        <h2 style="color:#b02a37">There were problems with your registration:</h2>
        <ul>
          <?php foreach ($errors as $err): ?>
            <li><?php echo htmlspecialchars($err); ?></li>
          <?php endforeach; ?>
        </ul>
        <p><a href="index.html">Go back to form</a></p>
      </div>
    <?php else: ?>
      <div class="result-card">
        <h2>Registration Confirmed <small style="color:#666">ID: <?php echo htmlspecialchars($reg_id); ?></small></h2>
        <p class="muted">Please save this confirmation. We'll email event links & materials to the address you provided.</p>

        <div class="result-grid" style="margin-top:12px;">
          <div><strong>Full name</strong><div class="value"><?php echo htmlspecialchars($fullname); ?></div></div>
          <div><strong>Email</strong><div class="value"><?php echo htmlspecialchars($email); ?></div></div>
          <div><strong>Phone</strong><div class="value"><?php echo htmlspecialchars($phone); ?></div></div>
          <div><strong>Organization</strong><div class="value"><?php echo htmlspecialchars($organisation ?: '—'); ?></div></div>
          <div><strong>Profession</strong><div class="value"><?php echo htmlspecialchars($jobtitle ?: '—'); ?></div></div>
          <div><strong>City</strong><div class="value"><?php echo htmlspecialchars($city ?: '—'); ?></div></div>
          <div><strong>Country</strong><div class="value"><?php echo htmlspecialchars($country ?: '—'); ?></div></div>
          <div><strong>LinkedIn</strong><div class="value"><?php echo htmlspecialchars($linkedin ?: '—'); ?></div></div>
          <div><strong>Topic</strong><div class="value"><?php echo htmlspecialchars($topic ?: '—'); ?></div></div>
          <div><strong>Preferred Session</strong><div class="value"><?php echo htmlspecialchars($session ?: '—'); ?></div></div>
          <div><strong>Attendance</strong><div class="value"><?php echo htmlspecialchars($attendance ?: '—'); ?></div></div>
          <div><strong>Language</strong><div class="value"><?php echo htmlspecialchars($language ?: '—'); ?></div></div>
          <div><strong>Experience</strong><div class="value"><?php echo htmlspecialchars($experience ?: '—'); ?></div></div>
          <div><strong>Interests</strong><div class="value"><?php echo htmlspecialchars($interests ?: '—'); ?></div></div>
          <div><strong>Referral</strong><div class="value"><?php echo htmlspecialchars($referral ?: '—'); ?></div></div>
          <div><strong>Recording</strong><div class="value"><?php echo $recording ? 'Yes' : 'No'; ?></div></div>
          <div><strong>Newsletter</strong><div class="value"><?php echo $newsletter ? 'Yes' : 'No'; ?></div></div>
        </div>

        <hr style="margin:18px 0;border:none;border-top:1px solid #eef3ff;" />
        <p><strong>Questions / Comments:</strong><br><?php echo nl2br(htmlspecialchars($questions ?: '—')); ?></p>
        <p class="muted">Date: <?php echo date('F j, Y, g:i A'); ?></p>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
