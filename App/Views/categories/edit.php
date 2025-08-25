<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Category</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <h1>Edit Category</h1>

    <form action="/categories/update/<?= $category['id'] ?>" method="POST">
        <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
        <button type="submit">Update Category</button>
    </form>

    <p><a href="/categories" class="button back">Back to Categories</a></p>
</body>
</html>