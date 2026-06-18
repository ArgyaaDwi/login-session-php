<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../data_tugas.php');
    exit;
}

$mahasiswa_id = isset($_POST['mahasiswa_id']) ? (int) $_POST['mahasiswa_id'] : 0;
$matkul_id    = isset($_POST['matkul_id']) ? (int) $_POST['matkul_id'] : 0;
$nama_tugas   = isset($_POST['nama_tugas']) ? trim($_POST['nama_tugas']) : '';
$deskripsi    = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
$is_done      = isset($_POST['is_done']) && $_POST['is_done'] == '1' ? 1 : 0;

if ($mahasiswa_id <= 0 || $matkul_id <= 0 || $nama_tugas === '') {
    header('Location: ../data_tugas.php');
    exit;
}

include __DIR__ . '/../library/config.php';
include __DIR__ . '/../library/opendb.php';

$sql = "INSERT INTO tugas (mahasiswa_id, matkul_id, nama_tugas, deskripsi, is_done) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "iissi", $mahasiswa_id, $matkul_id, $nama_tugas, $deskripsi, $is_done);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../library/closedb.php';

header('Location: ../data_tugas.php');
exit;

?></file>*** End Patch