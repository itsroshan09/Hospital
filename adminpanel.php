<?php
include('db.php');
// Your main page

// Start session to get the user ID
session_start();

// Check if the user is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get the user ID from the session
$userID = $_SESSION['admin_id']; // Replace with the actual session variable for user ID



// Fetch the username from the database
$sql = "SELECT username FROM admin WHERE id = $userID";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        $username = $row['username'];
    }
} else {
    $username = "Unknown";
}


$sql = "SELECT COUNT(*) AS total_rows FROM messages";
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_rows = $row['total_rows'];
} else {
    $total_rows = "Error: " . mysqli_error($conn);
}


$sql = "SELECT COUNT(*) AS total_rows2 FROM appointments";
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_rows2 = $row['total_rows2'];
} else {
    $total_rows2 = "Error: " . mysqli_error($conn);
}

$sql = "SELECT COUNT(*) AS total_rows3 FROM patients";
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_rows3 = $row['total_rows3'];
} else {
    $total_rows3 = "Error: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/adminpanel.css">
    <title>Admin Panel</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: url('images/administration.jpg') no-repeat center;
            background-size: cover;
        }

        a {
            text-decoration: none;
        }

        .admin-container {
            margin-top: auto;
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            width: 100%;
        }

        .card {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            width: 20%;
            border-radius: 5%;
            margin-bottom: 20px;
            margin-left: 25%;
            background: linear-gradient(123deg, #123, #237, #437);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .card:hover {
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.6);
        }

        .container {
            padding: 2px 16px;
        }

        h1 {
        text-align: center;
        padding-top: 30px;
        font-size: 40px;
        font-family: 'Monotype Corsiva';
        font-weight: 800;
        color: #FFF;
    }
    </style>

</head>

<body>

    <div class="sidebar-container">
        <!-- Sidebar -->
        <?php include 'adminsidebar.php'; ?>
    </div>

    <div>
        <h1 style="margin-top: 49%; margin-left: -300px">Hello<span style="color: #f7403b;"> <?php echo $username; ?></span></h1>
    </div>

    <div class="admin-container">

        <div class="card">
            <a href="allmsg.php" style=" color:white;"><img src="images/messagelogo.png" alt="Avatar" style="width:100%"></a>
            <div class="container">
                <h2><b><a href="allmsg.php" style=" color:white;">Messages</a></b></h2>
                <h3>Total Messages : <?php echo $total_rows; ?> </h3>
            </div>
        </div>

        <div class="card">
            <a href="appointmentdetails.php" style=" color:white;"> <img src="images/appointment.png" alt="Avatar" style="width:70%; margin-left: 35px"></a>
            <div class="container">
                <h2><b><a href="appointmentdetails.php" style=" color:white;">Appointments</a></b></h2>
                <h3>Total Appointments : <?php echo $total_rows2; ?> </h3>
            </div>
        </div>

        <div class="card" style="margin-top: -100px;">
            <a href="allpatients.php" style=" color:white;"><img src="images/patientscard.png" alt="Avatar" style="width:70%; margin-left: 40px"></a>
            <div class="container">
                <h2><b><a href="allpatients.php" style=" color:white;">Patients</a></b></h2>
                <h3>Total Patients : <?php echo $total_rows3; ?> </h3>
            </div>
        </div>
    </div>

</body>

</html>