<?php include "header.php"; ?>
<h2>Регистрация</h2>
<form method="post">
    <input type="text" name="username" class="form-control mb-2" placeholder="Логин">
    <input type="password" name="password" class="form-control mb-2" placeholder="Пароль">
    <button class="btn btn-success">Зарегистрироваться</button>
</form>
<?php
if($_POST){
    $u=$conn->real_escape_string($_POST['username']);
    $p=$conn->real_escape_string($_POST['password']);
    $conn->query("INSERT INTO users (username,password) VALUES ('$u','$p')");
    echo "Регистрация успешна! <a href='login.php'>Войти</a>";
}
