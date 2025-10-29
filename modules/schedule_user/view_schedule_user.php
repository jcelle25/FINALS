<?php
// view_schedule_parent.php
session_start();
include __DIR__ . '/../../db_connect.php';


// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: ../../login.php");
  exit();
}

$user_id = $_SESSION['user_id']; // Logged-in parent’s user ID

try {
  // Prepare query to get the schedules of the parent's babies
  $query = $pdo->prepare("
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
    ORDER BY s.scheduled_date ASC
  ");

  $query->execute([':user_id' => $user_id]);
  $schedules = $query->fetchAll(PDO::FETCH_ASSOC);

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
    <h3 class="fw-bold text-primary mb-4">Your Baby’s Vaccination Schedule</h3>

    <?php if (empty($schedules)): ?>
      <div class="alert alert-info">No vaccination schedules found for your baby.</div>
    <?php else: ?>
      <table class="table table-bordered table-striped">
        <thead class="table-primary">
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
          <?php foreach ($schedules as $sched): ?>
            <tr>
              <td><?= htmlspecialchars($sched['schedule_id']) ?></td>
              <td><?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']) ?></td>
              <td><?= htmlspecialchars($sched['vaccine_name']) ?></td>
              <td><?= date('F d, Y', strtotime($sched['scheduled_date'])) ?></td>
              <td><?= htmlspecialchars($sched['dosage_number']) ?></td>
              <td><?= htmlspecialchars($sched['bhw_name'] ?? 'Not Assigned') ?></td>
              <td>
                <?php if ($sched['status'] === 'Pending'): ?>
                  <span class="badge bg-warning text-dark">Pending</span>
                <?php elseif ($sched['status'] === 'Completed'): ?>
                  <span class="badge bg-success">Completed</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= htmlspecialchars($sched['status']) ?></span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

    <a href="../../dashboard_users.php" class="btn btn-secondary mt-3">← Back</a>

  </div>

</body>
</html>
