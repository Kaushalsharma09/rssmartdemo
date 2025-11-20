<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

include 'config.php';
date_default_timezone_set('Asia/Kolkata');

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
    <title>Employee Monitoring</title>
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./css/dashboard.css" />
    <link rel="stylesheet" href="./css/footer.css" />
    <style>
        .container{
            padding-inline:2rem;
            padding-block:4rem;
        }
       @media only screen and (max-width: 768px) {
            .container {
            padding-inline:1rem;
            padding-block:2rem;
            }
        }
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
            display: flex;
            flex-direction: column;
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
            background-color: #fff6d3;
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
            padding-top: 0.5rem;
        }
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
<?php include './adminSidebar.php'; ?>
    <section class="home-section">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
              <i class="bx bx-menu" style="font-size:30px;margin-right:2rem;"></i>
            <span class="navbar-brand text" href="#">ADMIN DASHBOARD</span>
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
        <div class="container" style="min-height:80vh;">
            <div class="row">
                <div class="col-md-4">
                    <h5>Employees</h5>
                    <select id="employee-list" class="form-control">
                        <option value=""> Select an Employee</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="chat-container">
                                            <div class="chat-box" id="chat-box">
                        <!-- Chat messages will be displayed here -->
                    </div>
                    <form id="message-form">
                        <input type="hidden" id="receiver-id" />
                        <div class="input-group mt-3">
                            <input type="text" id="message-input" class="form-control" placeholder="Type a message" />
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-sm"><i class="fa fa-paper-plane" aria-hidden="true" style="font-size:18px;"></i></button>
                            </div>
                        </div>
                    </form>
    </div>
                </div>
            </div>
        </div>
        <?php include './footer.php'; ?>     
    </section>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
$(document).ready(function() {
    let currentReceiverId = null;

    // Fetch employee list
    $.ajax({
        url: 'fetchEmployees.php',
        method: 'GET',
        success: function(response) {
            const employees = JSON.parse(response);
            const employeeList = $('#employee-list');
            employees.forEach(employee => {
                const option = `<option value="${employee.emp_id}">${employee.employee_name}</option>`;
                employeeList.append(option);
            });
        }
    });

    // Function to load messages
    function loadMessages() {
        if (currentReceiverId) {
            $.ajax({
                url: 'fetchMessages.php',
                method: 'POST',
                data: { receiver_id: currentReceiverId },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.status === 'success') {
                        const chatBox = $('#chat-box');
                        chatBox.empty();
                        data.messages.forEach(message => {
                            const messageClass = message.sender_id === currentReceiverId ? 'received' : 'sent';
                            const messageElement = `
                                <div class="message ${messageClass}">
                                    <span class="name">${message.sender_name}</span>
                                    <span>${message.message}</span>
                                    <span class="timestamp">${message.timestamp}</span>
                                </div>`;
                            chatBox.append(messageElement);
                        });
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                }
            });
        }
    }

    // Handle employee selection
    $('#employee-list').on('change', function() {
        currentReceiverId = $(this).val();
        $('#receiver-id').val(currentReceiverId);
        loadMessages();
    });

    // Handle sending a message
    $('#message-form').submit(function(e) {
        e.preventDefault();
        const message = $('#message-input').val();
        const receiverId = $('#receiver-id').val();

        if (message && receiverId) {
            $.ajax({
                url: 'sendMessage.php',
                method: 'POST',
                data: {
                    message: message,
                    receiver_id: receiverId
                },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.status === 'success') {
                        $('#message-input').val('');
                        const chatBox = $('#chat-box');
                        const messageElement = `
                            <div class="message sent">
                                <span class="name">Admin</span>
                                <span>${message}</span>
                                <span class="timestamp">${new Date().toLocaleString()}</span>
                            </div>`;
                        chatBox.append(messageElement);
                        chatBox.scrollTop(chatBox[0].scrollHeight);
                    }
                }
            });
        }
    });

    // Fetch messages every 20 seconds
    setInterval(loadMessages, 10000);
});

    </script>
    <script src="./dashboard.js"></script>
</body>
</html>
