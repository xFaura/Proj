<?php
    $surname = 'Пусто';
    $name = 'Пусто';
    $patronymic = 'Пусто';
    $code = 'Пусто';
    $email = 'Пусто';
    $password = 'Пусто';

    if (isset($_POST['surname']))
    {
        $surname = $_POST['surname'];
    }
    if (isset($_POST['name']))
    {
        $name = $_POST['name'];
    }
    if (isset($_POST['patronymic']))
    {
        $patronymic = $_POST['patronymic'];
    }
    if (isset($_POST['code']))
    {
        $code = $_POST['code'];
    }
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
    $mysql->query("INSERT INTO `user` (`surname`, `name`, `patronymic`, `email`, `password`, `type_id`) 
    VALUES ('$surname', '$name', '$patronymic', '$email', '$password', 1)");
    $mysql->close();

    header("Location: ../main.php");
?>