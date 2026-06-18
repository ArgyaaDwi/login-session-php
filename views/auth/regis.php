<?php
session_start();
$message = '';
$messageType = '';

if (isset($_POST['btnRegistration'])) {
    include './library/config.php';
    include './library/opendb.php';

    $nama     = $_POST['txtNama'];
    $nrp      = $_POST['txtNrp'];
    $alamat   = $_POST['txtAlamat'];
    $ttl      = $_POST['txtTtl'];
    $email    = $_POST['txtEmail'];
    $telp     = $_POST['txtTelp'];
    $username = $_POST['txtUsername'];
    $password = $_POST['txtPassword'];

    $checkSql = "SELECT id FROM data_mahasiswa WHERE username = ?";
    $stmtCheck = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($stmtCheck, "s", $username);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);

    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
        $message = "Username sudah terdaftar!";
        $messageType = "error-msg";
    } else {
        // Hash password sebelum disimpan
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO data_mahasiswa (nama, nrp, alamat, ttl, email, nohp, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ssssssss", $nama, $nrp, $alamat, $ttl, $email, $telp, $username, $hashedPassword);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registrasi Berhasil! Silahkan login.";
            $messageType = "success-msg";
        } else {
            $message = "Terjadi kesalahan saat mendaftar.";
            $messageType = "error-msg";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($stmtCheck);
    include './library/closedb.php';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration System</title>
    <link rel="stylesheet" href="./css/regis.css">
</head>

<body>

    <div class="registration-container">
        <h2>Silahkan Daftar</h2>
        <?php if ($message != ''): ?>
            <div class="<?php echo $messageType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="input-group">
                <label for="txtNama">Nama</label>
                <input name="txtNama" type="text" id="txtNama" placeholder="Nama Lengkap" required>
            </div>
            <div class="input-group">
                <label for="txtNrp">NRP</label>
                <input name="txtNrp" type="text" id="txtNrp" placeholder="NRP" required>
            </div>
            <div class="input-group">
                <label for="txtAlamat">Alamat</label>
                <input name="txtAlamat" type="text" id="txtAlamat" placeholder="Alamat" required>
            </div>
            <div class="input-group">
                <label for="txtTtl">Tempat dan Tanggal Lahir</label>
                <input name="txtTtl" type="text" id="txtTtl" placeholder="Contoh: Surabaya, 01-01-2000" required>
            </div>
            <div class="input-group">
                <label for="txtEmail">Email</label>
                <input name="txtEmail" type="email" id="txtEmail" placeholder="email@domain.com" required>
            </div>
            <div class="input-group">
                <label for="txtTelp">No. Telepon</label>
                <input name="txtTelp" type="text" id="txtTelp" placeholder="0812..." required>
            </div>
            <div class="input-group">
                <label for="txtUsername">Username</label>
                <input name="txtUsername" type="text" id="txtUsername" placeholder="Username" required>
            </div>
            <div class="input-group">
                <label for="txtPassword">Password</label>
                <input name="txtPassword" type="password" id="txtPassword" placeholder="Password" required>
            </div>

            <button name="btnRegistration" type="submit" class="btn-registration">Submit</button>

            <div class="footer-links">
                <a href="login.php">Login</a>
            </div>
        </form>
    </div>

</body>

</html>