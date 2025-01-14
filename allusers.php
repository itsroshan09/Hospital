<?php include 'adminsidebar.php'; ?>
<?php
include('db.php'); // Include your database connection file

// Fetch all users from admin table
$sql = "SELECT id, username FROM admin";
$result = $conn->query($sql);

// Check if there are any users
if ($result->num_rows > 0) {
    // Display users in table format
    echo "<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>All Users</title>
    <style>
    body {
        font-family: 'Arial', sans-serif;
        background: url('images/allusers.jpg');
        margin: 0;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    h1 {
        color: #333;
        margin-bottom: 20px;
        font-size: 28px;
    }

    table {
        width: 50%;
        border-collapse: collapse;
        margin-top: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
        background-color: #fff;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th {
        color: white;
        background-color: #3B0373;
    }

    tr:hover {
        background-color: yellow;
    }
    </style>
</head>
<body>
    
    <h1>All Users</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
            </tr>
        </thead>
        <tbody>";

    // Output data of each row
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . $row["username"] . "</td>
              </tr>";
    }

    echo "</tbody>
    </table>
</body>
</html>";
} else {
    // No users found
    echo "No users found.";
}

// Close the database connection
$conn->close();
?>
