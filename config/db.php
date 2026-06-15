<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "direktori_pelajar";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Sambungan pangkalan data gagal: " . mysqli_connect_error());
}
?>
