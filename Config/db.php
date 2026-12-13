<?php
$host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$dbname = 'municipal_library';
$port = 3307;

$conn = mysqli_connect($host, $db_user, $db_pass, $dbname, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>