<?php require_once 'config.php';
$lang = $_SESSION['lang'] ?? 'ar';
$_SESSION = [];
session_destroy();
session_start();
$_SESSION['lang'] = $lang;
redirect('index.php');
