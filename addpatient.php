<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: url('images/addpatients.jpg');
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            /* Add a semicolon to properly close the style */
        }

        .container {
            background: transparent;
            backdrop-filter: blur(8px);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 500px;
            margin: 40px;
            border: #a2ddb6 2px solid;
        }

        h1 {
            text-align: center;
            color: #333;
            padding: -20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
            margin-top: -20px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 20px;
        }

        label {
            flex: 0 0 48%;
            /* Adjust the width of labels */
            margin-bottom: 8px;
            color: #555;
        }

        input,
        select {
            flex: 0 0 48%;
            /* Adjust the width of input/select fields */
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="%23333" width="16" height="16"><path d="M8.354 10.854a.5.5 0 0 1-.708 0L1.354 4.146a.5.5 0 0 1 .708-.708L8 9.293l6.938-6.94a.5.5 0 0 1 .707.707l-7 7z"/></svg>');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px 12px;
            padding-right: 30px;
        }

        button {
            flex: 1 0 100%;
            /* Make the button span full width */
            background-color: #007bff;
            color: #fff;
            padding: 12px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            margin-top: 16px;
            /* Add space between the last input and the button */
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>

    <?php include 'adminsidebar.php'; ?>

    <div class="container">
        <br>
        <br>
        <h1>Add Patient</h1>

        <form action="process_add_patient.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" required>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>

            <label for="mobile_number">Mobile Number:</label>
            <input type="tel" id="mobile_number" name="mobile_number" required>

            <label for="admit_date">Admit Date:</label>
            <input type="date" id="admit_date" name="admit_date" required>

            <label for="discharge_date">Discharge Date:</label>
            <input type="date" id="discharge_date" name="discharge_date" required>

            <button type="submit">Submit</button>
        </form>
    </div>

</body>

</html>