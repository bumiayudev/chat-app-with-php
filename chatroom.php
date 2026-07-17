<?php
session_start();

if (!isset($_SESSION['user_data'])) {
    header('location:index.php');
    exit;
}

require('database/ChatUser.php');
require('database/ChatRooms.php');

$user_object = new ChatUser;
$user_data = $user_object->get_user_all_data();

$login_user_id = '';
foreach ($_SESSION['user_data'] as $key => $value) {
    $login_user_id = $value['id'];
}

$chat_rooms = new ChatRooms;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chat Application - Private Chat</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style type="text/css">
        html, body {
            height: 100%;
            width: 100%;
            margin: 0;
        }
        #messages_area {
            height: 480px;
            overflow-y: auto;
            background-color: #e6e6e6;
        }
        .msg-me {
            justify-content: flex-end;
        }
        .msg-other {
            justify-content: flex-start;
        }
        #no_chat_selected {
            height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e6e6e6;
            color: #999;
        }
        .user-item {
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .user-item:hover {
            background-color: #f0f0f0;
        }
        .user-item.active {
            background-color: #d1ecf1;
            border-left: 4px solid #0d6efd;
        }
        .online-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }
        .online-dot.online {
            background-color: #28a745;
        }
        .offline-dot {
            background-color: #dc3545;
        }
        .chat-header {
            background-color: #0d6efd;
            color: white;
            padding: 10px 15px;
            border-radius: 6px 6px 0 0;
        }
        .chat-input-wrapper {
            position: relative;
            display: flex;
            align-items: flex-end;
            background: #fff;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            padding: 6px 8px;
            transition: border-color 0.2s;
        }
        .chat-input-wrapper:focus-within {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
        .chat-input-wrapper textarea {
            flex: 1;
            border: none;
            outline: none;
            resize: none;
            min-height: 20px;
            max-height: 120px;
            line-height: 1.4;
            padding: 0;
            background: transparent;
        }
        #send_btn {
            display: none;
            background: #0d6efd;
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            margin-left: 8px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.15s;
            align-items: center;
            justify-content: center;
        }
        #send_btn:hover {
            background: #0b5ed7;
            transform: scale(1.08);
        }
        #send_btn.visible {
            display: flex;
        }
    </style>
