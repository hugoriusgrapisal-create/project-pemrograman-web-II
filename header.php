<?php
session_start();
if (!isset($_SESSION['login'])) {
    // login sederhana: bypass dulu, atau buat login.php sendiri
    $_SESSION['login'] = true;
    $_SESSION['nama']  = 'Admin';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kasir</title>
    <link rel="stylesheet" href="/kasir_app/assets/style.css">
</head>
<body>
<div class="wrapper">