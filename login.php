<?php include "header.php"; ?>
<h2>Вход</h2>
<form method="post">
    <input type="text" name="username" class="form-control mb-2" placeholder="Логин">
    <input type="password" name="password" class="form-control mb-2" placeholder="Пароль">
    <button class="btn btn-primary">Войти</button>
</form>
<?php
if($_POST){
    $u=$conn->real_escape_string($_POST['username']);
    $p=$conn->real_escape_string($_POST['password']);
    $r=$conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if($r->num_rows){
        $user=$r->fetch_assoc();
        $_SESSION['user_id']=$user['id'];
        $_SESSION['username']=$user['username'];
        $_SESSION['role']=$user['role'];
        header("Location: index.php");
    } else echo "<p>Неверные данные</p>";
}
