<?php
session_start();
include_once 'connect.php'; // Include database connection

// Handle form submission to create tasks
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle creating tasks
    if (isset($_POST['task_name']) && isset($_POST['task_description']) && isset($_POST['due_date']) && isset($_POST['priority']) && isset($_POST['task_type']) && isset($_POST['team'])) {
        // Retrieve task details from the form
        $task_name = $_POST['task_name'];
        $task_description = $_POST['task_description'];
        $due_date = $_POST['due_date'];
        $priority = $_POST['priority'];
        $task_type = $_POST['task_type'];
        $team = $_POST['team'];
        $user_id = $_SESSION['user_id']; // Assuming you have a 'user_id' session variable

        // Insert the task into the database
        $sql = "INSERT INTO tasks (task_name, task_description, due_date, priority, task_type, team_id, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $task_name, $task_description, $due_date, $priority, $task_type, $team, $user_id);

        if ($stmt->execute()) {
            // Task created successfully
            // You can add any additional logic here
        } else {
            // Error in creating task
            echo "Error creating task: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
