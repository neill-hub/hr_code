<?php
session_start();
require_once __DIR__ . '/../Class/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("../index.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Personal info
    $fname = trim($_POST['fname']);
    $mname = trim($_POST['mname']);
    $lname = trim($_POST['lname']);
    $bdate = $_POST['bdate'];
    $sex = $_POST['sex'];
    $age = trim($_POST['age']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $econtact = trim($_POST['econtact']);
    $ntion = trim($_POST['ntion']);
    $cstatus = trim($_POST['cstatus']);

    // Job info
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $position = trim($_POST['position']);
    $department = trim($_POST['department']);
    $status = $_POST['status'];

    if ($fname && $lname && $username && $password) {

        $db = (new Database())->connect();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $db->prepare("
            INSERT INTO tbl_employee
            (username, password, fname, mname, lname, bdate, sex, age, address, contact, econtact, ntion, cstatus, position, department, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if ($stmt->execute([
            $username, $hashedPassword, $fname, $mname, $lname, $bdate, $sex, $age,
            $address, $contact, $econtact, $ntion, $cstatus, $position, $department, $status
        ])) {
            $message = "Employee account created successfully!";
        } else {
            $message = "Error creating Employee account.";
        }

    } else {
        $message = "Please fill in all required fields (First Name, Last Name, Username, Password).";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Employee Account</title>
</head>
<body>

<h2>Create Employee Account</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    <h3>Personal Info</h3>
    <input type="text" name="fname" placeholder="First Name" required><br><br>
    <input type="text" name="mname" placeholder="Middle Name"><br><br>
    <input type="text" name="lname" placeholder="Last Name" required><br><br>
    <input type="date" name="bdate" placeholder="Birth Date"><br><br>
    <select name="sex">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select><br><br>
    <input type="number" name="age" placeholder="Age"><br><br>
    <textarea name="address" placeholder="Address"></textarea><br><br>
    <input type="text" name="contact" placeholder="Contact Number"><br><br>
    <input type="text" name="econtact" placeholder="Emergency Contact"><br><br>
    <input type="text" name="ntion" placeholder="Nationality"><br><br>
    <input type="text" name="cstatus" placeholder="Civil Status"><br><br>

    <h3>Job Info</h3>
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="text" name="position" placeholder="Position"><br><br>
    <input type="text" name="department" placeholder="Department"><br><br>
    <select name="status">
        <option value="Active">Active</option>
        <option value="On Leave">On Leave</option>
        <option value="Resigned">Resigned</option>
    </select><br><br>

    <button type="submit">Create Employee</button>
</form>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
?>