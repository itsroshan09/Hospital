<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Messages</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/allmsg.png');
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            display: flex;
            flex-direction: column;
            font-size: 18px;
            min-height: 100vh;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            margin-top: 20px;
        }

        #admin-sidebar {
            width: 20%;
            background-color: #f0f0f0;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }

        h1 {
            color: #ccc;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
            margin-left: 50%;
        }

        table {
            border-collapse: collapse;
            width: 170%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #FDF439;
        }

        tr {
            background-color: #f2f2f2;
            transition: background-color 0.3s;
        }

        tr:hover {
            background-color: #ffffff;
        }

        .delete-btn {
            background-color: #ff4d4d;
            color: #fff;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>

<div class="container">
    <?php include 'adminsidebar.php'; ?>
    <!-- Include adminsidebar.php here if needed -->
    <div>
        <h1>All Messages</h1>

        <?php
        include 'db.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
            $id_to_delete = $_POST['delete'];
            $sql_delete = "DELETE FROM messages WHERE id=$id_to_delete";
            if ($conn->query($sql_delete) === TRUE) {
                // Record deleted successfully
                header("Refresh:0");
            } else {
                echo "Error deleting record: " . $conn->error;
            }
        }

        $sql = "SELECT * FROM messages";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Name</th><th>Message</th><th>Time</th><th>Action</th></tr>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['message'] . "</td>";
                echo "<td>" . $row['timestamp'] . "</td>";
                echo "<td><form method='post'><button class='delete-btn' type='submit' name='delete' value='" . $row['id'] . "'>Delete</button></form></td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "No records found";
        }

        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
