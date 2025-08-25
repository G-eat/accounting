<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = !empty($_SESSION['user_email']);
?>

<style>
nav {
    display: flex;
    align-items: center;
    gap: 15px;
}

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background: #fff;
    border: 1px solid #ccc;
    padding: 5px;
    min-width: 150px;
    z-index: 1000;
}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown-content a {
    display: block;
    padding: 5px;
    text-decoration: none;
    color: black;
}

.dropdown-content a:hover {
    background: #f0f0f0;
}
</style>

<header style="padding:10px; border-bottom:1px solid #ccc; margin-bottom:20px;">
    <nav>
        <?php if ($isLoggedIn): ?>
            <div class="dropdown">
                <a href="/expenses">Expenses ▼</a>
                <div class="dropdown-content">
                    <a href="/expenses">All Expenses</a>
                    <a href="/expenses/create">Add Expense</a>
                </div>
            </div>
            
            <div class="dropdown">
                <a href="/categories">Categories ▼</a>
                <div class="dropdown-content">
                    <a href="/categories">All Categories</a>
                    <a href="/categories/create">Add Category</a>
                </div>
            </div>

            <a href="/logout">Logout</a>
            <span style="margin-left:auto;">Logged in as: <?= htmlspecialchars($_SESSION['user_email']) ?></span>

        <?php else: ?>
            <a href="/login">Login</a> |
            <a href="/register">Register</a>
        <?php endif; ?>
    </nav>
</header>
