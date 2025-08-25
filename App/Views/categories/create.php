<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Category</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>
    
    <h1>Create New Category</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="/categories" method="POST">
        <div>
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>

        <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? '/categories') ?>">
        
        <button type="submit">Create Category</button>
    </form>

    <p><a href="/categories" class="button back">Back to Categories</a></p>
</body>
</html>
