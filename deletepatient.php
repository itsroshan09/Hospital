<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Patient</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: url('images/deletepatients.jpg');
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            min-height: 100vh;
        }

        .delete {
            background-color: red;
        }

        .container {
            background: transparent;
            backdrop-filter: blur(8px);
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 500px;
            border: #a2ddb6 2px solid;
            margin-top: -150px;
        }

        h1 {
            text-align: center;
            color: #333;
            padding: 20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 20px;
        }

        label {
            flex: 0 0 48%;
            margin-bottom: 8px;
            color: #555;
        }

        input {
            flex: 0 0 48%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            flex: 1 0 100%;
            background-color: #ff5757;
            /* Red color for delete */
            color: #fff;
            padding: 12px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            margin-top: 16px;
        }

        button:hover {
            background-color: #e14b4b;
        }

        footer {
            margin-top: 20px;
            text-align: center;
            background-color: #a2ddb6;
            padding: 0px;
            border-radius: 0 0 8px 8px;
            height: 200px;
        }
    </style>
</head>

<body>
    <?php include 'adminsidebar.php' ?>
    <div style="height:100px;"></div>
    <div class="container">
        <h1>Delete Patient</h1>

        <form action="process_delete_patient.php" method="post">
            <label for="patient_id">Patient Name:</label>
            <select id="patient_id" name="patient_id" onchange="displayPatientName()" required>
                <option value="">Select Patient</option>
                <?php
                include 'db.php';
                $sql = "SELECT patient_id, name FROM patients";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='" . $row['patient_id'] . "'>" . $row['name'] . "</option>";
                    }
                }
                $conn->close();
                ?>
            </select>

            <label for="patient_name">Selected Patient:</label>
            <input type="text" id="patient_name_display" name="patient_name_display" readonly>

            <button type="submit">Delete</button>
        </form>
    </div>
    <div style="height:100px;"></div>

    <script>
        function displayPatientName() {
            var select = document.getElementById("patient_id");
            var selectedOption = select.options[select.selectedIndex];
            var patientId = selectedOption.value;
            var patientName = selectedOption.text;

            document.getElementById("patient_name_display").value = "Selected Patient: " + patientName;
        }
    </script>
</body>
</html>