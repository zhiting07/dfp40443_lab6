<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('category_index.php');
}

$id = (int) filter_input(INPUT_POST, 'id');

try {
    $query = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $query->execute([$id]);

    redirectTo('category_index.php');
} catch (PDOException $error) {
    error_log($error->getMessage());
    exit('Kategori tidak boleh dipadam kerana masih digunakan.');
}