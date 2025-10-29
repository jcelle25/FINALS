<?php
session_start();
include 'db_connect.php'; // Make sure this path is correct (in FINALS folder)

// Check if user is logged in and is a parent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ========== FETCH DASHBOARD DATA ==========

// 1️⃣ Count registered babies
$babyCountQuery = $pdo->prepare("
    SELECT COUNT(*) AS baby_count 
    FROM baby_tbl 
    WHERE parent_id = :user_id
");
$babyCountQuery->execute([':user_id' => $user_id]);
$babyCount = $babyCountQuery->fetch(PDO::FETCH_ASSOC)['baby_count'] ?? 0;

// 2️⃣ Get next vaccination schedule
$nextVaccQuery = $pdo->prepare("
    SELECT scheduled_date 
    FROM vaccination_sched_admin_tbl s
    JOIN baby_tbl b ON s.baby_id = b.baby_id
    WHERE b.parent_id = :user_id 
      AND s.status = 'Pending'
      AND s.scheduled_date >= CURDATE()
    ORDER BY s.scheduled_date ASC
    LIMIT 1
");
$nextVaccQuery->execute([':user_id' => $user_id]);
$nextVacc = $nextVaccQuery->fetch(PDO::FETCH_ASSOC);
$nextVaccDate = $nextVacc ? date('M d, Y', strtotime($nextVacc['scheduled_date'])) : 'No upcoming schedule';

// 3️⃣ Count unread notifications
$notifQuery = $pdo->prepare("
    SELECT COUNT(*) AS notif_count 
    FROM notifications_tbl 
    WHERE user_id = :user_id AND status = 'Unread'
");

$notifQuery->execute([':user_id' => $user_id]);
$notifCount = $notifQuery->fetch(PDO::FETCH_ASSOC)['notif_count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parent Dashboard | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column">
    <h4>LigtasBata</h4>
    <a href="#" class="active">Dashboard</a>
    <a href="modules/babies/add_baby.php">Add Baby Info</a> 
    <a href="modules/schedule_user/view_schedule_user.php">Schedule</a>
    <a href="modules/records/view_records.php">Records</a>
    <a href="modules/notification/notif_user.php">Notifications</a>
    <div class="btn btn-danger" onclick="window.location.href='logout.php'">Logout</div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-primary">Dashboard (Parent)</h2>
      <span class="fw-semibold">
        Welcome, <?= htmlspecialchars($_SESSION['first_name'] . " " . $_SESSION['last_name']) ?>
      </span>
    </div>

    <!-- Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Registered Babies</h5>
          <h3 class="text-primary fw-bold"><?= $babyCount ?></h3>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Next Vaccination</h5>
          <a href="modules/schedule_user/view_schedule_user.php" style="text-decoration:none;">
            <h3 class="text-warning fw-bold"><?= $nextVaccDate ?></h3>
          </a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Notifications</h5>
          <h3 class="text-danger fw-bold"><?= $notifCount ?></h3>
        </div>
      </div>
    </div>

    <!-- Info Placeholder -->
    <div class="card p-4">
      <h5 class="fw-bold mb-3">Vaccination Updates</h5>
      <p class="text-muted">
        Keep track of your baby’s vaccination schedule and receive updates from the Barangay Health Worker.
      </p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
