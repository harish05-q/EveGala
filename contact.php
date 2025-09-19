<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* General Container Styling */
.page-container {
  max-width: 1000px;
  margin: 100px auto 50px auto; /* centers content, adds space below navbar */
  padding: 40px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  color: #333;
}

/* Headings */
.page-container h1 {
  font-size: 36px;
  margin-bottom: 20px;
  color: #222;
  text-align: center;
}

.page-container h2 {
  font-size: 24px;
  margin: 25px 0 10px;
  color: #444;
}

/* Paragraphs */
.page-container p {
  font-size: 16px;
  line-height: 1.6;
  margin-bottom: 15px;
}

/* Contact Form */
.contact-form {
  display: flex;
  flex-direction: column;
  gap: 15px;
  margin-top: 20px;
}

.contact-form input,
.contact-form textarea {
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 15px;
  width: 100%;
  transition: border-color 0.3s;
}

.contact-form input:focus,
.contact-form textarea:focus {
  border-color: #FFD700;
  outline: none;
}

/* Button */
.contact-form button {
  background: #FFD700;
  color: #000;
  padding: 12px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.5s;
}

.contact-form button:hover {
  background: #e6c200;
}

    </style>
</head>
<body>
    <div class="page-container">
    <h1>Contact Us</h1>
    <p>
        Have questions, feedback, or need assistance? We’d love to hear from you.  
        Reach out using the form below or via our contact details.
    </p>

    <h2>Get in Touch</h2>
    <form action="send_message.php" method="POST" style="display:flex; flex-direction:column; gap:15px;" minlength="3">
        <input type="text" name="name" placeholder="Your Name" required style="padding:10px; border:1px solid #ccc; border-radius:5px;" minlength="3">
        <input type="email" name="email" placeholder="Your Email" required style="padding:10px; border:1px solid #ccc; border-radius:5px;" >
        <textarea name="message" placeholder="Your Message" rows="5" required style="padding:10px; border:1px solid #ccc; border-radius:5px;" minlength="5"></textarea>
        <button type="submit" style="background:#FFD700; border:none; padding:12px; border-radius:5px; font-weight:bold; cursor:pointer;">
            Send Message
        </button>
    </form>

    <h2>Our Contact Details</h2>
    <p>Email: support@evegala.com</p>
    <p>Phone: +91 XXXXX</p>
    <p>Address: 123 City Center Noida</p>
</div>
</body>
</html>



<?php include 'footer.php'; ?>
