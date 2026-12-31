<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// LEFT JOIN mengekalkan kategori tanpa peralatan | keeps categories without equipment
$rows = $pdo->query(
    'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
     FROM categories c
     LEFT JOIN equipment e ON e.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY units DESC'
)->fetchAll();

$topItems = $pdo->query(
    'SELECT e.code, e.name, SUM(li.quantity) AS borrowed
     FROM equipment e
     JOIN loan_items li ON li.equipment_id = e.id
     GROUP BY e.id, e.code, e.name
     ORDER BY borrowed DESC
     LIMIT 5'
)->fetchAll();

$title = 'Laporan Mengikut Kategori';
require __DIR__ . '/header.php';
?>
<table class="table">
    <tr><th>Kategori</th><th>Jenis peralatan</th><th>Jumlah unit</th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= escape($row['name']) ?></td>
        <td><?= $row['types'] ?></td>
        <td><?= $row['units'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2 class="h4 mt-4">Lima Peralatan Paling Banyak Dipinjam</h2>
<table class="table">
    <tr><th>Kod</th><th>Nama</th><th>Jumlah Dipinjam</th></tr>
    <?php foreach ($topItems as $item): ?>
    <tr>
        <td><?= escape($item['code']) ?></td>
        <td><?= escape($item['name']) ?></td>
        <td><?= $item['borrowed'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>