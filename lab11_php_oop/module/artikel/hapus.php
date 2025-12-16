<?php
$db = new Database();

// ambil id dari URL
$id = $_GET['id'] ?? null;

if ($id) {
    $db->query("DELETE FROM artikel WHERE id = '$id'");
}

// balik ke halaman artikel
header("Location: /lab11_php_oop/artikel/index");
exit;
