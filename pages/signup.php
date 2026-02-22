<?php
// Include database connection
include '../connect.php';

// Initialize error message
$error_message = '';

// Handle sign up form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $email = $_POST["email"];
    $password = $_POST["password"];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];

    // Check if email already exists in the database
    $emailCheckQuery = "SELECT * FROM users WHERE email = ?";
    $stmtEmail = $conn->prepare($emailCheckQuery);
    $stmtEmail->bind_param("s", $email);
    $stmtEmail->execute();
    $resultEmail = $stmtEmail->get_result();

    $stmtEmail->close();

    if ($resultEmail->num_rows > 0) {
        // Email already exists, prompt user
        $error_message = "Email is already in use.";
    } else {
        // Email doesn't exist, proceed with sign up process
        // Check if profile picture is uploaded
        if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == UPLOAD_ERR_OK) {
            // File upload handling
            $target_dir = __DIR__ . "/uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0755, true); // Create the directory if it doesn't exist
            }

            $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Check if image file is a actual image or fake image
            $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                $error_message = "File is not an image.";
                $uploadOk = 0;
            }

            // Check file size
            if ($_FILES["profile_picture"]["size"] > 500000) {
                $error_message = "Sorry, your file is too large.";
                $uploadOk = 0;
            }

            // Allow certain file formats
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }

            // Check if $uploadOk is set to 0 by an error
            if ($uploadOk == 0) {
                $error_message = "Sorry, your file was not uploaded.";
                // if everything is ok, try to upload file
            } else {
                if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                    // Profile picture uploaded successfully
                    // Insert user data into the database
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO users (email, password, first_name, last_name, profile_picture) VALUES (?, ?, ?, ?, ?)";
                    $stmtInsert = $conn->prepare($sql);
                    $stmtInsert->bind_param("sssss", $email, $hashedPassword, $first_name, $last_name, $target_file);

                    if ($stmtInsert->execute()) {
                        // Redirect to login page
                        header("Location: ../index.php");
                        exit();
                    } else {
                        $error_message = "Error: " . $sql . "<br>" . $conn->error;
                    }
                } else {
                    $error_message = "Sorry, there was an error uploading your file.";
                }
            }
        } else {
            // Insert user data into the database without profile picture
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (email, password, first_name, last_name) VALUES (?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($sql);
            $stmtInsert->bind_param("ssss", $email, $hashedPassword, $first_name, $last_name);

            if ($stmtInsert->execute()) {
                // Redirect to login page
                header("Location: ../index.php");
                exit();
            } else {
                $error_message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Register</title>
    <!-- Include Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/signup.css">
</head>
<body>

<section class="vh-100 gradient-custom d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="card card-bg text-white">
                    <div class="card-body p-5 text-center">

                        <div class="mb-md-5 mt-md-4 pb-5">

                            <h2 class="fw-bold mb-2 text-uppercase">Sign Up</h2>
                            <p class="text-white-50 mb-5">Create an account!</p>
      
                            <!-- Display error message if set -->
                            <?php if(!empty($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_message; ?>
                            </div>
                            <?php endif; ?>
                            
                            <form id="signupForm" method="post" action="" enctype="multipart/form-data">
                            <div class="form-group">
                                    <input type="text" id="firstName" name="first_name" class="form-control form-control-lg" placeholder="First Name" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" id="lastName" name="last_name" class="form-control form-control-lg" placeholder="Last Name" required>
                                </div>

                                <div class="form-group">
                                    <input type="email" id="typeEmailX" name="email" class="form-control form-control-lg" placeholder="Email" required>
                                </div>

                                <div class="form-group">
                                    <input type="password" id="typePasswordX" name="password" class="form-control form-control-lg" placeholder="Password" required>
                                </div>

                                <button class="btn btn-outline-light btn-lg px-5" type="submit" name="signup">Sign Up</button>
                            </form>

                        </div>

                        <div>
                            <p class="mb-0">Already have an account? <a href="../index.php" id="loginLink" class="text-white-50 fw-bold">Login</a></p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include Bootstrap JS (optional) -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    document.getElementById("signupLink").addEventListener("click", function() {
        document.querySelector(".gradient-custom").classList.add("fade-out");
        setTimeout(function() {
            document.querySelector(".gradient-custom").classList.add("d-none");
            document.querySelector(".gradient-custom").classList.remove("fade-out");
            document.querySelector(".gradient-custom").classList.remove("fade-in");
            document.querySelector(".gradient-custom").classList.add("d-flex");
        }, 500);
        setTimeout(function() {
            document.querySelector(".gradient-custom").classList.add("fade-in");
        }, 600);
    });

    document.getElementById("loginLink").addEventListener("click", function() {
        document.querySelector(".gradient-custom").classList.add("fade-out");
        setTimeout(function() {
            document.querySelector(".gradient-custom").classList.add("d-none");
            document.querySelector(".gradient-custom").classList.remove("fade-out");
            document.querySelector(".gradient-custom").classList.remove("fade-in");
            document.querySelector(".gradient-custom").classList.add("d-flex");
        }, 500);
        setTimeout(function() {
            document.querySelector(".gradient-custom").classList.add("fade-in");
        }, 600);
    });
</script>
</body>
</html>

