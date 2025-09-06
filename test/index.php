<!--header-->
<?php 
  $basePath = './'; // in index.php
  include 'includes/header.php'; 
?>

<!-- Hero Section with Video Background -->
<section class="hero-section position-relative text-white text-center">
  <!-- Background Video -->
  <video autoplay muted loop playsinline class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-0">
    <source src="/test/assets/videos/yoga.mp4" type="video/mp4" />
    Your browser does not support the video tag.
  </video>

  <!-- Optional Overlay for darkening -->
  <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50 z-1"></div>

  <!-- Foreground Content -->
  <div class="container position-relative d-flex flex-column justify-content-center align-items-center h-100 z-2">
    <small class="text-uppercase">House of Om</small>
    <h1 class="display-4 fw-bold">Life-Changing Community<br>&amp; Holistic School</h1>
    <p class="fs-5 mt-3">Yoga Alliance Accredited School In Bali</p>
  </div>
</section>


<!-- Welcome Section -->
<section class="py-5">
  <div class="container">
    <div class="row text-center text-md-start">
      <div class="col-md-6 mb-4 mb-md-0">
        <p class="text-primary fw-medium welcome-text">
          Welcome to a life-changing community of over<br>
          34,000 students. Become part of our family at one of<br>
          the leading accredited schools in Bali and India!
        </p>
      </div>
      <div class="col-md-6">
        <p class="text-dark fw-medium welcome-text">
          Since 2016, people from around the world have been participating<br>
          in our programs and receiving the Yoga Alliance accredited certificate.
        </p>
        <div class="mt-3 d-flex justify-content-center justify-content-md-start gap-3">
          <img src="rys200.png" alt="RYS 200" height="50">
          <img src="rys300.png" alt="RYS 300" height="50">
          <img src="rys500.png" alt="RYS 500" height="50">
        </div>
      </div>
    </div>
  </div>
</section>




<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="card border-0">
        <img src="https://images.pexels.com/photos/5890294/pexels-photo-5890294.jpeg?auto=compress&cs=tinysrgb&w=600
" class="img-fluid rounded" alt="Yoga students">
      </div>
    </div>
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="card border-0">
        <img src="https://images.pexels.com/photos/5890692/pexels-photo-5890692.jpeg?auto=compress&cs=tinysrgb&w=600
" class="img-fluid rounded" alt="Yoga group hug">
      </div>
    </div>
    <div class="col-md-4 col-sm-6 mb-4">
      <div class="card border-0">
        <img src="https://images.pexels.com/photos/5890298/pexels-photo-5890298.jpeg?auto=compress&cs=tinysrgb&w=600
" class="img-fluid rounded" alt="Yoga instruction">
      </div>
    </div>
  </div>
  <div class="row mt-4">
    <div class="col text-center">
      <p class="display-6 text-primary">Freedom, love, care and support are the main philosophies of the community</p>
    </div>
  </div>
</div>


<div class="container-fluid mt-2 pt-2">
  <div class="row justify-content-center">
    <div class="col-12 text-center">
      <img src="https://images.pexels.com/photos/3823039/pexels-photo-3823039.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=650&w=1200"
        class="img-fluid wide-image rounded"
        alt="Wide Yoga Pose">
    </div>
  </div>
</div>

<div class="container text-center">
  <div class="row">
    <div class="col-md-10 col-lg-8 mx-auto">
      <!-- Main Heading -->
      <h1 class="display-4 mb-3">House of Om - Your transformation starts here.</h1>

      <!-- Subheading -->
      <p class="lead mb-4">A place to learn, love and find your true path</p>

      <!-- Text Block - Font size increased -->
      <p class="mb-5 fs-5">
        We don't impose opinions and concepts, but expand opportunities for development.
        People from all over the world are going through transformations, together with us.
        Some of them are just starting to practice, some are already professional mentors.
      </p>

      <!-- Button -->
      <button class="btn btn-primary btn-lg mt-5">YOUR STORIES</button>
    </div>
  </div>
</div>

<div class="container-fluid mt-5 p-0">
  <div class="image-container">
    <img src="https://images.pexels.com/photos/158063/bellingrath-gardens-alabama-landscape-scenic-158063.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Yoga in nature" class="full-screen-image">
    <div class="image-text">
      Take the journey inward!<br>
      Connect with yoga traditions while<br>
      immersing yourself in awe-inspiring<br>
      natural lands
    </div>
  </div>
</div>

<section id="blog" class="py-5">
  <div class="container">
    <h2 class="text-center mb-5">Blog</h2>

    <div class="row g-4">
      <!-- First 3 Cards -->
      <div class="col-md-4">
        <div class="card text-white h-100">
          <img src="https://publish.purewow.net/wp-content/uploads/sites/2/2021/03/advanced-yoga-poses-scorpion-handstand.jpg?fit=728%2C418" class="card-img" alt="Most Challenging Yoga Poses">
          <div class="card-img-overlay d-flex flex-column justify-content-end">
            <h5 class="card-title">Most Challenging Yoga Poses</h5>
            <p class="card-text small text-white">Discover the hardest yoga poses to push your limits. Includes step-by-step guides, benefits, and a quiz to test your knowledge.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-white h-100">
          <img src="https://images.pexels.com/photos/7879849/pexels-photo-7879849.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img" alt="Detox Drinks">
          <div class="card-img-overlay d-flex flex-column justify-content-end">
            <h5 class="card-title">Detox Drinks to Increase Immunity</h5>
            <p class="card-text small text-white">Immunity boosting We are facing the times when fear caused by coronavirus is coming from everywhere around.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-white h-100">
          <img src="https://images.pexels.com/photos/1199590/pexels-photo-1199590.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img" alt="Conscious Living">
          <div class="card-img-overlay d-flex flex-column justify-content-end">
            <h5 class="card-title">From Exercise to Conscious Living</h5>
            <p class="card-text small text-white">From Exercise to Conscious Living: One Yogini's Journey – by Shannon Towle</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Collapsible Blog Section -->
    <div class="collapse mt-4" id="moreBlogs">
      <div class="row g-4">
        <!-- Remaining 3 Cards -->
        <div class="col-md-4">
          <div class="card text-white h-100">
            <img src="https://images.pexels.com/photos/1092730/pexels-photo-1092730.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img" alt="Yogic Food">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
              <h5 class="card-title">Yogic Food</h5>
              <p class="card-text small text-white">House of Om Yoga School's Approach towards a yogic diet is simple</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-white h-100">
            <img src="https://images.pexels.com/photos/3791634/pexels-photo-3791634.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img" alt="Stress Relief">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
              <h5 class="card-title">Yogic for Stress Relief</h5>
              <p class="card-text small text-white">How yoga and meditation help us manage stress in today's environment An introduction to pranayama and asana - By Huda Serhan</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-white h-100">
            <img src="https://images.pexels.com/photos/4473610/pexels-photo-4473610.jpeg?auto=compress&cs=tinysrgb&w=600" class="card-img" alt="Healthy Body Image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
              <h5 class="card-title">Healthy Body Image</h5>
              <p class="card-text small text-white">THealthy Body Image and the Perfect Yogi - by Carrie Bezler</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Show More Button -->
    <div class="text-center mt-4">
      <button class="btn btn-outline-primary rounded-pill px-4" type="button" data-bs-toggle="collapse" data-bs-target="#moreBlogs" aria-expanded="false" aria-controls="moreBlogs">
        SHOW MORE
      </button>
    </div>
  </div>
</section>





<!-- Footer -->
<?php include 'includes/footer.php'; ?>