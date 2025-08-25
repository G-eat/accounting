<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expenses</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <h1>Edit Expense</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="/expenses/update/<?= $expense['id'] ?>" method="POST">
        <div>
            <label>Category:</label>
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id']==$expense['category_id']?'selected':'' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <a href="/categories/create?redirect=/expenses/edit/<?= $expense['id'] ?>" class="button" style="padding:6px 10px; font-size:14px; float: none">+ New Category</a>
        </div>

        <div>
            <label>Description:</label>
            <textarea name="description" id="" rows="6" style="width: 20%;" required><?= htmlspecialchars($expense['description']) ?></textarea>
        </div>

        <div>
            <label>Amount:</label>
            <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars($expense['amount']) ?>" required>
        </div>

        <div>
            <label>Date:</label>
            <input type="date" name="date" value="<?= $expense['date'] ?>" required>
        </div>

        <button type="submit">Update Expense</button>
    </form>

    <p><a href="/expenses" class="button back">Back to Expenses</a></p>
</body>
</html>
