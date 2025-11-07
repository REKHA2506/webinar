<?php
// db.php - example (DO NOT commit real credentials to public repos)
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';        // set if you have a password
$DB_NAME = 'webinar_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
