<?php
// Start the session
session_start();

// Database connection parameters
include '../connect.php';

// Check if the user is logged in
if(isset($_SESSION['user_id'])) {
    // Retrieve user ID from session
    $user_id = $_SESSION['user_id'];

    // SQL query to retrieve tasks associated with the user
    $sql = "SELECT * FROM tasks WHERE user_id = ?";
    
    // Prepare the statement
    $stmt = $conn->prepare($sql);
    
    // Bind parameters
    $stmt->bind_param("i", $user_id);
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();

    // Debug: Enable error reporting
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Check if there are any tasks found for the user

} else {
    // Redirect to login page if user is not logged in
    header("Location: login.php");
    exit;
}

// Close the statement if it's initialized
if ($stmt !== null) {
    $stmt->close();
}

// Close the database connection

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Categorization</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/taskCat.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-tasks"></i> Task Me Up</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mywork.php">My Work</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="main-section">
    <div class="container">
        <h1 class="text-center mb-4">Task Organization</h1>
        <p class="lead text-center mb-4">Organize your tasks into categories for better management.</p>

        <!-- Task Categories -->
        <div class="row">
            <div class="col-md-4">
                <div class="category-section">
                    <h2 class="category-title">Personal Tasks</h2>
                    <ul class="list-group">
                        <?php
                        // Loop through tasks and display personal tasks
                        while($row = $result->fetch_assoc()) {
                                echo "<li class='list-group-item'>" . $row['task_name'] . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="category-section">
                    <h2 class="category-title">Work Tasks</h2>
                    <ul class="list-group">
                        <?php
                        // Move the result pointer back to the beginning for iteration
                        $result->data_seek(0);
                        
                        // Loop through tasks and display work tasks
                        while($row = $result->fetch_assoc()) {
                            if($row['task_type'] == 'Work') {
                                echo "<li class='list-group-item'>" . $row['task_name'] . "</li>";
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>

            <div class="col-md-4">
                <div class="category-section">
                    <h2 class="category-title">School Tasks</h2>
                    <ul class="list-group">
                        <?php
                        // Move the result pointer back to the beginning for iteration
                        $result->data_seek(0);
                        
                        // Loop through tasks and display school tasks
                        while($row = $result->fetch_assoc()) {
                            if($row['task_type'] == 'School') {
                                echo "<li class='list-group-item'>" . $row['task_name'] . "</li>";
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS -->
<!-- Add a modal popup for editing tasks -->
<div class="modal fade" id="editTaskModal" tabindex="-1" role="dialog" aria-labelledby="editTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
                <button type="button" class="close" data-dismiss="close" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editTaskForm">
                    <div class="form-group">
                        <label for="editTaskName">Task Name</label>
                        <input type="text" class="form-control" id="editTaskName" name="editTaskName">
                    </div>
                    <div class="form-group">
                        <label for="editTaskCategory">Category</label>
                        <select class="form-control" id="editTaskCategory" name="editTaskCategory">
                            <option value="Personal">Personal</option>
                            <option value="Work">Work</option>
                            <option value="School">School</option>
                        </select>
                    </div>
                    <input type="hidden" id="editTaskId" name="editTaskId">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript code to handle task editing modal
    $(document).ready(function () {
        // When a task is clicked, populate the modal with task data
        $('.list-group-item').click(function () {
            var taskId = $(this).attr('data-task-id');
            var taskName = $(this).text();
            var taskCategory = $(this).closest('.category-section').find('.category-title').text();
            
            $('#editTaskId').val(taskId);
            $('#editTaskName').val(taskName);
            $('#editTaskCategory').val(taskCategory);
            
            $('#editTaskModal').modal('show');
        });

        // When the edit task form is submitted, handle form submission
        $('#editTaskForm').submit(function (event) {
            event.preventDefault();
            var formData = $(this).serialize();
            
            // Perform AJAX request to update task data in the database
            $.ajax({
                url: 'updateTask.php', // Change the URL to your PHP script handling task updates
                type: 'POST',
                data: formData,
                success: function (response) {
                    // Handle success response
                    // For example, you can display a success message or reload the page
                    alert('Task updated successfully');
                    $('#editTaskModal').modal('hide');
                    location.reload(); // Reload the page to reflect changes
                },
                error: function () {
                    // Handle error response
                    // For example, display an error message
                    alert('Error updating task');
                }
            });
        });
    });
</script>

<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- Include jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</body>
</html>

