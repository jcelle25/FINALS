<?php
// Include database connection
include '../../db_connect.php';


// Fetch Babies WITHOUT schedules yet
$babies = $pdo->query("
    SELECT b.baby_id, CONCAT(b.baby_fname, ' ', b.baby_lname) AS baby_name
    FROM baby_tbl b
    WHERE b.baby_id NOT IN (
        SELECT baby_id FROM vaccination_sched_admin_tbl
    )
    ORDER BY b.baby_fname ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch Vaccine List
$vaccines = $pdo->query("
    SELECT vaccine_id, vaccine_name, dosage_number, age_required_months
    FROM vaccine_tbl
    ORDER BY vaccine_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch BHW / Midwife List
$staff = $pdo->query("
    SELECT bhw_id, CONCAT(fname, ' ', lname, ' (', role, ')') AS staff_name
    FROM bhw_tbl
    ORDER BY role ASC, fname ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Handle Schedule Adding or Updating
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schedule_id = $_POST['schedule_id'] ?? null;
    $baby_id = $_POST['baby_id'] ?? null;
    $vaccine_id = $_POST['vaccine_id'] ?? null;
    $scheduled_date = $_POST['scheduled_date'] ?? null;
    $dosage_number = $_POST['dosage_number'] ?? null;
    $bhw_id = $_POST['bhw_id'] ?? null;

    // Default status
    $status = "Pending";

    // Determine if the date is today or in the past → mark as Completed
    if ($scheduled_date && strtotime($scheduled_date) <= strtotime(date('Y-m-d'))) {
        $status = "Completed";
    }

    // Validate inputs
    if (!$baby_id || !$vaccine_id || !$scheduled_date || !$dosage_number || !$bhw_id) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        try {
            if ($schedule_id) {
                // Update existing schedule
                $stmt = $pdo->prepare("
                    UPDATE vaccination_sched_admin_tbl
                    SET vaccine_id = :vaccine_id,
                        scheduled_date = :scheduled_date,
                        dosage_number = :dosage_number,
                        bhw_id = :bhw_id,
                        status = :status
                    WHERE schedule_id = :schedule_id
                ");
                $stmt->execute([
                    ':vaccine_id' => $vaccine_id,
                    ':scheduled_date' => $scheduled_date,
                    ':dosage_number' => $dosage_number,
                    ':bhw_id' => $bhw_id,
                    ':status' => $status,
                    ':schedule_id' => $schedule_id
                ]);

                // If completed, move to records (set to Archived)
                if ($status === "Completed") {
                    $pdo->prepare("
                        UPDATE vaccination_sched_admin_tbl
                        SET status = 'Archived'
                        WHERE schedule_id = :schedule_id
                    ")->execute([':schedule_id' => $schedule_id]);
                    $message = "Schedule marked as Completed and moved to Records!";
                } else {
                    $message = "Schedule updated successfully!";
                }
            } else {
                // Add new schedule
                $stmt = $pdo->prepare("
                    INSERT INTO vaccination_sched_admin_tbl 
                    (baby_id, vaccine_id, scheduled_date, dosage_number, bhw_id, status)
                    VALUES (:baby_id, :vaccine_id, :scheduled_date, :dosage_number, :bhw_id, :status)
                ");
                $stmt->execute([
                    ':baby_id' => $baby_id,
                    ':vaccine_id' => $vaccine_id,
                    ':scheduled_date' => $scheduled_date,
                    ':dosage_number' => $dosage_number,
                    ':bhw_id' => $bhw_id,
                    ':status' => $status
                ]);

                $message = ($status === "Completed")
                    ? "Schedule added and automatically marked as Completed!"
                    : "Schedule added successfully!";
            }

            echo "<script>
                    alert('$message');
                    window.location.href='add_schedule.php';
                  </script>";
            exit;
        } catch (PDOException $e) {
            echo "<script>alert('Database Error: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}

// Fetch all existing schedules
$schedules = $pdo->query("
    SELECT 
        s.schedule_id,
        b.baby_id,
        b.baby_fname,
        b.baby_lname,
        v.vaccine_id,
        v.vaccine_name,
        s.scheduled_date,
        s.dosage_number,
        CASE 
            WHEN s.scheduled_date <= CURDATE() THEN 'Completed'
            ELSE s.status
        END AS status,
        s.bhw_id,
        CONCAT(h.fname, ' ', h.lname) AS bhw_name
    FROM vaccination_sched_admin_tbl s
    JOIN baby_tbl b ON s.baby_id = b.baby_id
    JOIN vaccine_tbl v ON s.vaccine_id = v.vaccine_id
    LEFT JOIN bhw_tbl h ON s.bhw_id = h.bhw_id
    ORDER BY s.scheduled_date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add & Edit Vaccination Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .table th { background-color: #0d6efd; color: #fff; }
        h3 { color: #0d6efd; }
        .loading { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card p-4 mb-5">
        <h3 class="text-center fw-bold mb-4" id="formTitle">Add Vaccination Schedule</h3>

        <form method="POST" id="scheduleForm">
            <input type="hidden" name="schedule_id" id="scheduleId">

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Baby (No Schedule Yet)</label>
                    <select name="baby_id" class="form-select" id="babySelect" required>
                        <option value="">-- Select Baby --</option>
                        <?php if (empty($babies)): ?>
                            <option disabled>No unscheduled babies available</option>
                        <?php else: ?>
                            <?php foreach ($babies as $baby): ?>
                                <option value="<?= htmlspecialchars($baby['baby_id']); ?>">
                                    <?= htmlspecialchars($baby['baby_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Vaccine</label>
                    <select name="vaccine_id" class="form-select" id="vaccineSelect" required>
                        <option value="">-- Select Vaccine --</option>
                        <?php foreach ($vaccines as $v): ?>
                            <option value="<?= htmlspecialchars($v['vaccine_id']); ?>">
                                <?= htmlspecialchars($v['vaccine_name']); ?> 
                                (<?= htmlspecialchars($v['age_required_months']); ?> mos, Dose <?= htmlspecialchars($v['dosage_number']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Dosage</label>
                    <input type="number" name="dosage_number" id="dosageInput" class="form-control" min="1" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Scheduled Date</label>
                    <input type="date" name="scheduled_date" id="dateInput" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Assigned BHW / Midwife</label>
                    <select name="bhw_id" class="form-select" id="bhwSelect" required>
                        <option value="">-- Select Staff --</option>
                        <?php foreach ($staff as $person): ?>
                            <option value="<?= htmlspecialchars($person['bhw_id']); ?>">
                                <?= htmlspecialchars($person['staff_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary w-50 fw-semibold" id="submitBtn">Add / Update Schedule</button>
                <a href="../../dashboard_bhw.php" class="btn btn-secondary w-50 ms-2">Back</a>
            </div>
        </form>
    </div>

    <div class="card p-4 mb-5">
        <h4 class="text-primary fw-bold mb-3">Existing Schedules</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Baby</th>
                        <th>Vaccine</th>
                        <th>Schedule Date</th>
                        <th>Dosage</th>
                        <th>Assigned BHW</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr><td colspan="8" class="text-center text-muted">No schedules found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $sched): ?>
                            <tr>
                                <td><?= htmlspecialchars($sched['schedule_id']); ?></td>
                                <td><?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']); ?></td>
                                <td><?= htmlspecialchars($sched['vaccine_name']); ?></td>
                                <td><?= htmlspecialchars($sched['scheduled_date']); ?></td>
                                <td><?= htmlspecialchars($sched['dosage_number']); ?></td>
                                <td><?= htmlspecialchars($sched['bhw_name'] ?? 'Not Assigned'); ?></td>
                                <td><?= htmlspecialchars($sched['status']); ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm editBtn"
                                        data-schedule_id="<?= $sched['schedule_id']; ?>"
                                        data-baby_id="<?= $sched['baby_id']; ?>"
                                        data-baby_name="<?= htmlspecialchars($sched['baby_fname'] . ' ' . $sched['baby_lname']); ?>"
                                        data-vaccine_id="<?= $sched['vaccine_id']; ?>"
                                        data-dosage_number="<?= $sched['dosage_number']; ?>"
                                        data-scheduled_date="<?= $sched['scheduled_date']; ?>"
                                        data-bhw_id="<?= $sched['bhw_id']; ?>"
                                        data-status="<?= htmlspecialchars($sched['status']); ?>">
                                        Edit
                                    </button>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="loading" id="loadingSpinner">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.editBtn');

    editButtons.forEach(btn => {
        btn.addEventListener('click', async function () {
            const status = this.dataset.status;

            // ✅ If Completed, automatically move to Records
            if (status && status.toLowerCase() === 'completed') {
                if (confirm("This schedule is already completed. Move it to Records?")) {
                    try {
                        const response = await fetch('record_.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'schedule_id=' + encodeURIComponent(this.dataset.schedule_id)
                        });

                        const result = await response.text();
                        alert(result);
                        location.reload(); // Refresh the page to update the table
                    } catch (err) {
                        alert("Error moving to records: " + err.message);
                    }
                }
                return;
            }

            // ✅ Otherwise, open for editing
            window.scrollTo({ top: 0, behavior: 'smooth' });
            document.getElementById('formTitle').textContent = "Edit Vaccination Schedule";
            document.getElementById('scheduleId').value = this.dataset.schedule_id;
            document.getElementById('vaccineSelect').value = this.dataset.vaccine_id;
            document.getElementById('dosageInput').value = this.dataset.dosage_number;
            document.getElementById('dateInput').value = this.dataset.scheduled_date;
            document.getElementById('bhwSelect').value = this.dataset.bhw_id;

            // ✅ Add missing baby name dynamically
            const babySelect = document.getElementById('babySelect');
            const babyId = this.dataset.baby_id;
            const babyName = this.dataset.baby_name;
            let exists = [...babySelect.options].some(opt => opt.value === babyId);
            if (!exists) {
                const newOpt = new Option(babyName, babyId, true, true);
                babySelect.add(newOpt);
            } else {
                babySelect.value = babyId;
            }
        });
    });
});
</script>

</body>
</html>
