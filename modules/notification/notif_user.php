
<?php
include __DIR__ . '/../../db_connect.php';

$today = new DateTime();

$parents = $pdo->query("SELECT user_id FROM users_tbl WHERE role='Parent'")->fetchAll(PDO::FETCH_ASSOC);

foreach ($parents as $parent) {
    $user_id = $parent['user_id'];

    $schedules = $pdo->prepare("
        SELECT s.schedule_id, s.scheduled_date, s.status
        FROM vaccination_sched_admin_tbl s
        JOIN baby_tbl b ON s.baby_id = b.baby_id
        WHERE b.parent_id = :user_id
    ");
    $schedules->execute([':user_id' => $user_id]);
    $schedules = $schedules->fetchAll(PDO::FETCH_ASSOC);

    foreach ($schedules as $sched) {
        $scheduleDate = new DateTime($sched['scheduled_date']);
        $daysLeft = (int)$today->diff($scheduleDate)->format('%r%a');

        if ($daysLeft <= 3 && $daysLeft >= 0 && $sched['status'] !== 'Completed') {
            $message = "Reminder: Your baby's vaccination is scheduled on " . $scheduleDate->format('F d, Y') . ".";
            $pdo->prepare("
                INSERT INTO notifications_tbl (user_id, message, date_sent, status)
                SELECT :user_id, :message, NOW(), 'Unread'
                WHERE NOT EXISTS (
                    SELECT 1 FROM notifications_tbl
                    WHERE user_id = :user_id AND message = :message
                )
            ")->execute([':user_id'=>$user_id, ':message'=>$message]);
        }

        if ($sched['status'] === 'Completed') {
            $message = "Your baby's vaccination on " . $scheduleDate->format('F d, Y') . " is completed!";
            $pdo->prepare("
                INSERT INTO notifications_tbl (user_id, message, date_sent, status)
                SELECT :user_id, :message, NOW(), 'Unread'
                WHERE NOT EXISTS (
                    SELECT 1 FROM notifications_tbl
                    WHERE user_id = :user_id AND message = :message
                )
            ")->execute([':user_id'=>$user_id, ':message'=>$message]);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent | Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="fw-bold text-primary mb-4">Your Notifications</h3>

    <?php if (empty($notifications)): ?>
        <div class="alert alert-info">No notifications yet.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($notifications as $notif): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center
                    <?= $notif['status'] === 'Unread' ? 'fw-bold bg-warning-subtle' : '' ?>">
                    <?= htmlspecialchars($notif['message']) ?>
                    <span class="badge bg-primary rounded-pill">
                        <?= date('M d, Y', strtotime($notif['date_sent'])) ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <a href="../../dashboard_users.php" class="btn btn-secondary mt-3">← Back</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
