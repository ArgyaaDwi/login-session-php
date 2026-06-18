<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: ../data_mahasiswa.php');
    exit;
}

$id = (int) $_GET['id'];

include __DIR__ . '/../library/config.php';
include __DIR__ . '/../library/opendb.php';

$sql = "DELETE FROM data_mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

include __DIR__ . '/../library/closedb.php';

header('Location: ../data_mahasiswa.php');
exit;
