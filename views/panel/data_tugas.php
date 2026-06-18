<?php
session_start();
if (!isset($_SESSION['user_is_logged_in']) || $_SESSION['user_is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
include './library/config.php';
include './library/opendb.php';

$pageTitle = 'Data Tugas';
$activeNav = 'tugas';

$sql = "SELECT t.id, t.nama_tugas, t.deskripsi, t.is_done, t.mahasiswa_id, m.nrp, m.nama AS mahasiswa_nama, mk.nama_matkul
        FROM tugas t
        LEFT JOIN data_mahasiswa m ON m.id = t.mahasiswa_id
        LEFT JOIN mata_kuliah mk ON mk.id = t.matkul_id
        ORDER BY t.id DESC";
$result = mysqli_query($conn, $sql);

$mahasiswaList = mysqli_query($conn, "SELECT id, nrp, nama FROM data_mahasiswa ORDER BY nama ASC");
$matkulList = mysqli_query($conn, "SELECT id, nama_matkul FROM mata_kuliah ORDER BY nama_matkul ASC");

include './library/closedb.php';

ob_start();
?>

<head>
    <style>
        .form-add-tugas .input-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 14px;
        }

        .form-add-tugas label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        .form-add-tugas input[type="text"],
        .form-add-tugas select,
        .form-add-tugas textarea {
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-add-tugas input[type="text"]:focus,
        .form-add-tugas select:focus,
        .form-add-tugas textarea:focus {
            border-color: #6366f1;
        }

        .form-add-tugas textarea {
            resize: vertical;
        }

        .form-add-tugas .input-group label:has(input[type="checkbox"]) {
            flex-direction: row;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
    </style>

</head>
<div class="admin-panel">
    <h1 class="admin-page-title">Data Tugas</h1>
    <p class="admin-page-subtitle">Daftar tugas dan pembuatan tugas baru.</p>

    <div class="admin-card">
        <h3>Tambah Tugas</h3>
        <form action="controllers/tambah_tugas.php" method="post" class="form-add-tugas">
            <div class="input-group">
                <label for="mahasiswa_id">Pilih Mahasiswa</label>
                <select name="mahasiswa_id" id="mahasiswa_id" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php while ($m = mysqli_fetch_assoc($mahasiswaList)): ?>
                        <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['nrp'] . ' - ' . $m['nama'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="matkul_id">Pilih Mata Kuliah</label>
                <select name="matkul_id" id="matkul_id" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php while ($k = mysqli_fetch_assoc($matkulList)): ?>
                        <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama_matkul'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="nama_tugas">Judul Tugas</label>
                <input type="text" name="nama_tugas" id="nama_tugas" required>
            </div>

            <div class="input-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"></textarea>
            </div>

            <div class="input-group">
                <label><input type="checkbox" name="is_done" value="1"> Sudah selesai</label>
            </div>

            <button type="submit" class="btn btn-primary">Buat Tugas</button>
        </form>
    </div>

    <div class="admin-card" style="margin-top:1rem;">
        <h3>Daftar Tugas</h3>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo strtoupper(htmlspecialchars(($row['nrp'] ? $row['nrp'] . ' - ' : '') . ($row['mahasiswa_nama'] ?? 'Unknown'), ENT_QUOTES, 'UTF-8')); ?></td>
                                <td><?php echo strtoupper(htmlspecialchars($row['nama_matkul'] ?? '-', ENT_QUOTES, 'UTF-8')); ?></td>
                                <td><?php echo strtoupper(htmlspecialchars($row['nama_tugas'], ENT_QUOTES, 'UTF-8')); ?></td>
                                <td><?php echo nl2br(strtoupper(htmlspecialchars($row['deskripsi'], ENT_QUOTES, 'UTF-8'))); ?></td>
                                <td><?php echo $row['is_done'] ? 'Selesai' : 'Belum Selesai'; ?></td>
                                <td>
                                    <form action="controllers/ubah_status_tugas.php" method="post" style="display:inline">
                                        <input type="hidden" name="tugas_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="is_done" value="<?php echo $row['is_done'] ? '0' : '1'; ?>">
                                        <button type="submit" class="btn btn-sm" onclick="return confirm('Ubah status tugas ini?')"><?php echo $row['is_done'] ? 'Tandai Belum Selesai' : 'Tandai Selesai'; ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;">Tidak ada data tugas.</td>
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
