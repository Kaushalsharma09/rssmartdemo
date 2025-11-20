<?php
session_start();
include 'config.php';

// Check if the user is logged in and is not an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] == 'admin') {
    header("Location: index.php");
    exit();
}

// Handle logout
if (isset($_POST['logout'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chat with Admin</title>
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./css/dashboard.css" />
    <link rel="stylesheet" href="./css/footer.css" />
    <style>
        .chat-container {
            display: flex;
            flex-direction: column;
            height: 80vh;
            border: 1px solid #ccc;
            padding: 1rem;
            background: #f9f9f9;
        }
        .chat-box {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            padding: 1rem;
            background: white;
            border-radius: 5px;
            display:flex;
            flex-direction:column;
        }
        .message {
            padding: 0.5rem 1rem;
            border-radius: 1rem;
            margin-bottom: 1rem;
            max-width: 60%;
            word-wrap: break-word;
            position: relative;
        }
        @media only screen and (max-width: 768px) {
    .message {
        max-width: 90%;
    }
        }
        .message.sent {
            align-self: flex-end;
            background-color: #dcf8c6;
        }
        .message.received {
            align-self: flex-start;
            background-color: #ffffff;
        }
        .message .name {
            display: block;
            font-size: 0.8rem;
            color: #555;
        }
        .message .timestamp {
            display: block;
            font-size: 0.7rem;
            color: #999;
            padding-top:0.5rem;
        }
        /* .message.received .timestamp {
            right: auto;
            left: 1rem;
        } */
        .message-input {
            display: flex;
            align-items: center;
        }
        .message-input textarea {
            flex: 1;
            resize: none;
            border-radius: 5px;
        }
        .message-input button {
            margin-left: 1rem;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<?php include './sidebar.php'; ?>
    <section class="home-section">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
              <i class="bx bx-menu" style="font-size:30px;margin-right:2rem;"></i>
            <span class="navbar-brand text" href="#">DASHBOARD</span>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <form method="POST" class="d-inline">
                            <button type="submit" name="logout" class="btn ms-3" id="logoutBtnEmployee">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

        <div class="container mt-5">
            <div class="chat-container">
                <div id="chat-box" class="chat-box"></div>
                <div class="message-input">
                    <input id="message" class="form-control" rows="2" placeholder="Type a message..">
                    <button id="send" class="btn btn-primary">Send</button>
                </div>
            </div>
        </div>

        <?php include './footer.php'; ?>     
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            function loadMessages() {
                $.ajax({
                    url: "load_messages.php",
                    method: "GET",
                    success: function(data) {
                        $('#chat-box').html(data);
                        $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
                    }
                });
            }

            $('#send').click(function() {
                var message = $('#message').val();
                if (message.trim() == "") {
                    alert("Please enter a message.");
                    return;
                }
                $.ajax({
                    url: "send_message.php",
                    method: "POST",
                    data: { message: message },
                    success: function() {
                        $('#message').val('');
                        loadMessages();
                    }
                });
            });

            loadMessages();
            setInterval(loadMessages, 10000); // Refresh messages every 5 seconds
        });
    </script>
    <script src="./dashboard.js"> </script>
</body>
</html>
