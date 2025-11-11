<!DOCTYPE html>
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
        <a href="articles_ajax.php?page=1">Статьи (AJAX)</a>
        <a href="aboutme.php">Обо мне</a>
    </div>

    <div id="articles-container"></div>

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
    const limit = 3;
    let currentPage = 1;
    let totalPages = 1;
    let isLoading = false;

    function loadArticles(page) {
        if (isLoading) return;
        isLoading = true;

        const xhr = new XMLHttpRequest();
        xhr.open('GET', `php/get_articles.php?page=${page}&limit=${limit}`, true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                const articlesContainer = document.getElementById('articles-container');
                const articles = data.articles;

                // Добавляем новые элементы в конец
                articles.forEach(article => {
                    const articleElement = document.createElement('div');
                    articleElement.id = 'article';
                    articleElement.innerHTML = `
                        <img src="${article.URL}" width="150px" height="153px">
                        <div id="text">${article.topic}</div>
                        <div id="read">
                            <div id="date">${article.date}</div>
                            <button id="button"><a href="articles/post_exmaple.php?id=${article.post_id}">Читать</a></button>
                        </div>
                    `;
                    articlesContainer.appendChild(articleElement);
                });

                totalPages = data.totalPages;
                currentPage = page;
                isLoading = false;
            }
        };
        xhr.send();
    }

    window.addEventListener('scroll', () => {
        if (isLoading) return;
        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
            if (currentPage < totalPages) {
                loadArticles(++currentPage);
            }
        }
    });

    loadArticles(currentPage);
</script>
<script src="../js/timer.js"></script>
</html>