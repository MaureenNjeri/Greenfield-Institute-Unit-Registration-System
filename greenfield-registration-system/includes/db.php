<?php
// includes/db.php — Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "greenfield_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:2rem;color:#C0392B;background:#FEE2E2;border-radius:8px;margin:2rem'>
        <strong>Database connection failed.</strong><br>
        " . $conn->connect_error . "
    </div>");
}

$conn->set_charset("utf8mb4");