import asyncio
import websockets
import json
import pymysql
from LostClient import LostClient

try:
    connection = pymysql.connect(
        host='127.0.0.1',
        user='root',
        password='Adidas21',
        database='web',
    )
    print("successfully connected...")
    print("#" * 20)

except Exception as ex:
    print("Connection refused...")
    print(ex)

# Хранилище соединений с клиентами и их номерами
clients = {}
client_id_counter = 0

async def handle_client(websocket, path):
    global client_id_counter
    client_id_counter += 1
    client_id = client_id_counter
    clients[websocket] = client_id

    print(f"Новое соединение, ID: {client_id}")

    try:
        async for message in websocket:
            print(f"Получено сообщение от клиента {client_id}: {json.dumps(message)}")

            msg = json.loads(message)
            if msg["operation"] == 0:
                login = msg["data"]
                cur = connection.cursor()
                find_log = login[5:].replace("%40", "@", 1)
                cur.execute(f"SELECT type_id FROM user WHERE email = '{find_log}'")
                user_type = cur.fetchone()[0]
                clients[websocket] = LostClient(find_log, user_type)
                print(f"Клиент успешно авторизован {login} {user_type}")
                continue

            client = clients[websocket]
            sended = False
            if msg["operation"] == 1:
                if client.rights_id == 2:
                    if msg['data'][0] == '@':
                        dir_msg_part = msg['data'][1:].split(' ', 1)
                        for k, v in clients.items():
                            if v.email == dir_msg_part[0]:
                                await k.send(json.dumps({"client_id": f"Модератор {client.email} ответил", "message": dir_msg_part[1]}))
                                await websocket.send(json.dumps(
                                    {"client_id": f"Модератор {client.email} ответил", "message": dir_msg_part[1]}))
                                sended = True
                        if not sended:
                            raise
                else:
                    for key, value in clients.items():
                        if key.open:
                            if value.rights_id == 1 and client != value:
                                continue

                            send_msg = json.dumps({"client_id": f"Клиент {client.email}", "message": msg['data']})
                            await key.send(send_msg)

    finally:
        print(f"Соединение закрыто для клиента {client_id}")
        del clients[websocket]

start_server = websockets.serve(handle_client, "localhost", 3000)

asyncio.get_event_loop().run_until_complete(start_server)
asyncio.get_event_loop().run_forever()