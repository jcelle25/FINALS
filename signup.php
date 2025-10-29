<?php
include('db_connect.php'); // this should define $pdo (not $conn)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);
    $contact_number = trim($_POST['contact_number']);
    $address = trim($_POST['address']);

    // Check if email already exists
    $checkQuery = "SELECT * FROM users_tbl WHERE email = :email";
    $stmt = $pdo->prepare($checkQuery);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Email already registered!'); window.location='signup.php';</script>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $insertQuery = "INSERT INTO users_tbl (first_name, last_name, email, password, role, contact_number, address)
                    VALUES (:first_name, :last_name, :email, :password, :role, :contact_number, :address)";
    $stmt = $pdo->prepare($insertQuery);

    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':contact_number', $contact_number);
    $stmt->bindParam(':address', $address);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error during signup. Please try again.'); window.location='signup.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
  <div class="signup-container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow p-4" style="width: 420px;">
      <h3 class="text-center text-primary mb-4 fw-bold">Create Your Account</h3>
      <form method="POST" action="">
        <div class="row g-2">
          <div class="col">
            <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
          </div>
          <div class="col">
            <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
          </div>
        </div>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <select name="role" class="form-select mb-2" required>
          <option value="">Select Role</option>
          <option value="parent">Parent</option>
          <option value="bhw">Barangay Health Worker</option>
        </select>
        <input type="text" name="contact_number" class="form-control mb-2" placeholder="Contact Number">
        <textarea name="address" class="form-control mb-3" placeholder="Address"></textarea>
        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
      </form>
      <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php" class="text-decoration-none">Login</a></p>
    </div>
  </div>
</body>
</html>
