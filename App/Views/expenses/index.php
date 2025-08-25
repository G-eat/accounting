<?php
    $reportQuery = http_build_query($_GET ?? []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expenses</title>
    <link rel="stylesheet" href="../../../Public/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/header.php'; ?>

    <h1>Expenses</h1>

    <!-- Filter Form -->
    <form method="GET" style="margin-top:15px; margin-bottom:15px;" id="expense-filter-form">
        <label class="width-auto">Category:</label>
        <select name="category_id" class="mlr-10">
            <option value="">All</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($filters['category_id']??'')==$cat['id']?'selected':'' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label class="width-auto">Date From:</label>
        <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from']??'') ?>" class="mlr-10">

        <label class="width-auto">Date To:</label>
        <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to']??'') ?>" class="mlr-10">

        <label class="width-auto">Amount Min:</label>
        <input type="number" step="0.01" name="amount_min" value="<?= htmlspecialchars($filters['amount_min']??'') ?>" class="mlr-10 width-70px">

        <label class="width-auto">Amount Max:</label>
        <input type="number" step="0.01" name="amount_max" value="<?= htmlspecialchars($filters['amount_max']??'') ?>" class="mlr-10 width-70px">

        <button type="submit" style="background: green">Filter</button>
    </form>

    <a href="/expenses/create" class="button">Add New Expense</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Category</th>
            <th>Description</th>
            <th>Amount</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($expenses as $expense): ?>
            <tr>
                <td><?= $expense['id'] ?></td>
                <td><?= htmlspecialchars($expense['date']) ?></td>
                <td><?= htmlspecialchars($expense['category_name']) ?></td>
                <td><?= htmlspecialchars($expense['description']) ?></td>
                <td><?= htmlspecialchars($expense['amount']) ?></td>
                <td>
                    <a href="/expenses/edit/<?= $expense['id'] ?>">Edit</a> |
                    <a href="/expenses/delete/<?= $expense['id'] ?>?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div style="margin-bottom: 60px;">
        <a href="/reports?<?= $reportQuery ?>" class="button">Preview Report</a>
        <a href="/reports/download-pdf?<?= $reportQuery ?>" class="button">Download PDF</a>
    </div>
    <p class="report">The report is generated based on filters. If no filters are applied, it will include all expenses.</p>

    <!-- Pagination -->
    <div class="pagination" style="margin-top: 15px;">
        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?<?= http_build_query(array_merge($filters, ['page' => $i])) ?>"
            class="<?= ($i == $page) ? 'active' : '' ?>">
            <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
</body>
</html>
