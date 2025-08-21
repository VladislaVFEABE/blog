<?php include "header.php"; if(empty($_SESSION['user_id'])) exit("Войдите"); ?>
<h2>Новый пост</h2>
<form method="post" action="save_post.php">
    <input type="text" name="title" placeholder="Заголовок" class="form-control mb-2" required>
    <textarea name="content" placeholder="Текст" class="form-control mb-2" required></textarea>
    <button class="btn btn-success">Сохранить</button>
</form>
