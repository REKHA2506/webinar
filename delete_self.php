<?php
require_once 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') header('Location: index.html');

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
  die('Invalid CSRF token');
}

$reg = isset($_POST['reg']) ? trim($_POST['reg']) : '';
$token = isset($_POST['token']) ? trim($_POST['token']) : '';
if (!$reg || !$token) die('Invalid request');

$stmt = $mysqli->prepare("DELETE FROM registrations WHERE reg_id = ? AND edit_token = ?");
$stmt->bind_param('ss', $reg, $token);
if ($stmt->execute()) {
  $stmt->close();
  ?>
  <!doctype html><html><head><meta charset="utf-8"><title>Deleted</title><link rel="stylesheet" href="style.css"></head><body>
  <main class="container"><h1>Deleted</h1><p>Your registration has been deleted.</p><p><a href="index.html">Back to register</a></p></main>
  </body></html>
  <?php
  exit;
} else {
  die('Delete failed: ' . $stmt->error);
}
