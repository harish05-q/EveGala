
<style>
    /* Footer */
.site-footer {
  background: #111;
  color: #ccc;
  padding: 50px 20px 20px;
  margin-top: 50px;
}

.footer-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: auto;
}

.footer-section h2.footer-logo {
  font-size: 28px;
  font-weight: bold;
  color: #FFD700; /* Gold */
  margin-bottom: 15px;
}

.footer-section h3 {
  font-size: 18px;
  margin-bottom: 15px;
  color: #fff;
}

.footer-section p,
.footer-section a {
  font-size: 14px;
  color: #ccc;
  text-decoration: none;
  line-height: 1.6;
}

.footer-section a:hover {
  color: #FFD700;
}

/* Quick Links */
.footer-section ul {
  list-style: none;
  padding: 0;
}

.footer-section ul li {
  margin-bottom: 10px;
}

/* Social Media */
.social-links a {
  display: inline-block;
  margin-right: 10px;
  color: #ccc;
  font-size: 18px;
  transition: color 0.3s;
}

.social-links a:hover {
  color: #FFD700;
}

/* Bottom Bar */
.footer-bottom {
  text-align: center;
  margin-top: 30px;
  padding-top: 20px;
  border-top: 1px solid #333;
  font-size: 13px;
  color: #777;
}

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<footer class="site-footer">
  <div class="footer-container">
    
    <!-- Logo & About -->
    <div class="footer-section">
      <h2 class="footer-logo">EveGala</h2>
      <p>Your trusted platform to explore and discover events that inspire, entertain, and connect people.</p>
    </div>

    <!-- Quick Links -->
    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="#">Events</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div class="footer-section">
      <h3>Contact</h3>
      <p>Email: <a href="mailto:support@evegala.com">support@evegala.com</a></p>
      <p>Phone: +1 (234) 567-890</p>
      <p>Address: 123 Event Street, Celebration City</p>
    </div>

    <!-- Social Media -->
    <div class="footer-section">
      <h3>Follow Us</h3>
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date("Y"); ?> EveGala. All rights reserved.</p>
  </div>
</footer>
