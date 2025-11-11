<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $result = $mysql->query("SELECT * FROM `post`");
    foreach ($result as $res) {
        if ($res['post_id'] == $_GET['id']) {
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" type="text/css" href="../base.css"/>
        <link rel="stylesheet" type="text/css" href="post_example.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <title>LOST MINI-BLOG</title> 
        
    </head>
    <body id="background">
        <div id="header">
            <?php include "../php/LoginExit.php";?>
        </div> 
          
        <div id="main_menu">
            <a href="../main.php">Главная</a>
            <a href="../articles.php?page=1">Статьи</a>
            <a href="../aboutme.php">Обо мне</a>
        </div>

        <p style="font-family: Paint Peel Cyr; color:white; font-size: 32px; margin-left: 26px;"><?=$res['topic']?></p>
        <div>
            <?php include "../php/like.php"; ?>
        </div>
        <div id="back">
            <button id="button"><a href="../articles.php?page=1">Назад</a></button>
        </div>

        <div id="about_me">
            <img style="padding: 30px 30px 30px 30px; float: left" width="512" height="512" src="../<?=$res['URL']?>" alt="Кирилл Архипин"/>
            <p style="padding: 12px 0px 0px 0px; color: white; float: inline-start"><?=$res['description']?></p>
        </div>

        <div id="footer">
            <b>Основная информация:</b>
            <p>djddjdj</p>
            <p>djjdjdd</p>
            <p>djddjjd</p>
            <div id="footer_refs">
                <b>Контактная информация</b>
                <ul>
                    <p><li><a href="https://t.me/arkhipinkirill">Telegram</a></li></p>
                    <p><li><a href="https://vk.com/arkhipinkirill">VK</a></li></p>
                    <p><li>arkhipinkirill@gmail.com</li></p>
                </ul>
            </div>
        </div>
    </body>
</html>
<?php break;} 
else {continue;}}?>