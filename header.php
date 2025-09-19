<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPlace - Discover Events</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <style>
        /* Navbar */
.nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 50px;
  
  background: rgba(0, 0, 0, 0.8);
}

/* Logo */
.logo a {
  font-size: 26px;
  font-weight: bold;
  color: #FFD700; /* Gold */
  text-decoration: none;
  letter-spacing: 2px;
}

/* Nav Links */
.nav-links {
  display: flex;
  margin: 20px 10px 15px 5px;
  gap: 20px;
  list-style: none;
}

.nav-links a {
  text-decoration: none;
  color: #fff;
  font-size: 16px;
  padding: 8px 16px;
  margin: 20px 10px 15px 5px;
  border-radius: 20px;
  transition: all 0.3s;
}

.nav-links a:hover,
.nav-links a.nav-btn:hover {
  background: #FFD700;
  color: #000;
}

/* Sign In Button */
.signin-btn {
  background: #FFD700;
  color: #000;
  padding: 8px 18px;
  border-radius: 25px;
  font-weight: bold;
  text-decoration: none;
  transition: background 0.3s;
}

.signin-btn:hover {
  background: #e6c200;
}

         
    </style>
</head>

<header>
  <div class="container">

    <nav class="nav">
      <div class="logo"><a href="index.php">EveGala</a></div>
      <ul class="nav-links">
        <li><a href="index.php" class="nav-btn">Home</a></li>
        <li><a href="about.php" class="nav-btn">About</a></li>
        <li><a href="contact.php" class="nav-btn">Contact Us</a></li>
      </ul>

      <?php if (isset($_SESSION['utilisateur_name'])) { ?>
        <div class="profile-dropdown">
          <button id="profileButton" class="profile-btn">
            <img src="img/profile.jpg" alt="Profile" class="profile-img">
            <span class="client-name"><?= htmlspecialchars($_SESSION['utilisateur_name']) ?></span>
            <i class="fas fa-chevron-down"></i>
          </button>
          <div id="dropdownMenu" class="dropdown-menu">
            <a href="profile.php">Profile</a>
            <a href="logout.php">Log Out</a>
          </div>
        </div>
      <?php } else { ?>
        <a href="login.php" class="signin-btn">Sign In</a>
      <?php } ?>
    </nav>

  </div>
</header>
