<?php
// add_users.php
include 'db_connect.php'; // your database connection

// Initialize variables
$name = $email = $password = "";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // encrypt password

    // Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "Email already exists!";
    } else {
        // Insert into database
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            $success = "User added successfully!";
            header("Location: dashboard.php"); // redirect after success
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add User</title>
<link rel="stylesheet" href="style.css"> <!-- your dashboard style -->
</head>
<body>
<div class="container">
    <h2>Add New User</h2>
    
    <?php if($error) { echo "<p class='error'>$error</p>"; } ?>
    <?php if($success) { echo "<p class='success'>$success</p>"; } ?>

    <form method="POST" action="">
        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Add User</button>
    </form>
</div>
</body>
</html>
