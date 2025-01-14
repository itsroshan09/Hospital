<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Patients</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/allpatients.jpg') center no-repeat;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            justify-content: center;
            min-height: 100vh;
        }

        #adminsidebar {
            width: 20%;
            background-color: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }

        #table-container {
            width: 80%;
        }

        h1 {
            color: #F00;
            margin-top: 20px;
            text-align: center;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 5%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #3B0373;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<div id="adminsidebar">
    <?php include 'adminsidebar.php'; ?>
</div>

<div id="table-container">
    <h1>All Patients</h1>

    <?php
    include 'db.php';
    $sql = "SELECT * FROM patients";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>Patient ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Date of Birth</th><th>Address</th><th>Mobile Number</th><th>Admit Date</th><th>Discharge Date</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['patient_id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['age'] . "</td>";
            echo "<td>" . $row['gender'] . "</td>";
            echo "<td>" . $row['dob'] . "</td>";
            echo "<td>" . $row['address'] . "</td>";
            echo "<td>" . $row['mobile_number'] . "</td>";
            echo "<td>" . $row['admit_date'] . "</td>";
            echo "<td>" . $row['discharge_date'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "No records found";
    }

    $conn->close();
    ?>
</div>

</body>
</html>
