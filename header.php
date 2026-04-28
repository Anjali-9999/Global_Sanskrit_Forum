<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Global Sanskrit Forum</title>
 <!-- Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-L6TGMHBPDV"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-L6TGMHBPDV');
  </script>

  <!-- Favicons -->
  <link href="assets/img/gsf-logo.jpeg" rel="icon" />
  <link href="assets/img/gsf-logo.jpeg" rel="apple-touch-icon" />

  <!-- Bootstrap -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />

  <style>

    /* ===== Gradient Navbar ===== */
    #header {
      background: linear-gradient(90deg, #8b0000, #ff9933, #8b0000) !important;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* ===== Center main menu ===== */
    #navbar {
      display: flex;
      justify-content: center;
      width: 100%;
    }

    .navbar > ul {
      display: flex;
      justify-content: center;
      margin: 0;
      padding: 0;
    }

    .navbar > ul > li {
      margin-right: 20px;
    }

    /* ===== Navbar links ===== */
    .navbar ul li a {
      color: #000 !important;
      font-weight: 600;
      transition: 0.3s;
      padding: 10px 15px;
      display: block;
    }

    .navbar ul li a:hover,
    .navbar ul li .active {
      background: #8b0000;
      color: #fff !important;
      border-radius: 6px;
    }

    /* ===== Dropdown ===== */
    .dropdown-menu {
      background: linear-gradient(180deg, #fff3cd, #ffd27f);
      border: none;
      display: none;
      position: absolute;
    }

    .nav-item.dropdown:hover .dropdown-menu {
      display: block;
    }

    .dropdown-menu .dropdown-item:hover {
      background: #ff9933;
      color: #fff;
    }

    /* ===================================================== */
    /* 🔥 TOP SOCIAL ICONS BIG + ANIMATED */
    /* ===================================================== */

    .top-social a {
      color: white;
      font-size: 22px;          /* icon size bada */
      margin-left: 18px;
      transition: all 0.3s ease;
      display: inline-block;
    }

    /* Hover animation */
    .top-social a:hover {
      transform: scale(1.3) rotate(5deg);
      color: #ffd27f;
      text-shadow: 0 0 8px rgba(255,255,255,0.8);
    }

  </style>
</head>

<body>

<!-- ===== TOP BAR ===== -->
<div style="background:#8b0000;color:white;padding:6px 15px;">
  <div class="container d-flex justify-content-between align-items-center">

    <a href="tel:+918789507760" style="color:white;">
      <i class="bi bi-telephone"></i> 918789507760
    </a>

    <a href="mailto:globalsanskritforum@gmail.com" style="color:white;">
      <i class="bi bi-envelope-fill"></i> globalsanskritforum@gmail.com
    </a>

    <!-- 🔥 Animated Social Icons -->
    <div class="top-social">
      <a href="https://wa.me/918789507760"><i class="bi bi-whatsapp"></i></a>
      <a href="https://x.com/globalsanskrit">X</a>
      <a href="https://www.instagram.com/globalsanskritforum/"><i class="bi bi-instagram"></i></a>
      <a href="https://www.facebook.com/groups/3127494780684993/"><i class="bi bi-facebook"></i></a>
      <a href="https://youtube.com/@globalsanskritforumbharat"><i class="bi bi-youtube"></i></a>
    </div>

  </div>
</div>

<!-- ===== LOGO HEADER ===== -->
<section style="background:white;padding:15px 0;">
  <div class="container d-flex align-items-center justify-content-center">

    <a href="index.php">
      <img src="assets/img/gsf-logo.jpeg" alt="Logo" style="height:130px;margin-right:25px;" />
    </a>

    <div style="text-align:center;">
      <h1 style="font-family:'Times New Roman';font-weight:700;">Global Sanskrit Forum</h1>
      <div style="font-weight:600;">Dedicated to the Research, Revival, and Global Dissemination of Sanskrit Knowledge Systems</div>
      <div style="font-weight:600;">Biscomaun Bhawan, Gandhi Maidan, Patna, Bihar – 800001</div>
    </div>

  </div>
</section>

<!-- ===== NAVBAR ===== -->
<header id="header" class="d-flex align-items-center">
  <div class="container">
    <nav id="navbar" class="navbar">
      <ul class="list-unstyled mb-0">

        <li><a class="active" href="index.php">Home</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">About</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="history.php">History</a></li>
            <li><a class="dropdown-item" href="aims_objective.php">Aims and Objective</a></li>
            <li><a class="dropdown-item" href="Organizational_Structure.php">Organizational Structure</a></li>
         
          </ul>
        </li>

       <!--- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Members</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="duplife_lifetime.php">Life Time Members</a></li>
            <li><a class="dropdown-item" href="duplife_general.php">General Members</a></li>
          <!-- States Office Members Dropdown with Scroll -->
<!-- <li class="dropdown">
  <a href="#"><span>States Office Members</span> <i class="bi bi-chevron-right"></i></a>
  <ul style="max-height: 300px; overflow-y: auto;">
    <li><a href="andhra-pradesh.php">Andhra Pradesh</a></li>
    <li><a href="arunachal-pradesh.php">Arunachal Pradesh</a></li>
    <li><a href="assam.php">Assam</a></li>
    <li><a href="bihar.php">Bihar</a></li>
    <li><a href="chhattisgarh.php">Chhattisgarh</a></li>
    <li><a href="goa.php">Goa</a></li>
    <li><a href="gujarat.php">Gujarat</a></li>
    <li><a href="haryana.php">Haryana</a></li>
    <li><a href="himachal-pradesh.php">Himachal Pradesh</a></li>
    <li><a href="jharkhand.php">Jharkhand</a></li>
    <li><a href="karnataka.php">Karnataka</a></li>
    <li><a href="kerala.php">Kerala</a></li>
    <li><a href="madhya-pradesh.php">Madhya Pradesh</a></li>
    <li><a href="maharashtra.php">Maharashtra</a></li>
    <li><a href="manipur.php">Manipur</a></li>
    <li><a href="meghalaya.php">Meghalaya</a></li>
    <li><a href="mizoram.php">Mizoram</a></li>
    <li><a href="nagaland.php">Nagaland</a></li>
    <li><a href="odisha.php">Odisha</a></li>
    <li><a href="punjab.php">Punjab</a></li>
    <li><a href="rajasthan.php">Rajasthan</a></li>
    <li><a href="sikkim.php">Sikkim</a></li>
    <li><a href="tamil-nadu.php">Tamil Nadu</a></li>
    <li><a href="telangana.php">Telangana</a></li>
    <li><a href="tripura.php">Tripura</a></li>
    <li><a href="uttar-pradesh.php">Uttar Pradesh</a></li>
    <li><a href="uttarakhand.php">Uttarakhand</a></li>
    <li><a href="west-bengal.php">West Bengal</a></li>
  </ul>
</li>

    <!-- Union Territories Members Dropdown -->
    <!-- <li class="dropdown">
      <a href="#"><span>Union Territories Members</span> <i class="bi bi-chevron-right"></i></a>
      <ul style="max-height: 300px; overflow-y: auto;">
        <li><a href="andaman-nicobar.php">Andaman and Nicobar Islands</a></li>
        <li><a href="chandigarh.php">Chandigarh</a></li>
        <li><a href="dadra-nagar-haveli-daman-diu.php">Dadra and Nagar Haveli and Daman and Diu</a></li>
        <li><a href="delhi.php">Delhi</a></li>
        <li><a href="jammu-kashmir.php">Jammu and Kashmir</a></li>
        <li><a href="lakshadweep.php">Lakshadweep</a></li>
        <li><a href="ladakh.php">Ladakh</a></li>
        <li><a href="puducherry.php">Puducherry</a></li>
      </ul>
    </li>

  </ul>
</li> -->


        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Seminar & Webinar</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="seminar_national.php">National Seminar</a></li>
            <li><a class="dropdown-item" href="seminar_international.php">International Seminar</a></li>
            <li><a class="dropdown-item" href="past_seminars.php">Past Seminars</a></li>
            <li><a class="dropdown-item" href="upcoming_seminar.php">Upcoming Seminar</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Publications</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="books.php">Books</a></li>
            <li><a class="dropdown-item" href="research_journal.php">Research Journal</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Press Media</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="news_media.php">News</a></li>
            <li><a class="dropdown-item" href="gallery_photos.php">Photo Gallery</a></li>
            <li><a class="dropdown-item" href="gallery_videos.php">Video Gallery</a></li>
            <li><a class="dropdown-item" href="social_media.php">Social Media</a></li>
            
          </ul>
        </li>

        <li><a href="contact.php">Contact</a></li>
        <li class="nav-item ms-lg-3"><a class="btn btn-outline-light btn-sm" href="scholar_login.php">Scholar Login</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-saffron btn-sm" href="register.php">Join as Scholar</a></li>
        
      </ul>
    </nav>
  </div>
</header>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>