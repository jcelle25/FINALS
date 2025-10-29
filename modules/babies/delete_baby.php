<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $baby_id = $_GET['id'];
    $parent_id = $_SESSION['user_id'];

    $query = "DELETE FROM baby_tbl WHERE baby_id = :baby_id AND parent_id = :parent_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':baby_id' => $baby_id, ':parent_id' => $parent_id]);

    echo "<script>alert('Baby record deleted successfully!'); window.location='view_baby.php';</script>";
}
?>
