<?php
// view_schedule_parent.php
session_start();
include '../../db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../login.php");
  exit();
}

$user_id = $_SESSION['user_id']; // Logged-in parent’s user ID

try {
  // 🩺 Fetch Upcoming or Pending Schedules
  $query_pending = $pdo->prepare("
    SELECT 
      s.schedule_id,
      b.baby_fname, 
      b.baby_lname,
      v.vaccine_name, 
      s.scheduled_date,
      s.dosage_number,
      s.status,
      CONCAT(u.first_name, ' ', u.last_name) AS bhw_name
    FROM vaccination_sched_admin_tbl s
    JOIN baby_tbl b ON s.baby_id = b.baby_id
    JOIN vaccine_tbl v ON s.vaccine_id = v.vaccine_id
    LEFT JOIN users_tbl u ON s.bhw_id = u.user_id
    WHERE b.parent_id = :user_id
      AND s.status != 'Completed'
    ORDER BY s.scheduled_date ASC
  ");
  $query_pending->execute([':user_id' => $user_id]);
  $pending_schedules = $query_pending->fetchAll(PDO::FETCH_ASSOC);

  // ✅ Fetch Completed Vaccinations (Records)
  $query_completed = $pdo->prepare("
    SELECT 
      s.schedule_id,
      b.baby_fname, 
      b.baby_lname,
      v.vaccine_name, 
      s.scheduled_date,
      s.dosage_number,
      s.status,
      CONCAT(u.first_name, ' ', u.last_name) AS bhw_name
    FROM vaccination_sched_admin_tbl s
    JOIN baby_tbl b ON s.baby_id = b.baby_id
    JOIN vaccine_tbl v ON s.vaccine_id = v.vaccine_id
    LEFT JOIN users_tbl u ON s.bhw_id = u.user_id
    WHERE b.parent_id = :user_id
      AND s.status = 'Completed'
    ORDER BY s.scheduled_date DESC
  ");
  $query_completed->execute([':user_id' => $user_id]);
  $completed_schedules = $query_completed->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Parent | Baby Vaccination Schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">

    <h3 class="fw-bold text-primary mb-4">Your Baby’s Vaccination Schedules</h3>

    <!-- PENDING / UPCOMING SCHEDULES -->
    <div class="card shadow-sm mb-5">
      <div class="card-header bg-info text-white fw-semibold">
        Upcoming / Pending Schedules
      </div>
      <div class="card-body">
        <?php if (empty($pending_schedules)): ?>
          <div class="alert alert-secondary">No upcoming schedules found.</div>
        <?php else: ?>
          <table class="table table-bordered table-striped">
            <thead class="table-info">
              <tr>
                <th>#</th>
                <th>Baby Name</th>
                <th>Vaccine</th>
                <th>Scheduled Date</th>
                <th>Dosage</th>
                <th>BHW/Midwife</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pending_schedules as $sched): ?>
                <tr>
                  <td><?= htmlspecialchars($sched['schedule_id']) ?></td>
                  <td><?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']) ?></td>
                  <td><?= htmlspecialchars($sched['vaccine_name']) ?></td>
                  <td><?= date('F d, Y', strtotime($sched['scheduled_date'])) ?></td>
                  <td><?= htmlspecialchars($sched['dosage_number']) ?></td>
                  <td><?= htmlspecialchars($sched['bhw_name'] ?? 'Not Assigned') ?></td>
                  <td>
                    <span class="badge bg-warning text-dark"><?= htmlspecialchars($sched['status']) ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <!-- COMPLETED RECORDS -->
    <div class="card shadow-sm mb-5">
      <div class="card-header bg-success text-white fw-semibold">
        Completed Vaccination Records
      </div>
      <div class="card-body">
        <?php if (empty($completed_schedules)): ?>
          <div class="alert alert-secondary">No completed vaccination records yet.</div>
        <?php else: ?>
          <table class="table table-bordered table-striped">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Baby Name</th>
                <th>Vaccine</th>
                <th>Date Completed</th>
                <th>Dosage</th>
                <th>BHW/Midwife</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($completed_schedules as $sched): ?>
                <tr>
                  <td><?= htmlspecialchars($sched['schedule_id']) ?></td>
                  <td><?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']) ?></td>
                  <td><?= htmlspecialchars($sched['vaccine_name']) ?></td>
                  <td><?= date('F d, Y', strtotime($sched['scheduled_date'])) ?></td>
                  <td><?= htmlspecialchars($sched['dosage_number']) ?></td>
                  <td><?= htmlspecialchars($sched['bhw_name'] ?? 'Not Assigned') ?></td>
                  <td><span class="badge bg-success">Completed</span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

    <a href="../../dashboard_users.php" class="btn btn-secondary">← Back</a>
  </div>

</body>
</html>
