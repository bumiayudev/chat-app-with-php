<?php

class ChatUser
{
    private $user_id;
    private $user_name;
    private $user_email;
    private $user_password;
    private $user_profile;
    private $user_status;
    private $user_created_on;
    private $user_verification_code;
    private $user_login_status;
    public $connect;

    public function __construct()
    {
        require_once(__DIR__ . "/Database_connection.php");
        $database_object = new Database_connection;
        $this->connect = $database_object->connect();
    }

    function setUserId($user_id)
    {
        $this->user_id = $user_id;
    }

    function getUserId()
    {
        return $this->user_id;
    }

    function setUserName($user_name)
    {
        $this->user_name = $user_name;
    }

    function getUserName()
    {
        return $this->user_name;
    }

    function setUserEmail($user_email)
    {
        $this->user_email = $user_email;
    }

    function getUserEmail()
    {
        return $this->user_email;
    }

    function setUserPassword($user_password)
    {
        $this->user_password = $user_password;
    }

    function getUserPassword()
    {
        return $this->user_password;
    }

    function setUserProfile($user_profile)
    {
        $this->user_profile = $user_profile;
    }

    function getUserProfile()
    {
        return $this->user_profile;
    }

    function setUserStatus($user_status)
    {
        $this->user_status = $user_status;
    }

    function getUserStatus()
    {
        return $this->user_status;
    }

    function setUserCreatedOn($user_created_on)
    {
        $this->user_created_on = $user_created_on;
    }

    function getUserCreatedOn()
    {
        return $this->user_created_on;
    }

    function setUserVerivicationCode($user_verification_code)
    {
        $this->user_verification_code = $user_verification_code;
    }

    function setUserVerificationCode($user_verification_code)
    {
        $this->user_verification_code = $user_verification_code;
    }

    function getUserVerificationCode()
    {
        return $this->user_verification_code;
    }

    function setUserLoginStatus($user_login_status)
    {
        $this->user_login_status = $user_login_status;
    }

    function getUserLoginStatus()
    {
        return $this->user_login_status;
    }

    function make_avatar($character)
    {
        $colors = [
            [231, 76, 60],
            [46, 204, 113],
            [52, 152, 219],
            [155, 89, 182],
            [241, 196, 15],
            [230, 126, 34],
            [26, 188, 156],
            [44, 62, 80],
            [127, 140, 141],
            [192, 57, 43],
        ];
        $color = $colors[array_rand($colors)];
        $r = $color[0];
        $g = $color[1];
        $b = $color[2];

        if (!is_dir(__DIR__ . '/../images')) {
            mkdir(__DIR__ . '/../images', 0755, true);
        }

        $path = 'images/' . time() . '_' . rand(1000, 9999) . '.svg';
        $full_path = __DIR__ . '/../' . $path;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200">';
        $svg .= '<rect width="200" height="200" fill="rgb(' . $r . ',' . $g . ',' . $b . ')"/>';
        $svg .= '<text x="100" y="120" font-family="Arial, sans-serif" font-size="100" fill="white" text-anchor="middle">' . htmlspecialchars($character) . '</text>';
        $svg .= '</svg>';

        file_put_contents($full_path, $svg);

        return $path;
    }

    function get_user_data_by_email()
    {
        $query = "SELECT * FROM chat_user_table WHERE user_email = :user_email";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_email', $this->user_email);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    function get_user_data_by_id()
    {
        $query = "SELECT * FROM chat_user_table WHERE user_id = :user_id";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_id', $this->user_id);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    function get_user_all_data()
    {
        $query = "SELECT * FROM chat_user_table ORDER BY user_created_on ASC";
        $statement = $this->connect->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    function save_data()
    {
        $query = "
            INSERT INTO chat_user_table(user_name, user_email, user_password, user_profile, user_status, user_created_on, user_verification_code, user_login_status)
            VALUES(:user_name, :user_email, :user_password, :user_profile, :user_status, :user_created_on, :user_verification_code, :user_login_status)
        ";

        $statement = $this->connect->prepare($query);

        $statement->bindParam(':user_name', $this->user_name);
        $statement->bindParam(':user_email', $this->user_email);
        $statement->bindParam(':user_password', $this->user_password);
        $statement->bindParam(':user_profile', $this->user_profile);
        $statement->bindParam(':user_status', $this->user_status);
        $statement->bindParam(':user_created_on', $this->user_created_on);
        $statement->bindParam(':user_verification_code', $this->user_verification_code);
        $statement->bindParam(':user_login_status', $this->user_login_status);

        if ($statement->execute()) {
            return true;
        } else {
            return false;
        }
    }

    function update_user_login_data()
    {
        $query = "UPDATE chat_user_table SET user_login_status = :user_login_status WHERE user_id = :user_id";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_login_status', $this->user_login_status);
        $statement->bindParam(':user_id', $this->user_id);
        if ($statement->execute()) {
            return true;
        } else {
            return false;
        }
    }

    function is_valid_email_verification_code()
    {
        $query = "SELECT * FROM chat_user_table WHERE user_verification_code = :user_verification_code";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_verification_code', $this->user_verification_code);
        $statement->execute();
        $user_data = $statement->fetch(PDO::FETCH_ASSOC);
        if (is_array($user_data) && count($user_data) > 0) {
            return true;
        }
        return false;
    }

    function enable_user_account()
    {
        $query = "UPDATE chat_user_table SET user_status = :user_status WHERE user_verification_code = :user_verification_code";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_status', $this->user_status);
        $statement->bindParam(':user_verification_code', $this->user_verification_code);
        if ($statement->execute()) {
            return true;
        } else {
            return false;
        }
    }

    function update_user_profile()
    {
        $query = "UPDATE chat_user_table SET user_name = :user_name WHERE user_id = :user_id";
        $statement = $this->connect->prepare($query);
        $statement->bindParam(':user_name', $this->user_name);
        $statement->bindParam(':user_id', $this->user_id);
        if ($statement->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
