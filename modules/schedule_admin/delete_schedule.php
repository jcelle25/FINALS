<?php
include '../../db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM vaccination_sched_admin_tbl WHERE schedule_id = :id");
    $stmt->execute([':id' => $id]);

    echo "<script>alert('Schedule deleted successfully!'); window.location='view_schedule_admin.php';</script>";
} else {
    header("Location: view_schedule.php");
    exit();
}
?>
