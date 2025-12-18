<?php
session_start();
require_once __DIR__ . '/../class/database.php'; // correct relative path

// Check if user is logged in and is Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Employee') {
    header("Location: ../index.php");
    exit;
}

// Fetch some stats
$db = (new Database())->connect();

// Count HRs
$stmt = $db->query("SELECT COUNT(*) AS total_hr FROM tbl_hr");
$hrCount = $stmt->fetch(PDO::FETCH_ASSOC)['total_hr'];

// Count Employees
$stmt = $db->query("SELECT COUNT(*) AS total_emp FROM tbl_employee");
$empCount = $stmt->fetch(PDO::FETCH_ASSOC)['total_emp'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container { width: 800px; margin: 50px auto; }
        h2 { text-align: center; }
        .stats, .actions { margin: 20px 0; }
        .stats div, .actions a { margin: 10px 0; padding: 10px; background: #fff; border-radius: 5px; display: block; text-decoration: none; color: #333; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        .actions a:hover { background: #007bff; color: white; }
        .logout { text-align: right; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Welcome, Admin!</h2>

    <div class="stats">
        <div>Total HR Accounts: <?php echo $hrCount; ?></div>
        <div>Total Employee Accounts: <?php echo $empCount; ?></div>
    </div>

    <div class="actions">
        <a href="create_hr.php">Create New HR Account</a>
        <a href="create_emp.php">Create New Employee Account</a>
    </div>

    <div class="logout">
        <a href="../logout.php">Logout</a>
    </div>
</div>


</body>
</html>
