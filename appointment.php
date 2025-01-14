<?php include('header.php'); ?>
<style>
     body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        header {
            background-color: #007BFF;
            color: #fff;
            text-align: center;
            padding: 10px;
        }

        .appointment-section {
           
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h2 {
            color:blue;
        }
        .appointment-form {
    max-width: 700px;
    margin: 0 auto;
    background:url('images/form.jpg');
    background-size:cover;
    background-repeat:no-repeat;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    color: black;
    border: 12px solid lightblue;
}



        label {
            display: block;
            margin-top: 10px;
            color: black;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
            background-color:#E5E3D7; /* Light gray background color */
        }

        button {
            background-color: #007BFF;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }
</style>
<section class="appointment-section">
    <center>
        <br><br>
    <h2>Book an Appointment</h2>
    <br>
    <br>
    <script>
    function validateForm() {
        var nameRegex = /^[a-zA-Z\s]*$/; // Regular expression to match only letters and spaces
        var age = document.getElementById("age").value;
        var mobileNumber = document.getElementById("mobile_number").value;

        // Validation for name field
        var name = document.getElementById("patient_name").value;
        if (!name.match(nameRegex)) {
            alert("Name must contain only letters and spaces.");
            return false;
        }

        // Validation for age
        if (isNaN(age) || age <= 0 || age >= 80) {
            alert("Age must be a number greater than 0 and less than 80.");
            return false;
        }

        // Validation for mobile number
        if (isNaN(mobileNumber) || mobileNumber.length !== 10) {
            alert("Mobile number must be a 10-digit number.");
            return false;
        }

        return true; // Form is valid
    }
</script>

<form action="process_appointment.php" method="post" class="appointment-form" onsubmit="return validateForm()">

    <form action="process_appointment.php" method="post" class="appointment-form">
    
        <label for="patient_name">Name of Patient:</label>
        <input type="text" id="patient_name" name="patient_name" placeholder="patient name" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" placeholder="age   " required>

        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>

        <label for="address">Address:</label>
        <textarea id="address" name="address" rows="4" placeholder="address" required></textarea>

        <label for="mobile_number">Mobile Number:</label>
        <input type="tel" id="mobile_number" name="mobile_number" placeholder="mobile number" required>

        <label for="branch">Branch:</label>
        <select id="branch" name="branch" onchange="populateDoctors()" required>
    <option value="" selected disabled>Select Branch</option>
    <option value="cardiology">Cardiology</option>
    <option value="pediatrics">Pediatrics</option>
    <option value="orthopedics">Orthopedics</option>
    <option value="dermatology">Dermatology</option>
    <option value="neurology">Neurology</option>
    <!-- Add more branches as needed -->
</select>

<label for="doctor">Doctor:</label>
<select id="doctor" name="doctor" required>
    <option value="" selected disabled>Select Doctor</option>
    <!-- Doctors will be dynamically populated based on the selected branch -->
</select>


        <button type="submit">Submit</button>
        
    </form>
</center>
</section>

<script>
    function populateDoctors() {
        var branch = document.getElementById("branch").value;
        var doctorDropdown = document.getElementById("doctor");

        // Clear previous options
        doctorDropdown.innerHTML = '<option value="" selected disabled>Select Doctor</option>';

        // Add doctors based on the selected branch
        switch (branch) {
    case "cardiology":
        addDoctorOption("Dr. Arjun Sharma");
        addDoctorOption("Dr. Priya Mehta");
        break;

    case "pediatrics":
        addDoctorOption("Dr. Nandini Patel");
        addDoctorOption("Dr. Raj Kapoor");
        break;

    case "orthopedics":
        addDoctorOption("Dr. Vikram Singh");
        addDoctorOption("Dr. Deepika Joshi");
        break;

    case "dermatology":
        addDoctorOption("Dr. Ananya Kapoor");
        addDoctorOption("Dr. Karan Malhotra");
        break;

    case "neurology":
        addDoctorOption("Dr. Rahul Verma");
        addDoctorOption("Dr. Aisha Khan");
        break;

    // Add more cases for other branches

    default:
        break;
}

    }

    function addDoctorOption(doctorName) {
        var doctorDropdown = document.getElementById("doctor");
        var option = document.createElement("option");
        option.text = doctorName;
        doctorDropdown.add(option);
    }
</script>
<div><?php include('footer.php'); ?></div>

