<?php
require_once __DIR__ . '/class/database.php'; // updated path

$db = (new Database())->connect();

// Palitan ito ng gusto mong username at password
$username = "admin";  
$password = "admin123";  

// Hash ang password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $db->prepare("INSERT INTO tbl_admin (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashedPassword]);
    echo "Admin account created successfully!<br>";
    echo "Username: $username <br>";
    echo "Password: $password";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // duplicate entry
        echo "Admin account already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
