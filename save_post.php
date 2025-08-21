<?php include "config.php";
if(empty($_SESSION['user_id'])) exit;
$title=$conn->real_escape_string($_POST['title']);
$content=$conn->real_escape_string($_POST['content']);
$uid=$_SESSION['user_id'];
$conn->query("INSERT INTO posts (user_id,title,content) VALUES ($uid,'$title','$content')");
header("Location: index.php");
