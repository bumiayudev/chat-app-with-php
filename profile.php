<?php

session_start();

if (!isset($_SESSION['user_data'])) {
    header('location:index.php');
    exit;
}

require_once('database/ChatUser.php');

$user_object = new ChatUser;

$login_user_id = '';
$user_info = [];

foreach ($_SESSION['user_data'] as $key => $value) {
    $login_user_id = $value['id'];
}

$user_object->setUserId($login_user_id);
$user_info = $user_object->get_user_data_by_id();

$success_message = '';
$error = '';

if (isset($_POST['update_profile'])) {
    $user_object->setUserId($login_user_id);
    $user_object->setUserName($_POST['user_name']);

    if ($user_object->update_user_profile()) {
        $_SESSION['user_data'][$login_user_id]['name'] = $_POST['user_name'];
        $success_message = 'Profile updated successfully';
        $user_info = $user_object->get_user_data_by_id();
    } else {
        $error = 'Something went wrong, try again';
    }
}

if (isset($_POST['update_password'])) {
    if ($_POST['new_password'] === $_POST['confirm_password']) {
        $hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $query = "UPDATE chat_user_table SET user_password = :user_password WHERE user_id = :user_id";
        $statement = $user_object->connect->prepare($query);
        $statement->bindParam(':user_password', $hashed_password);
        $statement->bindParam(':user_id', $login_user_id);

        if ($statement->execute()) {
            $success_message = 'Password updated successfully';
        } else {
            $error = 'Something went wrong, try again';
        }
    } else {
        $error = 'Password and confirm password do not match';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Profile | PHP Chat Application using Websocket</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    <div class="container">
        <br /><br />
        <h1 class="text-center">Edit Profile</h1>
        <div class="row justify-content-md-center mt-5">
            <div class="col-md-6">
                <?php if ($success_message != ''): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                <?php if ($error != ''): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-header">Profile Information</div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <img src="<?php echo $user_info['user_profile']; ?>" width="100" class="rounded-circle img-thumbnail" />
                        </div>
                        <form method="post">
                            <div class="form-group mb-3">
                                <label>Name</label>
                                <input type="text" name="user_name" class="form-control" value="<?php echo $user_info['user_name']; ?>" required />
                            </div>
                            <div class="form-group mb-3">
                                <label>Email (cannot be changed)</label>
                                <input type="email" class="form-control" value="<?php echo $user_info['user_email']; ?>" disabled />
                            </div>
                            <div class="text-center">
                                <input type="submit" name="update_profile" class="btn btn-primary" value="Update Profile" />
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">Change Password</div>
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group mb-3">
                                <label>New Password</label>
                                <input type="password" name="new_password" class="form-control" minlength="6" required />
                            </div>
                            <div class="form-group mb-3">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" minlength="6" required />
                            </div>
                            <div class="text-center">
                                <input type="submit" name="update_password" class="btn btn-warning" value="Update Password" />
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center">
                    <a href="chatroom.php" class="btn btn-secondary">Back to Chat Room</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