</head>
<body>
    <div class="container-fluid px-4">
        <br />
        <h3 class="text-center">Chat Application - Private Messaging</h3>
        <br />
        <div class="row">
            <!-- Chat Area -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header chat-header" id="chat_header">
                        <h5 class="mb-0" id="chat_title">Select a user to start chatting</h5>
                    </div>

                    <!-- No chat selected -->
                    <div id="no_chat_selected">
                        <div class="text-center">
                            <i class="fa fa-comments fa-3x mb-3"></i>
                            <h5>Click on a user from the list to start chatting</h5>
                        </div>
                    </div>

                    <!-- Messages area (hidden initially) -->
                    <div class="card-body" id="messages_area" style="display:none;"></div>
                </div>

                <!-- Message form (hidden initially) -->
                <div id="chat_form_container" style="display:none;">
                    <form id="chat_form" class="mt-2">
                        <div class="chat-input-wrapper mb-3">
                            <textarea id="chat_message" name="chat_message" rows="1" placeholder="Type your message..." maxlength="1000" required></textarea>
                            <button type="submit" name="send" id="send_btn">
                                <i class="fa fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <input type="hidden" name="login_user_id" id="login_user_id" value="<?php echo $login_user_id; ?>" />

                <!-- Current user info -->
                <?php foreach ($_SESSION['user_data'] as $key => $value): ?>
                <div class="mt-3 mb-3 text-center">
                    <img src="<?php echo $value['profile']; ?>" width="80" class="img-fluid rounded-circle img-thumbnail" />
                    <h5 class="mt-2"><?php echo htmlspecialchars($value['name']); ?></h5>
                    <a href="profile.php" class="btn btn-secondary btn-sm mt-1">Edit Profile</a>
                    <input type="button" class="btn btn-danger btn-sm mt-1" name="logout" id="logout" value="Logout" />
                </div>
                <?php endforeach; ?>

                <!-- User List -->
                <div class="card mt-3">
                    <div class="card-header">
                        <i class="fa fa-users"></i> User List
                        <span class="badge bg-success float-end" id="online_count">0</span>
                    </div>
                    <div class="card-body p-0" id="user_list" style="max-height:350px; overflow-y:auto;">
                        <div class="list-group list-group-flush">
                        <?php
                        if (count($user_data) > 0) {
                            foreach ($user_data as $user) {
                                if ($user['user_id'] != $login_user_id) {
                                    $last_msg = $chat_rooms->get_last_message_between_users($login_user_id, $user['user_id']);
                                    $last_msg_text = $last_msg ? $last_msg['msg'] : 'No messages yet';
                                    if ($last_msg && strlen($last_msg_text) > 25) {
                                        $last_msg_text = substr($last_msg_text, 0, 25) . '...';
                                    }
                                    $last_msg_time = $last_msg ? date('d M H:i', strtotime($last_msg['created_on'])) : '';

                                    echo '
                                    <a class="list-group-item list-group-item-action user-item" data-user-id="' . $user['user_id'] . '" data-user-name="' . htmlspecialchars($user['user_name']) . '" data-user-profile="' . $user['user_profile'] . '">
                                        <div class="d-flex align-items-center">
                                            <img src="' . $user["user_profile"] . '" class="rounded-circle me-2" width="40" height="40" />
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <strong class="user-name">' . htmlspecialchars($user["user_name"]) . '</strong>
                                                    <span class="online-dot offline-dot" id="status_' . $user['user_id'] . '"></span>
                                                </div>
                                                <small class="text-muted last-msg" id="last_msg_' . $user['user_id'] . '">' . htmlspecialchars($last_msg_text) . '</small>
                                                <small class="text-muted float-end" id="last_time_' . $user['user_id'] . '">' . $last_msg_time . '</small>
                                            </div>
                                        </div>
                                    </a>
                                    ';
                                }
                            }
                        }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script type="text/javascript">
