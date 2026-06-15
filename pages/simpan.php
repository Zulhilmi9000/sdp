<?php
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $program = mysqli_real_escape_string($conn, $_POST["program"]);

    if (!empty($nama) && !empty($email) && !empty($program)) {
        $sql = "INSERT INTO pelajar (nama, email, program) VALUES ('$nama', '$email', '$program')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Data pelajar berjaya disimpan!'); window.location='../index.php#senarai';</script>";
        } else {
            echo "Ralat: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Sila lengkapkan semua maklumat.'); window.location='../index.php#daftar';</script>";
    }
}
?>
