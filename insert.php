<?php
include 'db.php';

$username = $_POST['username'];
$password = md5($_POST['password']);
$jk = $_POST['jk'];
$tanggal = $_POST['tanggal'];

$uploadDir = 'upload/';
if (!is_dir($uploadDir)) mkdir($uploadDir);

$tmpName = $_FILES['foto']['tmp_name'];
$filename = basename($_FILES['foto']['name']);
$targetFile = $uploadDir . time() . "_" . $filename;

if (move_uploaded_file($tmpName, $targetFile)) {
    // Resize image
    $resizedFile = $uploadDir . "resized_" . basename($targetFile);
    list($width, $height) = getimagesize($targetFile);
    $newWidth = 100;
    $newHeight = ($height / $width) * 100;
    $src = imagecreatefromjpeg($targetFile);
    $dst = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    imagejpeg($dst, $resizedFile);

    $stmt = $conn->prepare("INSERT INTO users (username, password, jk, tanggal, path_pic) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $password, $jk, $tanggal, $resizedFile);
    $stmt->execute();
    echo "Insert $username Berhasil!! <a href='view.php'>Show</a>";
} else {
    echo "Upload gagal";
}
?>