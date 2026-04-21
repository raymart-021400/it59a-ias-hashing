<?php
$conn = new mysqli("localhost", "root", "", "mark");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>