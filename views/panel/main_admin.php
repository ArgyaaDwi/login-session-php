<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Dashboard Admin';
$activeNav = 'dashboard';
$userId = $_SESSION['user_id'] ?? 'Admin';

ob_start();
?>
<div class="admin-panel">
    <h1 class="admin-page-title">Overview</h1>
    <p class="admin-page-subtitle">Halaman Overview</p>
    <div class="admin-card">
        <h3>Selamat Datang di Halaman Admin</h3>
        <p>Halaman ini memakai layout bersama dengan header hitam dan sidebar abu muda. Gunakan menu di kiri untuk pindah ke halaman yang diinginkan.</p>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
