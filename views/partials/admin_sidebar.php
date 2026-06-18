<?php $activeNav = $activeNav ?? 'dashboard'; ?>
<aside class="admin-sidebar">
    <nav class="sidebar-nav" aria-label="Navigasi admin">
        <a class="sidebar-link <?php echo $activeNav === 'dashboard' ? 'is-active' : ''; ?>" href="main_admin.php">Overview</a>
        <a class="sidebar-link <?php echo $activeNav === 'profile' ? 'is-active' : ''; ?>" href="profile_user.php">Profile User</a>
        <a class="sidebar-link <?php echo $activeNav === 'mahasiswa' ? 'is-active' : ''; ?>" href="data_mahasiswa.php">Data Mahasiswa</a>
        <a class="sidebar-link <?php echo $activeNav === 'tugas' ? 'is-active' : ''; ?>" href="data_tugas.php">Data Tugas</a>
    </nav>
</aside>