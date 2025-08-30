<?php
require "databaseconn.php"; // connect to DB

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $fullname = trim($_POST["fullname"]);
    $password = $_POST["password"];
    $confirm  = $_POST["confirm_password"];

    // ✅ Check if passwords match
    if ($password !== $confirm) {
        echo "Passwords do not match";
        exit();
    }

    // ✅ Check if username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Username already taken";
        exit();
    }
    $check->close();

    // ✅ Hash password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert into database
    $stmt = $conn->prepare("INSERT INTO users (username, fullname, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $fullname, $hashedPassword);

    if ($stmt->execute()) {
        echo "success"; // AJAX will redirect
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
