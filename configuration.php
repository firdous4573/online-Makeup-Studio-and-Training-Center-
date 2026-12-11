<?php
$host = getenv("DB_HOST") ?: "localhost";
$db   = getenv("DB_NAME") ?: "makeup_studio";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");
?>