$(document).ready(function(){
    var conn = new WebSocket('ws://localhost:8080');
    var currentChatUserId = null;
    var myUserId = parseInt($('#login_user_id').val());

    // Auto-resize textarea and toggle send button
    $('#chat_message').on('input', function() {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 120) + 'px';

        if ($(this).val().trim().length > 0) {
            $('#send_btn').addClass('visible');
        } else {
            $('#send_btn').removeClass('visible');
        }
    });

    // Enter to send, Shift+Enter for newline
    $('#chat_message').on('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if ($(this).val().trim().length > 0) {
                $('#chat_form').submit();
            }
        }
    });

    conn.onopen = function(e) {
        console.log("WebSocket connected!");
        conn.send(JSON.stringify({
            type: 'register',
            userId: myUserId
        }));
    };

    conn.onerror = function(e) {
        console.log("WebSocket error: ", e);
        alert('Cannot connect to chat server. Please make sure the WebSocket server is running on port 8080.');
    };

    conn.onmessage = function(e) {
        var data = JSON.parse(e.data);

        if (data.type === 'user_list') {
            updateUserStatuses(data.onlineUsers);
            return;
        }

        if (data.fromUserId == currentChatUserId || data.toUserId == currentChatUserId) {
            var row_class = '';
            var bg_class = '';

            if (data.from === 'Me') {
                row_class = 'msg-me';
                bg_class = 'alert-primary';
            } else {
                row_class = 'msg-other';
                bg_class = 'alert-success';
            }

            var html_data = "<div class='d-flex " + row_class + " mb-2'><div class='col-sm-8'><div class='shadow-sm alert " + bg_class + " mb-0 py-2'><b>" + data.from + " - </b>" + escapeHtml(data.msg) + "<div class='text-end'><small><i>" + data.dt + "</i></small></div></div></div></div>";

            $('#messages_area').append(html_data);
            $('#messages_area').scrollTop($('#messages_area')[0].scrollHeight);
            $('#chat_message').val('').trigger('input');
        }

        updateLastMessage(data);
    };

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    function updateUserStatuses(onlineUsers) {
        var onlineCount = 0;
        $('.user-item').each(function() {
            var uid = $(this).data('user-id');
            var $status = $('#status_' + uid);
            if (onlineUsers.indexOf(uid) !== -1) {
                $status.removeClass('offline-dot').addClass('online');
                onlineCount++;
            } else {
                $status.removeClass('online').addClass('offline-dot');
            }
        });
        $('#online_count').text(onlineCount);
    }

    function updateLastMessage(data) {
        var otherUserId = null;
        if (data.from === 'Me') {
            otherUserId = data.toUserId;
        } else {
            otherUserId = data.fromUserId;
        }

        var shortMsg = data.msg;
        if (shortMsg.length > 25) {
            shortMsg = shortMsg.substring(0, 25) + '...';
        }

        var $lastMsg = $('#last_msg_' + otherUserId);
        if ($lastMsg.length) {
            $lastMsg.text(shortMsg);
        }
        var $lastTime = $('#last_time_' + otherUserId);
        if ($lastTime.length) {
            $lastTime.text(data.dt);
        }
    }

    // Click on user to start chat
    $('.user-item').on('click', function(e) {
        e.preventDefault();

        $('.user-item').removeClass('active');
        $(this).addClass('active');

        var userId = $(this).data('user-id');
        var userName = $(this).data('user-name');
        var userProfile = $(this).data('user-profile');

        currentChatUserId = userId;

        $('#chat_title').html('<img src="' + userProfile + '" width="30" height="30" class="rounded-circle me-2"> Chat with ' + userName);
        $('#no_chat_selected').hide();
        $('#messages_area').show();
        $('#chat_form_container').show();

        loadChatHistory(myUserId, userId);
    });

    function loadChatHistory(fromUser, toUser) {
        $.ajax({
            url: 'ajax_chat.php',
            method: 'POST',
            data: {
                action: 'load_chat',
                from_user: fromUser,
                to_user: toUser
            },
            dataType: 'json',
            success: function(response) {
                $('#messages_area').empty();

                if (response.status === 1 && response.data.length > 0) {
                    $.each(response.data, function(index, chat) {
                        var row_class = '';
                        var bg_class = '';

                        if (chat.from_userid == myUserId) {
                            row_class = 'msg-me';
                            bg_class = 'alert-primary';
                            var fromName = 'Me';
                        } else {
                            row_class = 'msg-other';
                            bg_class = 'alert-success';
                            var fromName = chat.sender_name;
                        }

                        var html_data = "<div class='d-flex " + row_class + " mb-2'><div class='col-sm-8'><div class='shadow-sm alert " + bg_class + " mb-0 py-2'><b>" + fromName + " - </b>" + escapeHtml(chat.msg) + "<div class='text-end'><small><i>" + chat.created_on + "</i></small></div></div></div></div>";

                        $('#messages_area').append(html_data);
                    });
                } else {
                    $('#messages_area').html('<div class="text-center text-muted mt-4"><i class="fa fa-info-circle"></i> No messages yet. Start the conversation!</div>');
                }

                $('#messages_area').scrollTop($('#messages_area')[0].scrollHeight);
            },
            error: function() {
                $('#messages_area').html('<div class="text-center text-danger mt-4"><i class="fa fa-exclamation-triangle"></i> Error loading chat history.</div>');
            }
        });
    }

    // Send message
    $('#chat_form').on('submit', function(event) {
        event.preventDefault();

        var message = $('#chat_message').val().trim();
        if (message === '') return;
        if (currentChatUserId === null) {
            alert('Please select a user to chat with first!');
            return;
        }

        var data = {
            userId: myUserId,
            toUserId: currentChatUserId,
            msg: message
        };

        conn.send(JSON.stringify(data));

        $('#chat_message').val('').trigger('input');
    });

    // Logout
    $('#logout').click(function() {
        var user_id = $('#login_user_id').val();

        $.ajax({
            url: "action.php",
            method: "POST",
            data: { user_id: user_id, action: 'leave' },
            success: function(data) {
                var response = JSON.parse(data);
                if (response.status == 1) {
                    conn.close();
                    window.location = 'index.php';
                }
            }
        });
    });
});
</script>
</html>
