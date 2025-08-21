<?php include "header.php"; ?>

<h1>Все посты</h1>
<form method="get" class="mb-3">
    <input type="text" name="q" placeholder="Поиск..." class="form-control" style="max-width:300px;display:inline-block;">
    <button class="btn btn-info">Найти</button>
</form>

<?php
$where = "";
if(isset($_GET['q'])){
    $q = $conn->real_escape_string($_GET['q']);
    $where = "WHERE posts.title LIKE '%$q%' OR posts.content LIKE '%$q%'";
}

$sql="SELECT posts.*, users.username, categories.name AS category 
      FROM posts 
      JOIN users ON posts.user_id=users.id 
      LEFT JOIN categories ON posts.category_id=categories.id 
      $where ORDER BY posts.created_at DESC";
$res=$conn->query($sql);

while($p=$res->fetch_assoc()):
?>
<div class="card mb-3">
  <div class="card-body">
    <h3><a href="post.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
    <p><?= nl2br(substr(htmlspecialchars($p['content']),0,200)) ?>...</p>
    <small>Автор: <?= $p['username'] ?> | Категория: <?= $p['category'] ?? "—" ?> | <?= $p['created_at'] ?></small>
  </div>
</div>
<?php endwhile; ?>
