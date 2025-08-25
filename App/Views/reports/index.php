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

    <div class="container">
        <h1>Expense Report</h1>

        <?php if (!empty($expensesByCategory)): ?>
            <h2>Expenses by Category</h2>

            <?php foreach ($expensesByCategory as $category => $expenses): ?>
                <table border="1" cellpadding="5" style="margin-bottom: 20px; width:100%;">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                    <?php foreach ($expenses as $expense): ?>
                        <tr>
                            <td><?= htmlspecialchars($expense['date']) ?></td>
                            <td><?= htmlspecialchars($expense['description']) ?></td>
                            <td><?= number_format($expense['amount'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="background:#f0f0f0;">
                        <th colspan="3"><?= htmlspecialchars($category) ?> (Total: <?= number_format(array_sum(array_column($expenses, 'amount')),2) ?>)</th>
                    </tr>
                </table>
            <?php endforeach; ?>

            <h2>Overall Total: <?= number_format($overallTotal, 2) ?></h2>

            <div style="margin-bottom: 20px;">
                <a href="/reports/download-pdf?<?= $reportQuery ?>" class="button">Download PDF</a>
            </div>

        <?php else: ?>
            <p>No expenses found for the selected filters.</p>
        <?php endif; ?>
    </div>

</body>
</html>
