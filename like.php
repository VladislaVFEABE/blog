<?php include "config.php";
$pid=(int)$_GET['post_id']; $uid=$_SESSION['user_id'];
$conn->query("INSERT IGNORE INTO likes (post_id,user_id) VALUES ($pid,$uid)");
header("Location: post.php?id=$pid");
