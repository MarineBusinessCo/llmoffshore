<?php
$host = 'localhost';      // Ganti sesuai host MySQL Anda
$user = 'root';           // Ganti sesuai user MySQL Anda
$pass = 'mysql';               // Ganti sesuai password MySQL Anda
$db   = 'llm_db';         // Ganti sesuai nama database Anda

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Untuk penggunaan di file lain
// require_once 'config/mysql.php';
// global $conn;
