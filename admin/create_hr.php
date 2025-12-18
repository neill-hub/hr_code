<?php
session_start();
require_once __DIR__ . '/../Class/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $department = trim($_POST['department']);

    if ($name && $username && $password) {

        $db = (new Database())->connect();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("
            INSERT INTO tbl_hr (name, username, password, department)
            VALUES (?, ?, ?, ?)
        ");

        if ($stmt->execute([$name, $username, $hashedPassword, $department])) {
            $message = "HR account created successfully!";
        } else {
            $message = "Error creating HR account.";
        }
    } else {
        $message = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create HR Account</title>
</head>
<body>

<h2>Create HR Account</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <input type="text" name="name" placeholder="HR Name" required><br><br>
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="text" name="department" placeholder="Department"><br><br>

    <button type="submit">Create HR</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
