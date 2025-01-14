<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('images/deleteusers.jpg') center no-repeat;
            background-size: cover;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form {
            background: rgba(255, 255, 255, 0.9); /* Semi-transparent background */
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3); /* Soft shadow */
            width: 300px;
            padding: 20px;
            border: 2px solid #a2ddb6; /* Light green border */
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #000;
        }

        select,
        button {
            width: calc(100% - 16px);
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            background-color: #fff;
        }

        button {
            background-color: #ff5757;
            /* Red color for delete */
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #e14b4b;
        }
    </style>
</head>

<body>
    <?php include 'adminsidebar.php'; ?>
    <!-- Delete user form -->
    <form action="process_delete_user.php" method="post">
        <label for="username">Select User:</label>
        <select id="username" name="username" required>
            <option value="">Select User</option>
            <?php
            include 'db.php';
            $sql = "SELECT username FROM admin";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['username'] . "'>" . $row['username'] . "</option>";
                }
            }
            $conn->close();
            ?>
        </select>

        <button type="submit" class="delete">Delete User</button>
    </form>
</body>

</html>
