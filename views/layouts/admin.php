<?php
$pageTitle = $pageTitle ?? 'Dashboard Admin';
$activeNav = $activeNav ?? 'dashboard';
$content = $content ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <!-- <link rel="stylesheet" href="./css/admin.css"> -->
    <!-- <link rel="stylesheet" href="/login-panel/css/admin.css"> -->
    <link rel="stylesheet" href="/praktikum-web/login-panel/css/admin.css">


</head>

<body class="admin-page">
    <div class="admin-app">
        <?php require __DIR__ . '/../partials/admin_header.php'; ?>
        <div class="admin-body">
            <?php require __DIR__ . '/../partials/admin_sidebar.php'; ?>
            <main class="admin-content">
                <?php echo $content; ?>
            </main>
        </div>
    </div>
</body>

</html>