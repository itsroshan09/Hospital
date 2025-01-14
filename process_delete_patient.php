<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $patient_id = filter_input(INPUT_POST, 'patient_id', FILTER_SANITIZE_STRING);

    // Prepare and execute the SQL query
    $sql = "DELETE FROM patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $patient_id);

    if ($stmt->execute()) {
        echo "<script>window.location.href='patientspage.php' </script>";
    } else {
        echo "Error deleting patient record: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
