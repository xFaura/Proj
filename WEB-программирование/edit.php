<?php
    $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
    $id_post = $_GET['eid'];
    $select = ($mysql->query("SELECT * FROM `post` WHERE `post_id` = '$id_post'"))->fetch_assoc();
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" type="text/css" href="base.css"/>
        <link rel="stylesheet" type="text/css" href="edit.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <title>LOST MINI-BLOG</title> 
        
    </head>
    <body id="background">
        <div id="header"> 
            <?php include "php/LoginExit.php";?>
        </div> 
          
        <div id="main_menu">
            <a href="main.php">Главная</a>
            <a href="articles.php?page=1">Статьи</a>
            <a href="aboutme.php">Обо мне</a>
        </div>

        <div id="edit-form">
            <form method="post" action="../php/edit_post.php?eid=<?=$_GET['eid']?>" enctype="multipart/form-data">
                <input id="topic" type="text" placeholder="Название статьи" name="topic" required="true" value="<?php print_r($select['topic'])?>">
                <img id="img">
                <input id="url" type="file" placeholder="Изображение" name="file" required="true">
                <textarea id="textar" maxlength="2048" rows="6" placeholder="Текст" name="textarea" required="true"><?php print_r($select['description'])?></textarea>
                <input id="reset" type="reset" value="Сбросить">
                <input id="submit" type="submit" value="Редактировать">
            </form>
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