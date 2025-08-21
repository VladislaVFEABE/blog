<?php include "config.php";
$pid=(int)$_GET['post_id']; $uid=$_SESSION['user_id'];
$conn->query("DELETE FROM likes WHERE post_id=$pid AND user_id=$uid");
header("Location: post.php?id=$pid");
