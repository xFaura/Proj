const express = require('express');
const http = require('http');
const WebSocket = require('ws');

const app = express();
const server = http.createServer(app);
const wss = new WebSocket.Server({ server });

// Хранилище для подключенных клиентов
const clients = new Set();

wss.on('connection', (ws) => {
    console.log('Новое подключение');
    clients.add(ws);

    ws.on('message', (message) => {
        console.log(`Получено сообщение: ${message}`);

        // Отправка сообщения всем клиентам
        clients.forEach((client) => {
            if (client.readyState === WebSocket.OPEN) {
                client.send(message);
            }
        });
    });

    ws.on('close', () => {
        console.log('Подключение закрыто');
        clients.delete(ws);
    });
});

server.listen(8080, () => {
    console.log('Сервер запущен на порту 8080');
});