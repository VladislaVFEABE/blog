<?php
session_start();
$conn = new mysqli("localhost", "root", "", "blogdb");
if($conn->connect_error) die("Ошибка: ".$conn->connect_error);
?>
