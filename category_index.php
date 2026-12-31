<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$query = $pdo->query(
    'SELECT id, name
     FROM categories
     ORDER BY name'
);

$categories = $query->fetchAll();

$title = 'Senarai Kategori';
require __DIR__ . '/header.php';
?>

<a href="category_form.php" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Tindakan</th>
    </tr>

    <?php foreach ($categories as $category): ?>
    <tr>
        <td><?= $category['id'] ?></td>
        <td><?= escape($category['name']) ?></td>
        <td>
            <a href="category_form.php?id=<?= $category['id'] ?>">
                Edit
            </a>
            |
            <form method="post" action="category_delete.php"
                  style="display:inline"
                  onsubmit="return confirm('Padam kategori?')">
                <button name="id" value="<?= $category['id'] ?>"
                        class="btn btn-link">
                    Padam
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>