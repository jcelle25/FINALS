<?php
include '../../db_connect.php';

// Fetch all babies
$babies = $pdo->query("
    SELECT baby_id, baby_fname, baby_lname, gender, birth_date
    FROM baby_tbl
    ORDER BY baby_fname ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Baby Records</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../css/style.css"> <!-- your custom CSS -->
</head>
<body>
<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Baby Records</h3>
  <div class="card p-4 shadow-sm">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
            <th>Birth Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($babies)): ?>
            <tr><td colspan="5" class="text-center">No baby records found.</td></tr>
          <?php else: ?>
            <?php foreach ($babies as $index => $baby): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($baby['baby_fname']) ?></td>
                <td><?= htmlspecialchars($baby['baby_lname']) ?></td>
                <td><?= htmlspecialchars($baby['gender']) ?></td>
                <td><?= htmlspecialchars($baby['birth_date']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Back Button -->
    <div class="d-flex justify-content-end mt-4">
      <a href="../../dashboard_bhw.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>
