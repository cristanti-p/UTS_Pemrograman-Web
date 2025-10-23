<?php
$host = "localhost";          
$dbname = "databaseweb";     
$user = "postgres";         
$password = "01101979";       

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
} else {
    echo "Koneksi berhasil!";
}
?>
