<?php
    $email = 'Пусто';
    $password = 'Пусто';

    if (isset($_POST['email']))
    {
        $email = $_POST['email'];
    }
    if (isset($_POST['password']))
    {
        $password = $_POST['password'];
    }

    $password = md5($password."lslllfssflflfpwrwwq");

    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $result = $mysql->query("SELECT * FROM `user` WHERE `email` = '$email' AND `password` = '$password'");
    $user = $result->fetch_assoc();
   
    setcookie('user', $user['email'], time() + 3600, "/");
    
    $mysql->close();
    header("Location: ../main.php");
?>