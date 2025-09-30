<?php
$db_name = 'mysql:host=localhost;dbname=world;charset=utf8mb4';
$user_name = 'root';
$user_password = '123456';

$conn = new PDO($db_name, $user_name, $user_password);
?>