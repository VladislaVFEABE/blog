<?php include "header.php"; 
$id=(int)$_GET['id'];
$p=$conn->query("SELECT posts.*, users.username, categories.name AS category 
                 FROM posts 
                 JOIN users ON posts.user_id=users.id 
                 LEFT JOIN categories ON posts.category_id=categories.id 
                 WHERE posts.id=$id")->fetch_assoc();
if(!$p){ echo "Пост не найден"; exit; }
?>
<h2><?= htmlspecialchars($p['title']) ?></h2>
<p><?= nl2br(htmlspecialchars($p['content'])) ?></p>
<small>Автор: <?= $p['username'] ?> | Категория: <?= $p['category'] ?? "—" ?> | <?= $p['created_at'] ?></small>

<hr>
<h4>Комментарии</h4>
<?php
$c=$conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id=users.id WHERE post_id=$id ORDER BY created_at");
while($cm=$c->fetch_assoc()):
?>
<div class="border p-2 mb-1">
    <b><?= $cm['username'] ?></b>: <?= htmlspecialchars($cm['message']) ?>
    <small class="text-muted"><?= $cm['created_at'] ?></small>
</div>
<?php endwhile; ?>

<?php if(!empty($_SESSION['user_id'])): ?>
<form method="post" action="add_comment.php">
    <input type="hidden" name="post_id" value="<?= $id ?>">
    <div class="input-group">
        <input type="text" name="message" class="form-control" required>
        <button class="btn btn-primary">Отправить</button>
    </div>
</form>
<?php endif; ?>

<hr>
<h4>Лайки</h4>
<?php
$likes=$conn->query("SELECT COUNT(*) AS c FROM likes WHERE post_id=$id")->fetch_assoc()['c'];
echo "<p>❤ $likes</p>";
if(!empty($_SESSION['user_id'])){
    $uid=$_SESSION['user_id'];
    $check=$conn->query("SELECT * FROM likes WHERE post_id=$id AND user_id=$uid")->num_rows;
    if(!$check) echo "<a href='like.php?post_id=$id' class='btn btn-outline-danger'>Лайк</a>";
    else echo "<a href='unlike.php?post_id=$id' class='btn btn-secondary'>Убрать лайк</a>";
}
?>
