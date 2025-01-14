<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('images/patients.png') center no-repeat;
            margin: 0;
            background-size: cover;
            padding: 0;
        }

        .container {
            text-align: center;
            max-width: 30%;
            margin: 10% auto;
            /* Center the container horizontally */
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            border: 2px solid black;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            padding: 20px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        button {
            background-color: #007bff;
            color: #fff;
            padding: 12px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
            transition: background-color 0.3s;
            width: 200px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .delete {
            background-color: red;
        }
    </style>
</head>

<body>
    <?php include 'adminsidebar.php'; ?>
    <div class="container">
        <h1>Patients Page</h1>

        <button onclick="window.location.href='allpatients.php'">All Patients</button>

        <form action="addpatient.php" method="post">
            <button type="submit">Add Patient</button>
        </form>

        <form action="deletepatient.php" method="post">
            <button type="submit" class="delete">Delete Patient</button>
        </form>
    </div>
</body>

</html>