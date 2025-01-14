<?php
$host = "localhost";
$username = "roshan";
$password = "roshan";
$database = "hms";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function registerUser($username, $password, $role) {
    global $conn;
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password_hash, role) VALUES ('$username', '$hashedPassword', '$role')";
    $result = $conn->query($sql);
    return $result;
}
?>
