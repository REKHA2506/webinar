<?php
require_once 'db.php';
session_start();
function e($v){ return htmlspecialchars($v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') header('Location: index.html');

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
  die('Invalid CSRF token');
}

$reg = isset($_POST['reg']) ? trim($_POST['reg']) : '';
$token = isset($_POST['token']) ? trim($_POST['token']) : '';
if (!$reg || !$token) die('Invalid request');

$stmt = $mysqli->prepare("SELECT id FROM registrations WHERE reg_id = ? AND edit_token = ? LIMIT 1");
$stmt->bind_param('ss', $reg, $token);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
if (!$row) die('Invalid or expired token');

// sanitize fields
$fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
$dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$organisation = isset($_POST['organisation']) ? trim($_POST['organisation']) : '';
$jobtitle = isset($_POST['jobtitle']) ? trim($_POST['jobtitle']) : '';
$city = isset($_POST['city']) ? trim($_POST['city']) : '';
$country = isset($_POST['country']) ? trim($_POST['country']) : '';
$linkedin = isset($_POST['linkedin']) ? trim($_POST['linkedin']) : '';
$topic = isset($_POST['topic']) ? trim($_POST['topic']) : '';
$session_time = isset($_POST['session']) ? trim($_POST['session']) : '';
$attendance = isset($_POST['attendance']) ? trim($_POST['attendance']) : '';
$language = isset($_POST['language']) ? trim($_POST['language']) : '';
$experience = isset($_POST['experience']) ? trim($_POST['experience']) : '';
$interests = isset($_POST['interests']) ? trim($_POST['interests']) : '';
$referral = isset($_POST['referral']) ? trim($_POST['referral']) : '';
$questions = isset($_POST['questions']) ? trim($_POST['questions']) : '';
$recording = isset($_POST['recording']) && $_POST['recording']=='yes' ? 1 : 0;
$newsletter = isset($_POST['newsletter']) && $_POST['newsletter']=='yes' ? 1 : 0;

$upd = $mysqli->prepare("UPDATE registrations SET fullname=?, dob=?, gender=?, email=?, phone=?, organisation=?, jobtitle=?, city=?, country=?, linkedin=?, topic=?, session_time=?, attendance=?, language=?, experience=?, interests=?, referral=?, questions=?, recording=?, newsletter=? WHERE reg_id=? AND edit_token=?");
$upd->bind_param('ssssssssssssssssssisss', $fullname, $dob, $gender, $email, $phone, $organisation, $jobtitle, $city, $country, $linkedin, $topic, $session_time, $attendance, $language, $experience, $interests, $referral, $questions, $recording, $newsletter, $reg, $token);

if ($upd->execute()) {
  $upd->close();
  header('Location: self.php?reg=' . urlencode($reg) . '&token=' . urlencode($token));
  exit;
} else {
  die('Update failed: ' . $upd->error);
}
