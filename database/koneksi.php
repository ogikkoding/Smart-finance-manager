<?php
$host = "MYSQL-SERVER";
$user = "root";
$pass = "BoyMysql_2026!";
$db   = "ogikfinanc";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
