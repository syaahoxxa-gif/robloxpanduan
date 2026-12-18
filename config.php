<?php
session_start();
$db = new PDO('mysql:host=localhost;port=3306;dbname=robloxdb;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function go($url) { header("Location: $url"); exit; }
function wajib_login($base = '') { if (empty($_SESSION['user'])) go($base . 'index.php'); }
function wajib_admin() { wajib_login('../'); if ($_SESSION['role'] !== 'admin') go('../beranda.php'); }
function token() { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function cek_token() { if (!hash_equals(token(), $_POST['token'] ?? '')) exit('Sesi tidak valid, muat ulang halaman.'); }
