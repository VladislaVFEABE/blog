<?php include "header.php"; if($_SESSION['role']!='admin') exit("Нет доступа"); ?>
<h2>Админка</h2>
<?php
$res=$conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id=users.id ORDER BY created_at DESC");
while($p=$res->fetch_assoc()):
?>
<div class="card mb-2">
  <div class="card-body">
    <b><?= $p['title']?></b> (<?= $p['username']?>)
    <a href="delete_post.php?id=<?= $p['id']?>" class="btn btn-danger btn-sm">Удалить</a>
  </div>
</div>
<?php endwhile; ?>
