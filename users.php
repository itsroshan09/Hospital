<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/users.jpg') center no-repeat;
            background-size: cover;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            background: transparent;
            backdrop-filter: blur(8px);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 300px;
            margin: 30px auto;
            border: #a2ddb6 2px solid;
            padding: 20px;
            text-align: center;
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
            width: 80%;
        }
        footer {
    background-color: #333;
    color: #fff;
    padding: 0px 0;
    margin-top:100px;
    text-align: center; /* Center align the content */
}

        button:hover {
            background-color: #0056b3;
        }

        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .delete{
            background-color:red;
        }
    </style>
</head>

<body>
    <?php include 'adminsidebar.php' ?>
    <div style="height:100px;"></div>
    <div class="container">
       

        <button onclick="redirect('adduser.php')">Add User</button>
        <button onclick="redirect('/hms/deleteuser.php')" class="delete">Delete User</button>
        <button onclick="redirect('allusers.php')">All Users</button>
    </div>
    <div style="height:100px;"></div>

    <script>
        function redirect(page) {
            window.location.href = page;
        }
    </script>
</body>

</html>
