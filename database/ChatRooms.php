<?php

class ChatRooms
{
    private $chat_id;
    private $from_userid;
    private $to_userid;
    private $message;
    private $created_on;
    protected $connect;

    public function setChatId($chat_id)
    {
        $this->chat_id = $chat_id;
    }

    function getChatId()
    {
        return $this->chat_id;
    }

    function setFromUserId($from_userid)
    {
        $this->from_userid = $from_userid;
    }

    function getFromUserId()
    {
        return $this->from_userid;
    }

    function setToUserId($to_userid)
    {
        $this->to_userid = $to_userid;
    }

    function getToUserId()
    {
        return $this->to_userid;
    }

    function setMessage($message)
    {
        $this->message = $message;
    }

    function getMessage()
    {
        return $this->message;
    }

    function setCreatedOn($created_on)
    {
        $this->created_on = $created_on;
    }

    function getCreatedOn()
    {
        return $this->created_on;
    }

    public function __construct()
    {
        require_once(__DIR__ . "/Database_connection.php");
        $database_object = new Database_connection;
        $this->connect = $database_object->connect();
    }

    function save_chat()
    {
        $query = "
            INSERT INTO chatrooms (from_userid, to_userid, msg, created_on)
            VALUES (:from_userid, :to_userid, :msg, :created_on)
        ";

        $statement = $this->connect->prepare($query);
        $statement->bindParam(':from_userid', $this->from_userid);
        $statement->bindParam(':to_userid', $this->to_userid);
        $statement->bindParam(':msg', $this->message);
        $statement->bindParam(':created_on', $this->created_on);
        $statement->execute();
    }

    function get_chat_data_between_users($user1, $user2)
    {
        $query = "
            SELECT c.*, u.user_name AS sender_name
            FROM chatrooms c
            INNER JOIN chat_user_table u ON u.user_id = c.from_userid
            WHERE (c.from_userid = :user1 AND c.to_userid = :user2)
               OR (c.from_userid = :user2 AND c.to_userid = :user1)
            ORDER BY c.id ASC
        ";

        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user1', $user1);
        $statement->bindParam(':user2', $user2);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    function get_all_chat_data()
    {
        $query = "
            SELECT c.*, u.user_name AS sender_name
            FROM chatrooms c
            INNER JOIN chat_user_table u ON u.user_id = c.from_userid
            ORDER BY c.id ASC
        ";

        $statement = $this->connect->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    function get_last_message_between_users($user1, $user2)
    {
        $query = "
            SELECT msg, created_on FROM chatrooms
            WHERE (from_userid = :user1 AND to_userid = :user2)
               OR (from_userid = :user2 AND to_userid = :user1)
            ORDER BY id DESC
            LIMIT 1
        ";

        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user1', $user1);
        $statement->bindParam(':user2', $user2);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }
}
