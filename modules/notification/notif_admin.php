<?php
session_start();
include __DIR__ . '/../../db_connect.php'; // Adjust path

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'bhw') {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch all notifications for admin, latest first
    $notifQuery = $pdo->prepare("
        SELECT notif_id, message, date_sent, status
        FROM notifications_tbl
        WHERE user_id = :user_id
        ORDER BY date_sent DESC
    ");
    $notifQuery->execute([':user_id' => $user_id]);
    $notifications = $notifQuery->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="fw-bold text-primary mb-4">Admin Notifications</h3>

    <?php if (empty($notifications)): ?>
        <div class="alert alert-info">No notifications yet.</div>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($notifications as $notif): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center
                    <?= $notif['statu'] === 'Unread' ? 'fw-bold bg-light-warning' : '' ?>">
                    <?= htmlspecialchars($notif['message']) ?>
                    <span class="badge bg-primary rounded-pill"><?= date('M d, Y', strtotime($notif['date_sent'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

     <a href="../../dashboard_bhw.php" class="btn btn-secondary mt-3">← Back</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
