const socket = new WebSocket('ws://localhost:3000');

socket.onopen = () => {
  console.log('Соединение установлено');
};

socket.onmessage = (event) => {
  const messageData = JSON.parse(event.data);
  const clientId = messageData.client_id;
  const message = messageData.message;

  // Создаем вкладку для каждого клиента, если ее еще нет
  if (!document.getElementById(`chat-${clientId}`)) {
    const tab = document.createElement('div');
    tab.id = `chat-${clientId}`;
    tab.innerHTML = `<h3>Чат с клиентом ${clientId}</h3><div id="chat-${clientId}-content"></div><input type="text" id="message-${clientId}" placeholder="Введите сообщение"><button id="send-${clientId}">Отправить</button>`;
    document.body.appendChild(tab);

    document.getElementById(`send-${clientId}`).addEventListener('click', () => {
      const replyMessage = document.getElementById(`message-${clientId}`).value;
      socket.send(JSON.stringify({client_id: 'admin', message: replyMessage, recipient_id: clientId}));
      document.getElementById(`message-${clientId}`).value = '';
    });
  }

  // Добавляем сообщение в соответствующую вкладку
  const chatContent = document.getElementById(`chat-${clientId}-content`);
  chatContent.innerHTML += `<p><strong>Клиент ${clientId}:</strong> ${message}</p>`;
  chatContent.scrollTop = chatContent.scrollHeight;
};

socket.onclose = () => {
  console.log('Соединение закрыто');
};