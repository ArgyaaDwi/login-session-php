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

$tugas_id = isset($_POST['tugas_id']) ? (int) $_POST['tugas_id'] : 0;
$is_done  = isset($_POST['is_done']) ? ((int) $_POST['is_done'] ? 1 : 0) : 0;

if ($tugas_id <= 0) {
    header('Location: ../data_tugas.php');
    exit;
}

include __DIR__ . '/../library/config.php';
include __DIR__ . '/../library/opendb.php';

$sql = "UPDATE tugas SET is_done = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ii", $is_done, $tugas_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

include __DIR__ . '/../library/closedb.php';

header('Location: ../data_tugas.php');
exit;
