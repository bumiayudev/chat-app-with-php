<?php

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_data'])) {
    echo json_encode(['status' => 0, 'message' => 'Not logged in']);
    exit;
}

require_once('database/ChatRooms.php');

$chat_rooms = new ChatRooms;

if (isset($_POST['action']) && $_POST['action'] === 'load_chat') {
    $from_user = intval($_POST['from_user']);
    $to_user = intval($_POST['to_user']);

    if ($from_user > 0 && $to_user > 0) {
        $chat_data = $chat_rooms->get_chat_data_between_users($from_user, $to_user);
        echo json_encode(['status' => 1, 'data' => $chat_data]);
    } else {
        echo json_encode(['status' => 0, 'message' => 'Invalid user IDs']);
    }
} else {
    echo json_encode(['status' => 0, 'message' => 'Invalid action']);
}
