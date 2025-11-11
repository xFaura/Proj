<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" type="text/css" href="base.css"/>
        <link rel="stylesheet" type="text/css" href="main.css"/>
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

        <div id="fixed_block">
            <img src="assets/Кирилл (обо мне).jpg" width="150px" height="153px">
            <div id="text" style="margin: -155px 176px;">
                закрепленный блок с сообщением для читателя
            </div>
        </div>
        
        <div id="readable_post">
            <img src="assets/Кирилл (обо мне).jpg" width="150px" height="153px">
            <h2>Самый читаемый пост</h2>
            <div id="text" style="margin: -155px 176px">
                Самый читаемый пост
            </div>
        </div>

        <div id="popular_post">
            <img src="assets/Кирилл (обо мне).jpg" width="150px" height="153px">
            <h2>Самый популярный пост</h2>
            <div id="text" style="margin: -155px 176px">
                Самый популярный пост
            </div>
        </div>

        <div id="last_post">
            <img src="assets/Кирилл (обо мне).jpg" width="150px" height="153px">
            <h2>Самый последний пост</h2>
            <div id="text" style="margin: -155px 176px">
                Самый последний пост
            </div>
        </div>

        <?php
            $mysql = new mysqli('127.0.0.1', 'root', 'Adidas21', 'web');
            $result = $mysql->query("SELECT * FROM `user_type`");
            if (isset($_COOKIE["user"])) { ?>
            <div id="chat"></div>
            <input type="text" id="message" placeholder="Введите сообщение">
            <button id="send">Отправить</button> 
        <?php } ?>
            

        <script src="chat.js"></script>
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