<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        echo "All fields required";
        exit;
    }

    // hash password
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 9 ]);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);

    if ($stmt->execute()) {
        echo "✅ Registered successfully <br><a href='index.php'>Login</a>";
    } else {
        echo "❌ Username already exists";
    }
}
?