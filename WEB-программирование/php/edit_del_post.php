<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $post = $_GET['did'];
    $mysql->query("DELETE FROM `like` WHERE `post_id` = '$post'");
    $mysql->query("DELETE FROM `post` WHERE `post_id` = '$post'");
    $mysql->close();
    header("Location: ../articles.php");
?>