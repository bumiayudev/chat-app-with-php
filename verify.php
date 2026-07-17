<?php

session_start();

$error = '';

if (isset($_GET['code'])) {
    require_once('database/ChatUser.php');

    $user_object = new ChatUser;
    $user_object->setUserVerificationCode($_GET['code']);

    if ($user_object->is_valid_email_verification_code()) {
        $user_object->setUserStatus('Enable');

        if ($user_object->enable_user_account()) {
            $_SESSION['success_message'] = 'Your email has been verified. You can now login.';
            header('location:index.php');
            exit;
        } else {
            $error = 'Something went wrong, try again.';
        }
    } else {
        $error = 'Invalid verification code.';
    }
} else {
    $error = 'No verification code provided.';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Email Verify | PHP Chat Application using Websocket</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    <div class="container">
        <br /><br />
        <h1 class="text-center">PHP Chat Application using WebSocket</h1>
        <div class="row justify-content-md-center">
            <div class="col col-md-4 mt-5">
                <?php if ($error != ''): ?>
                    <div class="alert alert-danger">
                        <h5><?php echo $error; ?></h5>
                        <a href="index.php" class="btn btn-primary mt-2">Back to Login</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
