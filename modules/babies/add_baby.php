<?php
session_start();
include('../../db_connect.php'); // <-- keep your existing DB connect file

// Show runtime errors for debugging (remove or disable on production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Determine DB type (PDO or MySQLi)
$dbType = null;
if (isset($pdo) && $pdo instanceof PDO) {
    $dbType = 'pdo';
} elseif (isset($conn) && $conn instanceof mysqli) {
    $dbType = 'mysqli';
} else {
    // Neither PDO nor MySQLi available — helpful error
    die("Database connection not found. Make sure db_connect.php defines \$pdo (PDO) or \$conn (MySQLi).");
}

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../../login.php");
    exit();
}
$parent_id = $_SESSION['user_id'];

/* -----------------------
   Handle Add Baby
   ----------------------- */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_baby'])) {
    $baby_fname = trim($_POST['baby_fname'] ?? '');
    $baby_lname = trim($_POST['baby_lname'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');
    $gender     = trim($_POST['gender'] ?? '');
    $weight     = trim($_POST['weight'] ?? '');
    $height     = trim($_POST['height'] ?? '');

    if ($dbType === 'pdo') {
        try {
            $query = "INSERT INTO baby_tbl (parent_id, baby_fname, baby_lname, address, birth_date, gender, weight, height)
                      VALUES (:parent_id, :baby_fname, :baby_lname, :address, :birth_date, :gender, :weight, :height)";
            $stmt = $pdo->prepare($query);
            $stmt->execute([
                ':parent_id' => $parent_id,
                ':baby_fname' => $baby_fname,
                ':baby_lname' => $baby_lname,
                ':address' => $address,
                ':birth_date' => $birth_date,
                ':gender' => $gender,
                ':weight' => $weight,
                ':height' => $height
            ]);
            echo "<script>alert('Baby info added successfully!'); window.location='add_baby.php';</script>";
            exit();
        } catch (PDOException $e) {
            echo "<script>alert('Error adding baby: " . addslashes($e->getMessage()) . "');</script>";
        }
    } else { // mysqli
        $stmt = $conn->prepare("INSERT INTO baby_tbl (parent_id, baby_fname, baby_lname, address, birth_date, gender, weight, height)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            echo "<script>alert('Prepare failed: " . addslashes($conn->error) . "');</script>";
        } else {
            // types: i (parent_id), s, s, s, s, s, d (weight), d (height)
            $p_weight = (float)$weight;
            $p_height = (float)$height;
            $stmt->bind_param("isssssdd", $parent_id, $baby_fname, $baby_lname, $address, $birth_date, $gender, $p_weight, $p_height);
            if ($stmt->execute()) {
                echo "<script>alert('Baby info added successfully!'); window.location='add_baby.php';</script>";
                $stmt->close();
                exit();
            } else {
                echo "<script>alert('Error adding baby: " . addslashes($stmt->error) . "');</script>";
            }
            $stmt->close();
        }
    }
}

/* -----------------------
   Handle Delete Baby
   ----------------------- */
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    if ($dbType === 'pdo') {
        try {
            $deleteQuery = "DELETE FROM baby_tbl WHERE baby_id = :id AND parent_id = :parent_id";
            $stmt = $pdo->prepare($deleteQuery);
            $stmt->execute([':id' => $delete_id, ':parent_id' => $parent_id]);
            echo "<script>alert('Baby record deleted!'); window.location='add_baby.php';</script>";
            exit();
        } catch (PDOException $e) {
            echo "<script>alert('Error deleting record: " . addslashes($e->getMessage()) . "');</script>";
        }
    } else {
        $stmt = $conn->prepare("DELETE FROM baby_tbl WHERE baby_id = ? AND parent_id = ?");
        if ($stmt) {
            $stmt->bind_param("ii", $delete_id, $parent_id);
            $stmt->execute();
            $stmt->close();
            echo "<script>alert('Baby record deleted!'); window.location='add_baby.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error deleting record: " . addslashes($conn->error) . "');</script>";
        }
    }
}

/* -----------------------
   Fetch Baby List
   ----------------------- */
$babies = [];
if ($dbType === 'pdo') {
    try {
        $query = "SELECT * FROM baby_tbl WHERE parent_id = :parent_id ORDER BY baby_id DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':parent_id' => $parent_id]);
        $babies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "<script>alert('Error fetching records: " . addslashes($e->getMessage()) . "');</script>";
    }
} else {
    $stmt = $conn->prepare("SELECT * FROM baby_tbl WHERE parent_id = ? ORDER BY baby_id DESC");
    if ($stmt) {
        $stmt->bind_param("i", $parent_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            $babies = $result->fetch_all(MYSQLI_ASSOC);
        }
        $stmt->close();
    } else {
        echo "<script>alert('Error fetching records: " . addslashes($conn->error) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Baby Info | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .card { border: none; box-shadow: 0 2px 6px rgba(0,0,0,0.1); border-radius: 10px; }
    .table th { background-color: #0d6efd; color: #fff; }
    h3, h4 { font-weight: 700; }
  </style>
</head>
<body>
  <div class="container mt-5 mb-5">
    <!-- Add Baby Form -->
    <div class="card p-4 mb-4">
      <h3 class="text-center mb-4 text-primary">Add Baby Information</h3>
      <form method="POST" action="">
        <div class="row">
          <div class="col-md-6 mb-3">
            <input type="text" name="baby_fname" class="form-control" placeholder="Baby First Name" required>
          </div>
          <div class="col-md-6 mb-3">
            <input type="text" name="baby_lname" class="form-control" placeholder="Baby Last Name" required>
          </div>
        </div>
        <input type="text" name="address" class="form-control mb-3" placeholder="Address" required>
        <div class="row">
          <div class="col-md-4 mb-3">
            <input type="date" name="birth_date" class="form-control" required>
          </div>
          <div class="col-md-4 mb-3">
            <select name="gender" class="form-select" required>
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="col-md-2 mb-3">
            <input type="number" step="0.01" name="weight" class="form-control" placeholder="Weight (kg)" required>
          </div>
          <div class="col-md-2 mb-3">
            <input type="number" step="0.01" name="height" class="form-control" placeholder="Height (cm)" required>
          </div>
        </div>
        <div class="d-flex justify-content-between mt-3">
          <button type="submit" name="add_baby" class="btn btn-primary w-50">Add Baby</button>
          <a href="../../dashboard_users.php" class="btn btn-secondary w-50 ms-2">Back</a>
        </div>
      </form>
    </div>

    <!-- View Baby Records -->
    <div class="card p-4">
      <h4 class="text-primary mb-3">Your Baby Records</h4>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>Baby Name</th>
              <th>Gender</th>
              <th>Birth Date</th>
              <th>Weight (kg)</th>
              <th>Height (cm)</th>
              <th>Address</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($babies && count($babies) > 0): ?>
              <?php foreach ($babies as $baby): ?>
                <tr>
                  <td><?= htmlspecialchars($baby['baby_fname'] . ' ' . $baby['baby_lname']); ?></td>
                  <td><?= htmlspecialchars($baby['gender']); ?></td>
                  <td><?= htmlspecialchars($baby['birth_date']); ?></td>
                  <td><?= htmlspecialchars($baby['weight']); ?></td>
                  <td><?= htmlspecialchars($baby['height']); ?></td>
                  <td><?= htmlspecialchars($baby['address']); ?></td>
                  <td>
                    <a href="edit_baby.php?baby_id=<?= $baby['baby_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="add_baby.php?delete_id=<?= $baby['baby_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this baby record?');">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-muted">No baby records found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
