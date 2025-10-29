<?php
include '../../db_connect.php';

$$query = $pdo->query("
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
  ORDER BY s.scheduled_date ASC
");

$schedules = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin | View Schedules</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h3 class="fw-bold text-primary mb-4">Vaccination Schedules (Admin)</h3>
    <a href="add_schedule_admin.php" class="btn btn-success mb-3">+ Add New Schedule</a>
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
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($schedules)): ?>
          <tr><td colspan="8" class="text-center">No schedules found.</td></tr>
        <?php else: ?>
          <?php foreach ($schedules as $sched): ?>
            <tr>
              <td><?= htmlspecialchars($sched['schedule_id']) ?></td>
              <td><?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']) ?></td>
              <td><?= htmlspecialchars($sched['vaccine_name']) ?></td>
              <td><?= htmlspecialchars($sched['scheduled_date']) ?></td>
              <td><?= htmlspecialchars($sched['dosage_number']) ?></td>
              <td><?= htmlspecialchars($sched['bhw_name'] ?? '') ?></td>
              <td><?= htmlspecialchars(($sched['bhw_fname'] ?? '') . ' ' . ($sched['bhw_lname'] ?? '')) ?></td>
              <td><?= htmlspecialchars($sched['status']) ?></td>
              <td>
                <a href="delete_schedule.php?id=<?= $sched['schedule_id'] ?>" 
                   onclick="return confirm('Delete this schedule?')" 
                   class="btn btn-danger btn-sm">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
