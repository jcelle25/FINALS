<?php
// Include database connection
include '../../db_connect.php'; // Adjust path if needed

// Fetch Completed Vaccinations
$completed_vaccines = $pdo->query("
    SELECT 
        s.schedule_id,
        CONCAT(b.baby_fname, ' ', b.baby_lname) AS baby_name,
        v.vaccine_name,
        s.scheduled_date,
        s.dosage_number,
        CONCAT(h.fname, ' ', h.lname) AS bhw_name,
        s.status
    FROM vaccination_sched_admin_tbl s
    JOIN baby_tbl b ON s.baby_id = b.baby_id
    JOIN vaccine_tbl v ON s.vaccine_id = v.vaccine_id
    LEFT JOIN bhw_tbl h ON s.bhw_id = h.bhw_id
    WHERE s.status = 'Completed'
    ORDER BY s.scheduled_date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Completed Vaccinations</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../../css/style.css"> <!-- Adjust path -->
</head>
<body>
<div class="container my-5">
    <div class="card p-4 mb-5">
        <h3 class="text-primary fw-bold mb-4">Completed Vaccinations</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Baby</th>
                        <th>Vaccine</th>
                        <th>Schedule Date</th>
                        <th>Dosage</th>
                        <th>Assigned BHW</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($completed_vaccines)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No completed vaccinations yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($completed_vaccines as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($row['baby_name']); ?></td>
                                <td><?= htmlspecialchars($row['vaccine_name']); ?></td>
                                <td><?= htmlspecialchars($row['scheduled_date']); ?></td>
                                <td><?= htmlspecialchars($row['dosage_number']); ?></td>
                                <td><?= htmlspecialchars($row['bhw_name'] ?? 'Not Assigned'); ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Back to Dashboard Button -->
        <div class="d-flex justify-content-end mt-4">
            <a href="../../dashboard_bhw.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>
