<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <h1>Categories</h1>

    <a href="/categories/create" class="button">Add New Category</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category['id'] ?></td>
                <td><?= htmlspecialchars($category['name']) ?></td>
                <td>
                    <a href="/categories/edit/<?= $category['id'] ?>">Edit</a> |
                    <a href="/categories/delete/<?= $category['id'] ?>" onclick="return confirm('Are you sure? All expenses under this category will also be deleted.')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="/" class="button back">Back to Home</a></p>
</body>
</html>
