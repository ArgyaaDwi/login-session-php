<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: data_mahasiswa.php');
    exit;
}

include './library/config.php';
include './library/opendb.php';

$id   = (int) $_GET['id'];
$sql  = "SELECT nrp, nama, alamat, ttl, nohp, email FROM data_mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result   = mysqli_stmt_get_result($stmt);
$userData = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

include './library/closedb.php';

if (!$userData) {
    header('Location: data_mahasiswa.php');
    exit;
}

$pageTitle = 'Detail Mahasiswa';
$activeNav = 'mahasiswa';
$initial   = strtoupper(substr($userData['nama'], 0, 1));

ob_start();
?>
<div class="admin-panel">
    <h1 class="admin-page-title">Detail Mahasiswa</h1>
    <p class="admin-page-subtitle">Informasi lengkap data mahasiswa.</p>

    <div class="admin-card user-profile-container">
        <div class="profile-header">
            <div class="avatar-circle">
                <span><?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </div>
        <div class="profile-body">
            <table class="info-table">
                <tr>
                    <th>NRP</th>
                    <td><?php echo htmlspecialchars($userData['nrp'],    ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td><?php echo htmlspecialchars($userData['nama'],   ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?php echo htmlspecialchars($userData['alamat'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Tempat dan Tanggal Lahir</th>
                    <td><?php echo htmlspecialchars($userData['ttl'],    ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td><?php echo htmlspecialchars($userData['nohp'],   ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($userData['email'],  ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            </table>

            <div style="margin-top: 1.5rem;">
                <a href="data_mahasiswa.php" class="btn btn-primary btn-sm">← Kembali</a>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
