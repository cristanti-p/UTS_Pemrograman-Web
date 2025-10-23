<?php
$host = "localhost";
$dbname = "grivdb"; // ini nama database yang baru kamu buat
$user = "postgres";
$password = "01101979"; // password user postgres kamu

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Koneksi gagal: " . pg_last_error($conn));
}
?>
