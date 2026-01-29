<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$respon = [];

if ($username !== '' && $password !== '') {
    $sql = "INSERT INTO tbl_user (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($koneksi, $sql)){
        $respon['success'] = true;
        $respon['message'] = "Login Berhasil! Selamat Datang ".$username;
    } else {
        $respon['success'] = false;
        $respon['message'] = "Gagal menginput data.".mysqli_error($koneksi);
    }
} else {
    $respon['success'] = false;
    $respon['message'] = "Username atau Password kosong!";
}

header('Content-Type: application/json');
echo json_encode($respon);


?>