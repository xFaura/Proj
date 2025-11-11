const socket = new WebSocket('ws://localhost:3000');

    socket.onopen = () => {
      console.log('Соединение установлено');
      const msg = {
        operation: 0,
        data: document.cookie
      };
      socket.send(JSON.stringify(msg));
    };

    socket.onmessage = (event) => {
      const chat = document.getElementById('chat');
      const messageData = JSON.parse(event.data);
      chat.innerHTML += `<p><strong>${messageData.client_id}:</strong> ${messageData.message}</p>`;
      chat.scrollTop = chat.scrollHeight;
    };

    socket.onclose = () => {
      console.log('Соединение закрыто');
    };

    document.getElementById('send').addEventListener('click', () => {
      const msg = {
        operation: 1,
        data: document.getElementById('message').value
      };
      socket.send(JSON.stringify(msg));
      document.getElementById('message').value = '';
    });


    