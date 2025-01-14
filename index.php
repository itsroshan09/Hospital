
<body>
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

        .slideshow-container {
            max-width: 1000px;
            margin: auto;
            position: relative;
        }

        .mySlides {
            display: none;
        }

        img {
            width: 100%;
            height: auto;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 10px;
            width: 300px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }

        .card-content {
            padding: 20px;
            text-align: center;
        }

        h1, h2, h3 {
            color: #007BFF;
        }

        p {
            color: #555;
        }

        button {
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        #about, #appointment {
            background-color: #fff;
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .learn-more-button, .make-appointment-button {
            text-decoration: none;
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .learn-more-button:hover, .make-appointment-button:hover {
            background-color: #0056b3;
        }

        footer {
            background-color: #007BFF;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: sticky;
            bottom: 0;
            width: 100%;
        }
        
      
    </style>
<?php include('header.php'); ?>

    <div class="slideshow-container">
    
        <div class="mySlides" >
            <img src="images/slide1.jpg" alt="Slide 1" width="400px" height="300px">
        </div>

        <div class="mySlides">
            <img src="images/slide2.jpg " alt="Slide 2">
        </div>

        <div class="mySlides">
            <img src="images/slide3.webp" alt="Slide 3">
        </div>

        
    </div>
<br><br><Br>
<center>
<h1 style="color:black;">Services</h1>
    <div class="card-container">
        <div class="card">
           
            <img src="images/dental.jpg" alt="Card 1">
           <center><br>
            <h2>Expert Dental Care</h2><br>
    <p>Providing professional dental services with a focus on preventive care, our experienced dentist ensures optimal oral health. From routine check-ups to specialized treatments, we prioritize your comfort and well-being. Trust us for comprehensive and personalized dental care that brings out your best smile.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br>
    </center>
        </div>

        <div class="card">
            <img src="images/cardio.jpg" alt="Card 2">
            <center><br>
            <h2>Cardiovascular Specialist</h2><br>
    <p>Dedicated to heart health, our cardiologist offers expert care in preventing and managing cardiovascular conditions. With a focus on personalized treatment plans, we prioritize your heart's well-being. Trust our experienced team for comprehensive cardiac evaluations and a commitment to your overall cardiovascular health.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br>
</center>
        </div>

        <div class="card">
    <img src="images/neuro.jpg" alt="Neurologist Image">
    <center><br>
    <h2>Neurology Specialist</h2><br>
    <p>Specializing in neurological care, our neurologist provides expertise in diagnosing and treating disorders of the nervous system. From headaches to neurological conditions, trust our dedicated team for comprehensive evaluation and personalized treatment plans.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br>
</center>
</div>

<div class="card">
    <img src="images/derma.jpg" alt="Dermatologist Image">
    <center><br>
    <h2>Dermatology Expert</h2><br>
    <p>Experience personalized skincare with our dermatologist. Offering solutions for skin conditions and aesthetic treatments, our team prioritizes your skin health. Book a consultation for expert advice and tailored skincare plans.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br>
</center>
</div>

<div class="card">
    <img src="images/pysch.jpg" alt="Psychiatrist Image">
    <center><br>
    <h2>Psychiatry Specialist</h2><br>
    <p>Our psychiatrist is dedicated to mental health and well-being. Offering compassionate care for a range of mental health conditions, we provide personalized treatment plans. Schedule a consultation for support and expert guidance.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br></center>
    
</div>

<div class="card">

    <img src="images/radio.jpg" alt="Radiologist Image">
    <center>
    <br>
    <h2>Radiology Expert</h2><br>
    <p>Trust our radiologist for accurate diagnostic imaging services. With expertise in medical imaging, we provide comprehensive evaluations for better healthcare outcomes. Schedule an appointment for precise and reliable diagnostic services.</p>
    <br><a href="appointment.php"><button class="button">Book Appointment</button></a><br><br>
</center>
</div>

    </div>

    <section id="about">
        <br>
    <h2>About Us</h2><br>
    <p>Welcome to <b>HealthSync</b>, where we are dedicated to providing exceptional healthcare services with a focus on patient well-being and satisfaction. Our team of experienced and compassionate medical professionals is committed to delivering high-quality care in a comfortable and welcoming environment.</p>
    <br>
    <p>At<b>HealthSync</b>, we strive to stay at the forefront of medical advancements, offering a wide range of services to meet the diverse needs of our community. Our mission is to promote health and wellness through personalized and comprehensive care.</p><br>

    <a href="about.php" class="learn-more-button">Learn More</a><br>
</section><br><Br><Br>
<section id="appointment">
    <h2>Book an Appointment</h2>
    <p>At <b>HealthSync</b>, we prioritize your health and well-being. Schedule an appointment with our dedicated medical team for personalized and comprehensive care. We look forward to meeting your healthcare needs.</p>

    <div class="appointment-info">
        <p>To book an appointment, simply click the "Make an Appointment" button below. If you have any questions or need assistance, feel free to contact our friendly staff.</p>
        <p>For urgent matters or emergencies, please call our emergency hotline immediately for prompt assistance.</p>
    </div>

    <a href="appointment.php" class="make-appointment-button">Make an Appointment</a>
</section>

<div style="height:150px;"> </div>
<div>
    <?php include('footer.php'); ?>
<div>
    <script>
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let slides = document.getElementsByClassName("mySlides");

            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }

            slideIndex++;

            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].style.display = "block";
            setTimeout(showSlides, 2000); // Change slide every 2 seconds
        }
    </script>
</body>
</html>
