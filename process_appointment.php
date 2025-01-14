<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection parameters
    include 'db.php';

    // Process form data
    $patient_name = $_POST["patient_name"];
    $age = $_POST["age"];
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $address = $_POST["address"];
    $mobile_number = $_POST["mobile_number"];
    $branch = $_POST["branch"];
    $selected_doctor = $_POST["doctor"];

    // SQL query to insert data into the appointments table
    $sql = "INSERT INTO appointments (patient_name, age, dob, gender, address, mobile_number, branch, selected_doctor)
            VALUES ('$patient_name', $age, '$dob', '$gender', '$address', '$mobile_number', '$branch', '$selected_doctor')";

    if ($conn->query($sql) === TRUE) {
        // Appointment data successfully inserted
        // Redirect to a thank you or confirmation page
        header("Location: https://rzp.io/l/rOC12sY1A");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close();
}
?>
