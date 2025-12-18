<?php
// ===============================
// HRMS LOGIN - index.php
// ===============================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// kung naka-login na, i-redirect agad
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] === 'HR') {
        header("Location: hr/dashboard.php");
        exit;
    } elseif ($_SESSION['role'] === 'Employee') {
        header("Location: employee/dashboard.php");
        exit;
    }
}

require_once __DIR__ . '/class/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $error = "Please fill in all fields.";
    } else {

        $db = (new Database())->connect();

        $tables = [
            'Admin'    => 'tbl_admin',
            'HR'       => 'tbl_hr',
            'Employee' => 'tbl_employee'
        ];

        foreach ($tables as $role => $table) {

            $stmt = $db->prepare("SELECT * FROM $table WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $role;

                // redirect base sa role
                if ($role === 'Admin') {
                    header("Location: admin/dashboard.php");
                } elseif ($role === 'HR') {
                    header("Location: hr/dashboard.php");
                } else {
                    header("Location: employee/dashboard.php");
                }
                exit;
            }
        }

        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HRMS Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }
        .login-box {
            width: 350px;
            margin: 120px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }
        h2 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>HRMS Login</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
