<?php
session_start();

$valid_username = 'admin';
$valid_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$remember = isset($_POST['remember']) ? true : false;

if ($username === $valid_username && $password === $valid_password) {

    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;

    if ($remember) {
        setcookie('remember_user', $username, time() + (86400 * 30), '/', '', false, true); // 30 hari
    } else {
        if (isset($_COOKIE['remember_user'])) {
            setcookie('remember_user', '', time() - 3600, '/', '', false, true);
        }
    }

    header('Location: ../index.php');
    exit;
} else {
    $_SESSION['login_error'] = 'Username atau password salah!';
    header('Location: ../login.php');
    exit;
}
