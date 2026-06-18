<?php
session_start();
$errorMessage = '';

if (isset($_POST['txtUserId']) && isset($_POST['txtPassword'])) {
    include './library/config.php';
    include './library/opendb.php';

    $userId = $_POST['txtUserId'];
    $password = $_POST['txtPassword'];

    // $sql = "SELECT password FROM data_mahasiswa WHERE username = ?";
    $sql = "SELECT id, password FROM data_mahasiswa WHERE username = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Verifikasi password hashed
        if (password_verify($password, $row['password'])) {
            // $_SESSION['user_is_logged_in'] = true;
            // $_SESSION['user_id'] = $userId;
            // header('Location: main_admin.php');
            // exit;
            session_regenerate_id(true);
            $_SESSION['user_is_logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $userId;
            header('Location: main_admin.php');
            exit;
        } else {
            $errorMessage = 'Maaf, password salah.';
        }
    } else {
        $errorMessage = 'Maaf, User ID tidak ditemukan.';
    }

    mysqli_stmt_close($stmt);
    include './library/closedb.php';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
    <link rel="stylesheet" href="./css/login.css">
</head>

<body>

    <div class="login-container">
        <h2>Silahkan Login</h2>

        <?php if ($errorMessage != ''): ?>
            <div class="error-msg"><?php echo $errorMessage; ?></div>
        <?php endif; ?>

        <form action="" method="post" name="frmLogin" id="frmLogin">
            <div class="input-group">
                <input name="txtUserId" type="text" id="txtUserId" placeholder="Username" required>
            </div>
            <div class="input-group">
                <input name="txtPassword" type="password" id="txtPassword" placeholder="Password" required>
            </div>
            <button name="btnLogin" type="submit" id="btnLogin" class="btn-login">Sign in</button>
            <div class="footer-links">
                <a href="regis.php">Daftar</a>
            </div>
        </form>
    </div>

</body>

</html>