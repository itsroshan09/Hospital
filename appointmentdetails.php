<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $id_to_delete = $_POST['delete'];
    $sql_delete = "DELETE FROM appointments WHERE appointment_id=$id_to_delete";
    if ($conn->query($sql_delete) === TRUE) {
        
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/appointments.png') center no-repeat;
            background-size: cover;
            animation: gradientAnimation 15s ease infinite;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            align-items: center;
        }

        h1 {
            color: #007BFF;
            margin-top: 20px;
        }

        #content-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            width: 100%;
            padding-top: 20px;
        }

        #admin-sidebar {
            width: 20%;
            background-color: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-right: 10px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            margin-right: 30px;
        }

        th, td {
            border: 1px solid #dddddd;
            text-align: center;
            padding: 12px;
        }

        th {
            background-color: #3B0373;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }
            100% {
                background-position: 100% 50%;
            }
        }
    </style>
</head>
<body>
    <h1>Appointment Details</h1>
    <div id="content-container">
        <div id="admin-sidebar">
            <?php include 'adminsidebar.php'; ?>
        </div>
        <table>
            <?php
            // Include the db.php file
            

            // Fetch data from the appointments table
            $sql = "SELECT * FROM appointments";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data in a table
                echo "<tr><th>ID</th><th>Name</th><th>Age</th><th>DOB</th><th>Gender</th><th>Address</th><th>Mobile Number</th><th>Branch</th><th>Doctor</th><th>Date</th><th>Status</th><th>Action</th></tr>";

                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['appointment_id']}</td><td>{$row['patient_name']}</td><td>{$row['age']}</td><td>{$row['dob']}</td><td>{$row['gender']}</td><td>{$row['address']}</td><td>{$row['mobile_number']}</td><td>{$row['branch']}</td><td>{$row['selected_doctor']}</td><td>{$row['appointment_date']}</td><td>{$row['status']}</td><td><form method='post'><button class='delete-btn' type='submit' name='delete' value='" . $row['appointment_id'] . "'>Delete</button></form></td></tr>";
                }
            } else {
                echo "<tr><td colspan='11'>No appointments found.</td></tr>";
            }
            
            // Close connection (This is already handled in db.php)
            // $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
