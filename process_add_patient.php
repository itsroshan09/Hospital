<?php
include 'db.php';  // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $address = $_POST["address"];
    $mobile_number = $_POST["mobile_number"];
    $admit_date = $_POST["admit_date"];
    $discharge_date = $_POST["discharge_date"];

    // Insert data into the patients table
    $sql = "INSERT INTO patients (name, age, gender, dob, address, mobile_number, admit_date, discharge_date) 
            VALUES ('$name', '$age', '$gender', '$dob', '$address', '$mobile_number', '$admit_date', '$discharge_date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href='patientspage.php' </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "Invalid request!";
}

// Close the database connection
$conn->close();
?>
