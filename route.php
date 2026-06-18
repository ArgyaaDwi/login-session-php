<?php
$page = $_GET['page'] ?? 'login';

if ($page === 'login') {
    include 'views/auth/login.php';
} elseif ($page === 'regis') {
    include 'views/auth/regis.php';
} else {
    include 'views/auth/login.php';
}
