<?php
include('db.php'); // Include your database connection file

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Validate input (you might want to add more validation)

    // Check if the provided username exists
    $sql = "SELECT * FROM admin WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User found, proceed with deletion
        $deleteSql = "DELETE FROM admin WHERE username = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("s", $username);

        if ($deleteStmt->execute()) {
            // User deleted successfully
            header("Location: users.php?delete=success");
            exit();
        } else {
            // Deletion failed
            header("Location: users.php?error=delete_failed");
            exit();
        }
    } else {
        // User not found
        header("Location: users.php?error=user_not_found");
        exit();
    }
} else {
    // Redirect if the form is not submitted
    header("Location: users.php");
    exit();
}
?>