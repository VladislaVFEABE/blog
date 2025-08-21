<?php include "config.php"; ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Блог</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<nav class="mb-3">
    <a href="index.php" class="btn btn-primary">Главная</a>
    <?php if(!empty($_SESSION['user_id'])): ?>
        <a href="new_post.php" class="btn btn-success">Новый пост</a>
        <a href="logout.php" class="btn btn-secondary">Выйти (<?= $_SESSION['username']?>)</a>
        <?php if($_SESSION['role']=='admin'): ?>
            <a href="admin.php" class="btn btn-danger">Админка</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="login.php" class="btn btn-outline-primary">Войти</a>
        <a href="register.php" class="btn btn-outline-success">Регистрация</a>
    <?php endif; ?>
</nav>
