<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    header('Location: ' . ($base === '' ? '' : $base) . '/login.php');
    exit;
}
