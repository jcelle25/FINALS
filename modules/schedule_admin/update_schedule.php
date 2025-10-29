<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','bhw'])) {
    header("Location: ../../login.php");
    exit();
}

if(isset($_GET['schedule_id']) && isset($_GET['status'])){
    $stmt = $pdo->prepare("UPDATE schedule_tbl SET status = :status WHERE schedule_id = :id");
    $stmt->execute([
        ':status'=>$_GET['status'],
        ':id'=>$_GET['schedule_id']
    ]);
}

header("Location: view_schedule_admin.php");
exit();
