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

        .doctors-section {
            background-color: #fff;
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #007BFF;
        }

        .doctor-card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .doctor-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 10px;
            width: 300px;
            transition: transform 0.3s ease;
        }

        .doctor-card:hover {
            transform: scale(1.05);
        }

        .doctor-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }

        .doctor-card h3 {
            color: #007BFF;
            margin: 10px 0;
        }

        .doctor-card p {
            color: #555;
            margin: 10px 0;
        }

      
</style>
<section class="doctors-section">
    <h2>Our Doctors</h2>

    <div class="doctor-card-container">
        <!-- Doctor Cards go here -->
        <?php
      $doctors = array(
        array('Dr. Arjun Sharma', 'Cardiologist', 'With extensive experience in treating cardiovascular conditions, Dr. Arjun Sharma is dedicated to ensuring the heart health of his patients.', 'doctor1.jpg'),
        array('Dr. Nandini Patel', 'Pediatrician', 'Dr. Nandini Patel specializes in pediatric care, providing compassionate and comprehensive healthcare services for children of all ages.', 'doctor2.jpg'),
        array('Dr. Vikram Singh', 'Orthopedic Surgeon', 'As a skilled orthopedic surgeon, Dr. Vikram Singh focuses on diagnosing and treating musculoskeletal issues, helping patients regain mobility and strength.', 'doctor3.jpg'),
        array('Dr. Ananya Kapoor', 'Dermatologist', 'Dr. Ananya Kapoor is a leading dermatologist, offering expert solutions for skin health and beauty, ensuring her patients achieve radiant and healthy skin.', 'doctor4.jpg'),
        array('Dr. Rahul Verma', 'Neurologist', 'With a specialization in neurology, Dr. Rahul Verma is dedicated to diagnosing and treating neurological disorders, providing personalized care for optimal patient outcomes.', 'doctor5.jpg'),
        array('Dr. Priya Sharma', 'Ophthalmologist', 'Dr. Priya Sharma, an esteemed ophthalmologist, focuses on preserving and improving vision, delivering top-notch eye care services for her patients.', 'doctor6.jpg'),
        array('Dr. Aryan Khanna', 'Gynecologist', 'As a compassionate gynecologist, Dr. Aryan Khanna prioritizes women’s health, offering a range of services to ensure the well-being of his patients.', 'doctor7.jpg'),
        array('Dr. Aisha Khan', 'Psychiatrist', 'Specializing in psychiatry, Dr. Aisha Khan is committed to mental health and well-being, providing empathetic care and effective treatment for her patients.', 'doctor8.jpg')
    );


        foreach ($doctors as $doctor) {
            echo '<div class="doctor-card">
                    <img src="images/' . $doctor[3] . '" alt="' . $doctor[0] . '" class="doctor-image">
                    <h3>' . $doctor[0] . '</h3>
                    <p>' . $doctor[1] . '</p>
                    <p>' . $doctor[2] . '</p>
                </div>';
        }
        ?>
    </div>
</section>
<div>
<?php include('footer.php'); ?>
    </div>