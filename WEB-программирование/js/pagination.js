const limit = 3; // Количество элементов на странице
let currentPage = 1;
let allData = [];

// Функция для загрузки данных с сервера
function loadData() {
    fetch('php/sort_article.php')
        .then(response => response.json())
        .then(data => {
            allData = data;
            displayPage(currentPage);
            updatePagination();
        });
}

// Функция для отображения текущей страницы
function displayPage(page) {
    const start = (page - 1) * limit;
    const end = start + limit;
    const pageData = allData.slice(start, end);

    const contentDiv = document.getElementById('content');
    contentDiv.innerHTML = '';

    pageData.forEach(post => {
        const articleDiv = document.createElement('div');
        articleDiv.id = 'article';

        const img = document.createElement('img');
        img.src = post.URL;
        img.width = 150;
        img.height = 153;

        const textDiv = document.createElement('div');
        textDiv.id = 'text';
        textDiv.textContent = post.topic;

        const readDiv = document.createElement('div');
        readDiv.id = 'read';

        const dateDiv = document.createElement('div');
        dateDiv.id = 'date';
        dateDiv.textContent = post.date;

        const button = document.createElement('button');
        button.id = 'button';
        const link = document.createElement('a');
        link.href = `articles/post_exmaple.php?id=${post.post_id}`;
        link.textContent = 'Читать';
        button.appendChild(link);

        readDiv.appendChild(dateDiv);
        readDiv.appendChild(button);

        articleDiv.appendChild(img);
        articleDiv.appendChild(textDiv);
        articleDiv.appendChild(readDiv);

        contentDiv.appendChild(articleDiv);
    });
}

// Функция для обновления навигации
function updatePagination() {
    const totalPages = Math.ceil(allData.length / limit);
    document.getElementById('current-page').textContent = currentPage;

    document.getElementById('first').disabled = currentPage === 1;
    document.getElementById('prev').disabled = currentPage === 1;
    document.getElementById('next').disabled = currentPage === totalPages;
    document.getElementById('last').disabled = currentPage === totalPages;
}

// Обработчики событий для кнопок навигации
document.getElementById('first').addEventListener('click', () => {
    currentPage = 1;
    displayPage(currentPage);
    updatePagination();
});

document.getElementById('prev').addEventListener('click', () => {
    if (currentPage > 1) {
        currentPage--;
        displayPage(currentPage);
        updatePagination();
    }
});

document.getElementById('next').addEventListener('click', () => {
    const totalPages = Math.ceil(allData.length / limit);
    if (currentPage < totalPages) {
        currentPage++;
        displayPage(currentPage);
        updatePagination();
    }
});

document.getElementById('last').addEventListener('click', () => {
    const totalPages = Math.ceil(allData.length / limit);
    currentPage = totalPages;
    displayPage(currentPage);
    updatePagination();
});

// Загрузка данных при загрузке страницы
window.addEventListener('load', loadData);