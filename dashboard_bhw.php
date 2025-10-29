<?php
session_start();
include 'db_connect.php'; // Make sure this file defines $pdo as a PDO connection

// Check if user is logged in and is a BHW
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bhw') {
    header("Location: login.php");
    exit();
}

// ========== FETCH DASHBOARD DATA ==========

// 1️⃣ Total Babies
$totalBabiesQuery = $pdo->prepare("SELECT COUNT(*) AS total FROM baby_tbl");
$totalBabiesQuery->execute();
$totalBabies = $totalBabiesQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// 2️⃣ Vaccinated (count where date_given is not NULL)
// 2️⃣ Vaccinated
$vaccinatedQuery = $pdo->prepare("
    SELECT COUNT(*) AS total 
    FROM vaccination_record_tbl 
    WHERE date_administered IS NOT NULL
");
$vaccinatedQuery->execute();
$vaccinated = $vaccinatedQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;


// 3️⃣ Upcoming Schedules
$upcomingQuery = $pdo->prepare("
    SELECT COUNT(*) AS total 
    FROM vaccination_sched_admin_tbl 
    WHERE status = 'Pending' AND scheduled_date >= CURDATE()
");
$upcomingQuery->execute();
$upcomingSchedules = $upcomingQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// 4️⃣ Unread Notifications
$notifQuery = $pdo->prepare("
    SELECT COUNT(*) AS total 
    FROM notifications_tbl 
    WHERE user_id = :user_id AND status = 0
");
$notifQuery->execute([':user_id' => $_SESSION['user_id']]);
$notifications = $notifQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BHW Dashboard | LigtasBata</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar d-flex flex-column">
    <h4 class="text-center fw-bold mb-4">LigtasBata</h4>
    <a href="#" class="active">Dashboard</a>
    <a href="modules/babies/view_baby.php">Babies</a>
    <a href="modules/schedule_admin/add_schedule.php">Schedule</a>
    <a href="modules/records/record_vaccination.php">Records</a>
    <a href="modules/reports/chart_data.php">Reports</a>
    <a href="modules/notification/notif_admin.php">Notifications</a>
   <div class="btn btn-danger" onclick="window.location.href='logout.php'">Logout</div>

  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold text-primary">Dashboard (BHW)</h2>
      <span class="fw-semibold">
        Welcome, <?= htmlspecialchars($_SESSION['first_name'] . " " . $_SESSION['last_name']) ?> 🩺
      </span>
    </div>

    <!-- Cards -->
    <?php
include 'db_connect.php';

$totalQuery = $pdo->query("SELECT COUNT(*) FROM baby_tbl");
$totalBabies = $totalQuery->fetchColumn();

$vaccinatedQuery = $pdo->query("SELECT COUNT(*) FROM vaccination_sched_admin_tbl WHERE status = 'Completed'");
$vaccinated = $vaccinatedQuery->fetchColumn();

$upcomingQuery = $pdo->query("SELECT COUNT(*) FROM vaccination_sched_admin_tbl WHERE status = 'Pending'");
$upcomingSchedules = $upcomingQuery->fetchColumn();

$notifQuery = $pdo->prepare("
    SELECT COUNT(*) AS total 
    FROM notifications_tbl 
    WHERE status = 0
");
$notifQuery->execute();
$notifications = $notifQuery->fetchColumn();
?>

<!-- Cards Section -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Total Babies</h5>
      <h3 class="text-primary fw-bold"><?php echo $totalBabies; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Vaccinated</h5>
      <h3 class="text-success fw-bold"><?php echo $vaccinated; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Upcoming Schedules</h5>
      <h3 class="text-warning fw-bold"><?php echo $upcomingSchedules; ?></h3>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card p-3 text-center">
      <h5>Notifications</h5>
      <h3 class="text-danger fw-bold"><?php echo $notifications; ?></h3>
    </div>
  </div>
</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
