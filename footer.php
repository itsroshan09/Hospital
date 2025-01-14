<!-- HTML structure -->

<style>
    /* CSS styles */
footer {
    background:url('images/back.jpeg');
    background-size:cover;
    background-repeat:no-repeat;
    color: #fff;
  
    text-align: center; /* Center align the content */
}

.footer-top {
    display: flex;
    margin-left:100px; 
    align-items: center;
}

.footer-logo a {
    text-decoration: none;
    color: #fff;
    font-size: 24px;
    font-weight: bold;
    margin-left:100px; 
}

.quick-links {
    text-align: center;
    margin-left:350px; 
}

.quick-links h4 {
    font-size: 18px;
    margin-bottom: 10px;
}

.quick-links ul {
    list-style-type: none;
    
    
}

.quick-links li {
    margin-bottom: 5px;
}

.quick-links a {
    text-decoration: none;
    color: #ccc;
    font-size: 14px;
}

.quick-links a:hover {
    color: #fff;
}

.footer-bottom {
  
    padding-top: 10px;
    border-top: 1px solid #555;
    font-size: 14px;
}

</style><footer>
    <div class="footer-top">
        <div class="footer-logo">
            <a href="#"><span>HealthSync</span></a><br><br>
        </div>
        <div class="quick-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="/hms/index.php">Home</a></li>
                <li><a href="doctors.php">Doctors</a></li>
                <li><a href="appointment.php">Appointment</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="copyright">
            &copy; 2024 HealthSync. All rights reserved.
        </div>
    </div>
</footer>
