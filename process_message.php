<?php
// Include your database connection file
include('db.php'); // Change the filename as per your setup

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $message = $_POST['message'];

    // SQL query to insert data into the messages table
    $sql = "INSERT INTO messages (name, message, timestamp) VALUES (?, ?, NOW())";

    // Prepare and execute the SQL query
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $name, $message);

    if ($stmt->execute()) {
        echo '<script>window.location.href="/hms/index.php";</script>';

    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // Redirect if the form is not submitted
    header("Location: index.php");
    exit();
}
?>
