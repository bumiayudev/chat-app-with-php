<?php

session_start();

if (isset($_SESSION['user_data'])) {
    header('location:chatroom.php');
    exit;
}

$error = '';
$success_message = '';

if (isset($_POST["register"])) {
    require_once('database/ChatUser.php');

    $user_object = new ChatUser;
    $user_object->setUserName($_POST['user_name']);
    $user_object->setUserEmail($_POST['user_email']);
    $user_object->setUserPassword(password_hash($_POST['user_password'], PASSWORD_DEFAULT));
    $user_object->setUserProfile($user_object->make_avatar(strtoupper($_POST['user_name'][0])));
    $user_object->setUserStatus('Enable');
    $user_object->setUserCreatedOn(date('Y-m-d H:i:s'));
    $user_object->setUserVerificationCode(md5(uniqid()));
    $user_object->setUserLoginStatus('Logout');

    $existing_user = $user_object->get_user_data_by_email();

    if (is_array($existing_user) && count($existing_user) > 0) {
        $error = 'This Email Already Registered';
    } else {
        if ($user_object->save_data()) {
            $_SESSION['success_message'] = 'Registration successful! You can now login.';
            header('location:index.php');
            exit;
        } else {
            $error = 'Something went wrong, try again';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register | PHP Chat Application using Websocket</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/src/parsley.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
</head>

<body>
    <div class="container">
        <br /><br />
        <h1 class="text-center">Chat Application in PHP & MySQL using WebSocket - Register</h1>
        <div class="row justify-content-md-center">
            <div class="col col-md-4 mt-5">
                <?php
                if ($error != '') {
                    echo '<div class="alert alert-warning">' . $error . '</div>';
                }
                if ($success_message != '') {
                    echo '<div class="alert alert-success">' . $success_message . '</div>';
                }
                ?>
                <div class="card">
                    <div class="card-header">Register</div>
                    <div class="card-body">
                        <form method="post" id="register_form">
                            <div class="form-group mb-3">
                                <label>Enter Your Name</label>
                                <input type="text" name="user_name" id="user_name" class="form-control" required />
                            </div>
                            <div class="form-group mb-3">
                                <label>Enter Your Email</label>
                                <input type="email" name="user_email" id="user_email" class="form-control" required />
                            </div>
                            <div class="form-group mb-3">
                                <label>Enter Your Password</label>
                                <input type="password" name="user_password" id="user_password" class="form-control" minlength="6" required />
                            </div>
                            <div class="form-group text-center">
                                <input type="submit" name="register" class="btn btn-success" value="Register" />
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="index.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script>
$(document).ready(function(){
    $('#register_form').parsley();
});
</script>
