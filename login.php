<?php
session_start();
include('db_connect.php'); // make sure this defines $pdo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users_tbl WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($query); // ✅ use $pdo not $conn
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
           $_SESSION['role'] = strtolower($user['role']);

            // Redirect based on role
           $role = strtolower(trim($user['role'])); // normalize role value

       $role = strtolower($user['role']); // normalize role to lowercase

        if ($role === 'parent') {
            header("Location: dashboard_users.php");
            exit();
        } elseif ($role === 'bhw') {
            header("Location: dashboard_bhw.php");
            exit();
        } else {
            echo "<script>alert('Unknown role: " . htmlspecialchars($user['role']) . "'); window.location='login.php';</script>";
        }


        } 
    } 
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
  <div class="login-container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow p-4" style="width: 380px;">
      <h3 class="text-center text-primary mb-4 fw-bold">LigtasBata Login</h3>
      <form method="POST" action="">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>
      <p class="text-center mt-3 mb-0">Don’t have an account? <a href="signup.php" class="text-decoration-none">Sign Up</a></p>
    </div>
  </div>
</body>
</html>
