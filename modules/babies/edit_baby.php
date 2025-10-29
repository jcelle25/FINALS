<?php
session_start();
include('../../db_connect.php');

// Check kung parent naka-login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../../login.php");
    exit();
}

if (!isset($_GET['baby_id'])) {
    echo "<script>alert('No baby selected!'); window.location='add_baby.php';</script>";
    exit();
}

$baby_id = $_GET['baby_id'];

// Fetch baby info
$stmt = $pdo->prepare("SELECT * FROM baby_tbl WHERE baby_id = :baby_id AND parent_id = :parent_id");
$stmt->execute(['baby_id' => $baby_id, 'parent_id' => $_SESSION['user_id']]);
$baby = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$baby) {
    echo "<script>alert('Baby not found!'); window.location='add_baby.php';</script>";
    exit();
}

// Update baby info
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baby_fname = trim($_POST['baby_fname']);
    $baby_lname = trim($_POST['baby_lname']);
    $address = trim($_POST['address']);
    $birth_date = trim($_POST['birth_date']);
    $gender = trim($_POST['gender']);
    $weight = trim($_POST['weight']);
    $height = trim($_POST['height']);

    $update = $pdo->prepare("UPDATE baby_tbl 
                             SET baby_fname=:baby_fname, baby_lname=:baby_lname, address=:address, 
                                 birth_date=:birth_date, gender=:gender, weight=:weight, height=:height
                             WHERE baby_id=:baby_id AND parent_id=:parent_id");
    $update->execute([
        'baby_fname' => $baby_fname,
        'baby_lname' => $baby_lname,
        'address' => $address,
        'birth_date' => $birth_date,
        'gender' => $gender,
        'weight' => $weight,
        'height' => $height,
        'baby_id' => $baby_id,
        'parent_id' => $_SESSION['user_id']
    ]);

    echo "<script>alert('Baby info updated successfully!'); window.location='add_baby.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Baby Info | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="text-center mb-4 text-primary fw-bold">Edit Baby Information</h3>
      <form method="POST">
        <div class="row">
          <div class="col-md-6 mb-3">
            <input type="text" name="baby_fname" class="form-control" value="<?= htmlspecialchars($baby['baby_fname']) ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <input type="text" name="baby_lname" class="form-control" value="<?= htmlspecialchars($baby['baby_lname']) ?>" required>
          </div>
        </div>
        <input type="text" name="address" class="form-control mb-3" value="<?= htmlspecialchars($baby['address']) ?>" required>
        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="date" name="birth_date" class="form-control" value="<?= htmlspecialchars($baby['birth_date']) ?>" required>
          </div>
          <div class="col-md-4 mb-3">
            <select name="gender" class="form-select" required>
              <option value="Male" <?= $baby['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
              <option value="Female" <?= $baby['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <input type="number" step="0.01" name="weight" class="form-control" value="<?= htmlspecialchars($baby['weight']) ?>" required>
          </div>
          <div class="col-md-2 mb-3">
            <input type="number" step="0.01" name="height" class="form-control" value="<?= htmlspecialchars($baby['height']) ?>" required>
          </div>
        </div>
        <button type="submit" class="btn btn-success w-100">Update Baby</button>
      </form>
    </div>
  </div>
</body>
</html>
