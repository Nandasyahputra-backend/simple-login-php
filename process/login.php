<?php

session_start();
require_once __DIR__. '/../config/koneksi.php';
require_once __DIR__. '/../public/login.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(empty($username) || empty($password)) {
        $_SESSION['emptyInput'] = "Masukkan username dan password anda terlebih dahulu";
        header("Location: ../public/login.php");
        exit();
    }

    $login = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($login);

    if($user) {
        if(password_verify($password, $user['password'])) {
            header("Location: ../public/dashboard.php");
        }
        else {
            $_SESSION['wrongPassword'] = "Password anda salah";
            header("Location: ../public/login.php");
            exit();
        }
    }
    else {
        $_SESSION['notFindAccount'] = "Akun anda tidak ditemukan";
        header("Location: ../public/login.php");
        exit;
    }
}

?>