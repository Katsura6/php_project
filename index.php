<?php
session_start();
include_once 'connect.php'; // Include database connection

// Check if the user is logged in, redirect to login page if not
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission to create tasks
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle sending messages
    if (isset($_POST['message'])) {
        // Retrieve message details from the form
        $message = $_POST['message'];
        $sender_id = $_SESSION['user_id']; // Assuming you have a 'user_id' session variable

        // Insert the message into the database
        $sql = "INSERT INTO messages (sender_id, message) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $sender_id, $message);

        if ($stmt->execute()) {
            // Message sent successfully
            // You can add any additional logic here
        } else {
            // Error in sending message
            echo "Error sending message: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskHub - Your Personal Task Assistant</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>

    <!-- Navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-tasks"></i> TaskHub</a>
            <!-- Menu toggle button -->
            <button id="menuToggle" class="navbar-toggler" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <!-- Profile icon with hidden dropdown -->
                        <a id="profileIcon" class="nav-link" href="#">
                            <i class="fas fa-user"></i>
                            <!-- Hidden dropdown content -->
                            <div id="dropdownContent" class="dropdown-content">
                                <a href="index.php">Home</a><br>
                                <a href="#">Dashboard</a><br>
                                <a href="#">Profile</a><br>
                                <a href="#">Notifications</a><br>
                                <a href="logout.php">Logout</a><br>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Sliding menu -->
    <div id="menu" class="close">
    <a href="index.php" class="nav-link">Home</a><br> <!-- Each menu item is on a new line -->
    <a href="#" class="nav-link">Profile</a><br>
    <a href="#" class="nav-link">Notifications</a><br>
    <a href="logout.php" class="nav-link">Logout</a><br>
   </div>

    <!-- Main content -->
    <div id="content">
        <div class="container mt-5">
            <h1>Welcome to TaskHub</h1>
            <p>Your personal task assistant for effortless task management.</p>

            <button id="createTaskBtn" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Create Task
            </button><br>

            <!-- Task creation form (hidden by default) -->
            <div id="createTaskPopup" class="popup">
            <div class="popup-content">
                <span class="close" id="closeTaskPopup">&times;</span>
                <h2>Create Task</h2>
                <form id="createTaskForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label for="task-name">Task Name</label>
                        <input type="text" class="form-control" id="task-name" name="task_name" required>
                    </div>
                    <div class="form-group">
                        <label for="task-description">Task Description</label>
                        <textarea class="form-control" id="task-description" name="task_description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="due-date">Due Date</label>
                        <input type="date" class="form-control" id="due-date" name="due_date">
                    </div>
                    <div class="form-group">
                        <label for="share-with">Share with</label>
                        <input type="text" class="form-control" id="share-with" name="share_with" placeholder="Enter names or emails to share with">
                        <!-- You can use typeahead or autocomplete functionality here for better user experience -->
                    </div>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </form>
                </div>
            </div>


            <?php

            include 'connect.php'; // Include database connection

            // Check if the user is logged in, redirect to login page if not
            if (!isset($_SESSION['username'])) {
                header("Location: login.php");
                exit;
            }

            // Retrieve user ID from session
            $user_id = $_SESSION['user_id'];

            // Query to select tasks associated with the logged-in user
            $sql = "SELECT * FROM tasks WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if there are any tasks associated with the user
            if ($result->num_rows > 0) {
                // Loop through the tasks and display them
                while ($row = $result->fetch_assoc()) {
                    // Generate HTML elements for each task with a unique identifier
                    echo '<div class="task" id="task_' . $row['task_id'] . '">';
                    echo "Task Name: " . $row['task_name'] . "<br>";
                    // Display other task details as needed
                    echo "</div>";
                }
            } else {
                echo "No tasks found for this user.";
            }

            $stmt->close();
            $conn->close();
            ?>











            <!-- Chat button -->
            <button id="chatBtn" class="btn btn-primary mb-3">
                <i class="fas fa-comments"></i> Message
            </button>
         

            <!-- Chat section (hidden by default) -->
            <div id="chatPopup" style="display: none;">
                <h2>Chat</h2>
                <div id="chat-messages">
                    <!-- Chat messages will be displayed here -->
                    <!-- Placeholder for chat messages -->
                    <p>John: Hey, how's it going?</p>
                    <p>Emily: Everything's good, thanks!</p>
                </div>
                <form id="chatForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group mt-3">
                        <input type="text" id="message-input" class="form-control" placeholder="Type your message..." name="message" required>
                    </div>
                    <button id="send-message-btn" class="btn btn-primary mt-3" type="submit">Send</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Include jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
      
            // Toggle visibility of "Chat" popup
            $('#chatBtn').click(function() {
                $('#chatPopup').toggle();
            });

      

            // Toggle visibility of dropdown content when profile icon is clicked
            $('#profileIcon').click(function() {
                $('#dropdownContent').toggleClass('show');
            });
        });
        $(document).ready(function() {
    // Toggle visibility of dropdown content when profile icon is clicked
            $('#profileIcon').click(function() {
                $('.dropdown-content').toggle(); // Toggle visibility of dropdown content
            });
        });
    </script>
    <!-- Include jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Handle click event on task elements
        $('.task').click(function() {
            // Extract task ID from the element's ID
            var taskId = $(this).attr('id').split('_')[1];
            
            // AJAX request to fetch additional task details
            $.ajax({
                url: 'fetch_task_details.php',
                method: 'POST',
                data: { task_id: taskId },
                success: function(response) {
                    // Display fetched details in a popup/modal
                    alert(response); // Replace with code to display in a popup/modal
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Toggle visibility of "Create Task" form
        $('#createTaskBtn').click(function() {
            $('#createTaskPopup').toggle();
        });
    });
</script>
<script>

// JavaScript to toggle the task creation popup
$(document).ready(function() {
    // Show task creation popup when clicking the "Create Task" button
    $('#createTaskBtn').click(function() {
        $('#createTaskPopup').fadeIn();
    });

    // Hide task creation popup when clicking the close button
    $('#closeTaskPopup').click(function() {
        $('#createTaskPopup').fadeOut();
    });

    // Hide task creation popup when clicking outside the popup
    $(window).click(function(event) {
        if (event.target == $('#createTaskPopup')[0]) {
            $('#createTaskPopup').fadeOut();
        }
    });
});


</script>
</body>

</html>
