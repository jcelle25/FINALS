<?php
include('../../db_connect.php');

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM users_tbl WHERE user_id = ?");
    $stmt->execute([$user_id]);

    echo "<script>alert('User deleted successfully!'); window.location.href='view_users.php';</script>";
    exit();
} else {
    echo "<script>alert('Invalid user ID!'); window.location.href='view_users.php';</script>";
    exit();
}
?>
