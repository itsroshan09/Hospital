<?php
// Assuming you have a database connection established
include('db.php'); // Replace with your actual database connection file

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get username and password from the form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SQL query to check admin credentials using prepared statement
    $sql = "SELECT * FROM admin WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        // Admin found, check password
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            // Password is correct, login successful
            session_start();
            $_SESSION['admin_id'] = $admin['id'];
            echo "<script>window.location.href='/hms/adminpanel.php';</script>";
            exit();
        } else {
            // Password is incorrect
            echo "<script>window.location.href='/hms/login.php?error=invalid_password';</script>";
            exit();
        }
    } else {
        // Admin not found
        echo "<script>window.location.href='/hms/login.php?error=invalid_username';</script>";
        exit();
    }
} else {
    // Redirect if accessed directly
    echo "<script>window.location.href='/hms/login.php';</script>";
    exit();
}
?>
