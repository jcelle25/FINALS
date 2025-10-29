<?php
session_start();

// Handle logout if confirmed
if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
    session_unset();
    session_destroy();

    echo "<script>
            alert('You have been logged out successfully.');
            window.location.href = 'login.php'; // Adjust if login.php is elsewhere
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Logout Confirmation</title>
<style>
.overlay {
    position: fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center;
}
.logout-modal {
    background:#fff; padding:30px; border-radius:12px; text-align:center; max-width:400px; width:90%;
}
.logout-modal-actions { margin-top:20px; display:flex; justify-content:space-around; }
.confirm-btn { background:#e53935; color:#fff; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; }
.cancel-btn { background:#bbb; color:#fff; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; }
</style>
</head>
<body>
<div class="overlay">
    <div class="logout-modal">
        <h2>Are you sure you want to logout?</h2>
        <div class="logout-modal-actions">
            <button class="confirm-btn" onclick="confirmLogout()">Yes, Logout</button>
            <button class="cancel-btn" onclick="cancelLogout()">Cancel</button>
        </div>
    </div>
</div>

<script>
function confirmLogout() {
    // Add ?confirm=true to the current file URL
    window.location.href = window.location.pathname + '?confirm=true';
}

function cancelLogout() {
    // Go back to previous page
    window.history.back();
}
</script>
</body>
</html>
