<?php
$url = "localhost";
$user = "root";
$passwd = "";
$conn = new mysqli($url, $user, $passwd);


if ($conn->connect_error) {
  die("Koneksi Gagal: ". $conn->connect_error);
}

  $sql_db = "CREATE DATABASE toko";
  if (mysqli_query($conn,$sql_db)) {
    echo "Database berhasil dibuat!";
  } else {
    echo "Database gagal dibuat!". mysqli_error();
  }
?>