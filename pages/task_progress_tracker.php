<?php
// Start the session
session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Progress Tracker</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <style>
        /* Add your custom styles here */
    </style>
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

<div class="container mt-4">
    <h1>Task Progress Tracker</h1>
    <p>Track the progress of your tasks to stay on top of your goals.</p>

    <!-- Example of a simple task list -->
    <ul class="list-group">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Task 1
            <span class="badge badge-primary badge-pill">In Progress</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Task 2
            <span class="badge badge-success badge-pill">Completed</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            Task 3
            <span class="badge badge-warning badge-pill">Pending</span>
        </li>
        <!-- Add more tasks as needed -->
    </ul>
</div>

<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
