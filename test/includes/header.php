<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>About – House of Om</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


</head>

<body>
  <div id="scrollProgressContainer">
    <div id="scrollProgressBar"></div>
  </div>


  <!-- Navbar -->
  <!-- Navbar -->
  <!-- Navbar -->
  <nav id="navbar" class="navbar navbar-expand-lg py-3 navbar-scroll shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
      <button class="navbar-toggler d-block" type="button" data-bs-toggle="offcanvas" data-bs-target="#sideNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <ul class="navbar-nav flex-row">
        <li class="nav-item me-3">
          <a class="nav-link text-black fw-semibold" href="programme.php">PROGRAMS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-black fw-semibold" href="about.php">ABOUT</a>
        </li>
      </ul>

      <img src="logo.png" alt="Logo" class="mx-3" style="height: 40px;" />

      <div class="d-flex align-items-center">
        <div class="d-none d-lg-block text-end text-uppercase small text-black fw-semibold me-3">
          Yoga school in Bali, India<br />
          Accredited by Yoga Alliance
        </div>
      </div>
    </div>
  </nav>

  <!-- Side Navigation (Right-side) -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sideNav">
    <div class="offcanvas-header">
      <img src="logo.png" alt="Logo" height="30">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <a href="/test/index.php">HOME</a>
      <a href="/test/pages/programme.php">PROGRAMS</a>
      <a href="/test/pages/teachers.php">TEACHERS</a>
      <a href="/test/pages/about.php">ABOUT US</a>
      <a href="/test/pages/testimonials.php">TESTIMONIALS</a>
      <a href="/test/pages/scholarship.php">SCHOLARSHIP</a>
      <a href="/test/pages/blog.php">BLOG</a>
      <a href="/test/pages/contact.php">CONTACTS</a>
      <div class="mt-4 small text-muted">
        YOGA SCHOOL IN BALI, INDIA <br>
        ACCREDITED BY YOGA ALLIANCE
      </div>
    </div>
  </div>



  <div class="collapse" id="hamburgerMenu"></div>
  </nav>