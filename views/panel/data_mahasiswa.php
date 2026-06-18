<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include './library/config.php';
include './library/opendb.php';

$sql    = "SELECT id, nrp, nama, email FROM data_mahasiswa ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

include './library/closedb.php';

$pageTitle = 'Data Mahasiswa';
$activeNav = 'mahasiswa';

ob_start();
?>
<div class="admin-panel">
    <h1 class="admin-page-title">Data Mahasiswa</h1>
    <p class="admin-page-subtitle">Daftar seluruh mahasiswa yang terdaftar.</p>

    <div class="admin-card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NRP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nrp'],   ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['nama'],  ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="action-columnn">
                                    <a href="detail_mahasiswa.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Detail</a>
                                    <a href="controllers/hapus_mahasiswa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php $no++;
                        endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Tidak ada data mahasiswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
