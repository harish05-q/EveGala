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
  transition: background 0.3s;
}

.contact-form button:hover {
  background: #e6c200;
}

    </style>
</head>
<body>
    <div class="page-container">
    <h1>About Us</h1>
    <p>
        Welcome to <strong>EveGala</strong> – your trusted platform for discovering and exploring exciting events.  
        Our mission is to connect people with experiences that inspire, entertain, and create lasting memories.  
    </p>

    <h2>Our Vision</h2>
    <p>
        To become the leading destination for event discovery and management by bringing people closer 
        to concerts, festivals, conferences, and social gatherings across the globe.
    </p>

    <h2>Our Team</h2>
    <p>
        We are a passionate team dedicated to making event planning and participation seamless for both organizers 
        and attendees. With EveGala, you’ll never miss out on what’s happening next.
    </p>
</div>
</body>
</html>


<?php include 'footer.php'; ?>
