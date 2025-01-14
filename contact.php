<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #007BFF;
            color: #fff;
            text-align: center;
            padding: 10px;
        }

        h2 {
            color: #007BFF;
        }

        .contact-section {
            padding: 20px;
        }

        .map-container {
            margin-bottom: 20px;
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .message-form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width:40%;
        }

        label {
            display: block;
            margin-top: 10px;
            color: #555;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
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

        footer {
            background-color: #007BFF;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: sticky;
            width: 100%;
            bottom: 0;
        }
        .mapbox{
            border:#87a6e9 solid 2px;
            padding:5px;
            border-radius:10px;
            box-shadow: 0 8px 12px #87a6e9;

        }
    </style>
</head>
<body>

    <?php include('header.php'); ?>

    <div class="container contact-section">
        <div class="row">
            <div class="col-lg-5 map-container">
                <h2><b>Address Information</b> </h2>
                <h4>34, Ring Rd, Pratap Nagar, Jalgaon, Maharashtra 425001</h4>
               <div class="mapbox"> <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14898.70119029166!2d75.5393150442901!3d21.005649080404805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd90f7bbc85034f%3A0xb146150413bbeea3!2sVanita%20Multispeciality%20Hospital!5e0!3m2!1sen!2sin!4v1704309601382!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               </div>
            </div>

            <div class="col-lg-6 message-form">
                <h2 style="color:white;" >Contact Us</h2>
                <form action="process_message.php" method="post">
                    <label for="name">Your Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="message">Your Message:</label>
                    <textarea id="message" name="message" rows="4" required></textarea>

                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </div>
<div> <?php include('footer.php'); ?></div>
   

</body>
</html>
