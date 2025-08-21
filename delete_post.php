<?php include "config.php"; if($_SESSION['role']!='admin') exit;
$id=(int)$_GET['id'];
$conn->query("DELETE FROM posts WHERE id=$id");
header("Location: admin.php");
