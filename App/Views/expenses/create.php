<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Expense</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>
    
    <h1>Create New Expense</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="/expenses" method="POST">
        <div>
            <label>Category:</label>
            <select name="category_id" required>
                <?php
                foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <a href="/categories/create?redirect=/expenses/create" class="button" style="padding:6px 10px; font-size:14px; float: none">+ New Category</a>
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description" rows="6" style="width: 20%;" required></textarea>
        </div>

        <div>
            <label>Amount:</label>
            <input type="number" step="0.01" name="amount" required>
        </div>

        <div>
            <label>Date:</label>
            <input type="date" name="date" required>
        </div>

        <button type="submit">Add Expense</button>
    </form>

    <p><a href="/expenses" class="button back">Back to Expenses</a></p>
</body>
</html>
