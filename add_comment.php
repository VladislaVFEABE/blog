<?php include "config.php";
if(empty($_SESSION['user_id'])) exit;
$pid=(int)$_POST['post_id'];
$msg=$conn->real_escape_string($_POST['message']);
$uid=$_SESSION['user_id'];
$conn->query("INSERT INTO comments (post_id,user_id,message) VALUES ($pid,$uid,'$msg')");
header("Location: post.php?id=$pid");
