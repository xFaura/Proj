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
        <a href="articles_js.php?page=1">Статьи (JS)</a>
        <a href="aboutme.php">Обо мне</a>
    </div>

    <div id="articles-container"></div>
    <div id="pagination">
        <button id="first">Первая</button>
        <button id="prev">Предыдущая</button>
        <span id="current-page">1</span>
        <button id="next">Следующая</button>
        <button id="last">Последняя</button>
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
    <?php include "php/modal.php"; ?>
</body>
<script>
    const limit = 3;
    let currentPage = 1;
    let totalPages = 1;

    function loadArticles(page) {
        fetch(`php/get_articles.php?page=${page}&limit=${limit}`)
            .then(response => response.json())
            .then(data => {
                const articlesContainer = document.getElementById('articles-container');
                articlesContainer.innerHTML = '';
                data.articles.forEach(article => {
                    articlesContainer.innerHTML += `
                        <div id="article">
                            <img src="${article.URL}" width="150px" height="153px">
                            <div id="text">${article.topic}</div>
                            <div id="read">
                                <div id="date">${article.date}</div>
                                <button id="button"><a href="articles/post_exmaple.php?id=${article.post_id}">Читать</a></button>
                            </div>
                        </div>
                    `;
                });
                totalPages = data.totalPages;
                document.getElementById('current-page').textContent = page;
            });
    }

    document.getElementById('first').addEventListener('click', () => loadArticles(1));
    document.getElementById('prev').addEventListener('click', () => {
        if (currentPage > 1) loadArticles(--currentPage);
    });
    document.getElementById('next').addEventListener('click', () => {
        if (currentPage < totalPages) loadArticles(++currentPage);
    });
    document.getElementById('last').addEventListener('click', () => loadArticles(totalPages));

    loadArticles(currentPage);
</script>
<script src="../js/timer.js"></script>
</html>