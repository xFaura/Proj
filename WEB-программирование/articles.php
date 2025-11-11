<!<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <link rel="stylesheet" type="text/css" href="base.css"/>
        <link rel="stylesheet" type="text/css" href="articles.css"/>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <title>LOST MINI-BLOG</title> 
        
    </head>
    <body id="background">
        <div id="header">
            <?php include "php/LoginExit.php";?>
        </div>

        <div class="timer">
            <div class="timer__items">
                <div class="timer__item timer__days">00</div>
                <div class="timer__item timer__hours">00</div>
                <div class="timer__item timer__minutes">00</div>
                <div class="timer__item timer__seconds">00</div>
            </div>
        </div>
          
        <div id="main_menu">
            <a href="main.php">Главная</a>
            <a href="articles.php?page=1">Статьи</a>
            <a href="aboutme.php">Обо мне</a>
        </div>

        <?php include "php/sort_article.php"; ?>
        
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
        <?php include "php/modal.php"; ?>
    </body>
    <script>
        document.getElementById("open-modal-btn").addEventListener("click", function() {
            document.getElementById("my-modal").classList.add("open");
        })

        document.getElementById("close-my-modal-btn").addEventListener("click", function() {
            document.getElementById("my-modal").classList.remove("open");
        })

        window.addEventListener('keydown', (e) => {
            if (e.key === "Escape") {
                document.getElementById("my-modal").classList.remove("open");
            }
        });

        document.querySelector("#my-modal .modal__box").addEventListener('click', event => {
            event._isClickWithInModal = true;
        });
        document.getElementById("my-modal").addEventListener('click', event => {
            if (event._isClickWithInModal) return;
            event.currentTarget.classList.remove('open');
        });
    </script>
    <script src="../js/timer.js"></script>
</html>