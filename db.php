<?php
// db.php - DB connection for local WAMP
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // default WAMP root password is empty
$DB_NAME = 'webinar_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB Connection failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
