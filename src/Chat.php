<?php

namespace MyApp;
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

require dirname(__DIR__) . "/database/ChatUser.php";
require dirname(__DIR__) . "/database/ChatRooms.php";

class Chat implements MessageComponentInterface {
    protected $clients;
    protected $userMap;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->userMap = [];
        echo "Chat WebSocket Server Started\n";
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $data = json_decode($msg, true);

        if (!is_array($data)) {
            return;
        }

        if (isset($data['type']) && $data['type'] === 'register') {
            $userId = intval($data['userId']);
            $this->userMap[$from->resourceId] = $userId;

            echo "User {$userId} registered on connection {$from->resourceId}\n";

            $this->broadcastUserList();
            return;
        }

        if (!isset($data['userId']) || !isset($data['toUserId']) || !isset($data['msg'])) {
            return;
        }

        $fromUserId = intval($data['userId']);
        $toUserId = intval($data['toUserId']);
        $message = $data['msg'];

        if (empty($message) || $fromUserId <= 0 || $toUserId <= 0) {
            return;
        }

        $chat_object = new \ChatRooms;
        $chat_object->setFromUserId($fromUserId);
        $chat_object->setToUserId($toUserId);
        $chat_object->setMessage($message);
        $chat_object->setCreatedOn(date("Y-m-d H:i:s"));
        $chat_object->save_chat();

        $user_object = new \ChatUser;
        $user_object->setUserId($fromUserId);
        $user_data = $user_object->get_user_data_by_id();
        $user_name = $user_data['user_name'];

        $response = [
            'fromUserId' => $fromUserId,
            'toUserId'   => $toUserId,
            'from'       => $user_name,
            'msg'        => $message,
            'dt'         => date("d-m-Y H:i:s"),
        ];

        foreach ($this->clients as $client) {
            $clientUserId = isset($this->userMap[$client->resourceId]) ? $this->userMap[$client->resourceId] : 0;

            if ($clientUserId === $fromUserId || $clientUserId === $toUserId) {
                if ($clientUserId === $fromUserId) {
                    $response['from'] = 'Me';
                } else {
                    $response['from'] = $user_name;
                }
                $client->send(json_encode($response));
            }
        }
    }

    public function onClose(ConnectionInterface $conn) {
        unset($this->userMap[$conn->resourceId]);
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";

        $this->broadcastUserList();
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    protected function broadcastUserList() {
        $onlineUsers = array_values($this->userMap);

        $response = [
            'type'         => 'user_list',
            'onlineUsers'  => $onlineUsers,
        ];

        foreach ($this->clients as $client) {
            $client->send(json_encode($response));
        }
    }
}
