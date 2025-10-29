<?php
include('../../db_connect.php');

if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid user ID!'); window.location.href='view_users.php';</script>";
    exit();
}

$user_id = $_GET['id'];

// Fetch user
$stmt = $conn->prepare("SELECT * FROM users_tbl WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<script>alert('User not found!'); window.location.href='view_users.php';</script>";
    exit();
}

// Update user info
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];

    $update = $conn->prepare("UPDATE users_tbl 
                              SET first_name=?, last_name=?, email=?, role=?, contact_number=?, address=? 
                              WHERE user_id=?");
    $update->execute([$first_name, $last_name, $email, $role, $contact_number, $address, $user_id]);

    echo "<script>alert('User updated successfully!'); window.location.href='view_users.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User | LigtasBata</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4>Edit User</h4>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($user['last_name']) ?>" required>
          </div>
        </div>

        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="mb-3">
          <label>Role</label>
          <select name="role" class="form-select" required>
            <option value="parent" <?= $user['role'] == 'parent' ? 'selected' : '' ?>>Parent</option>
            <option value="bhw" <?= $user['role'] == 'bhw' ? 'selected' : '' ?>>BHW</option>
          </select>
        </div>

        <div class="mb-3">
          <label>Contact Number</label>
          <input type="text" name="contact_number" class="form-control" value="<?= htmlspecialchars($user['contact_number']) ?>">
        </div>

        <div class="mb-3">
          <label>Address</label>
          <textarea name="address" class="form-control"><?= htmlspecialchars($user['address']) ?></textarea>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-success">Update</button>
          <a href="view_users.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
