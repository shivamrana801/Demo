<!--header-->
<?php 
  $basePath = '../';
  include '../includes/header.php'; 
?>


  <!-- Hero Section -->
  <section class="hero pt-4 mt-4">
  <div class="container text-center">
    <p class="text-uppercase text-muted">About Us</p>
    <h1>LIFE CHANGING HOLISTIC <br> YOGA SCHOOL AND COMMUNITY</h1>
    <p class="mt-3">House of Om – Yoga Alliance Accredited School</p>

    <div id="yogaCarousel" class="carousel slide mt-4" data-bs-ride="carousel">
      <div class="carousel-inn rounded-4 overflow-hidden">
        <div class="carousel-item active">
          <img src="https://images.pexels.com/photos/917732/pexels-photo-917732.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
               class="d-block w-100 img-fluid" alt="Yoga 1">
        </div>
        <div class="carousel-item">
          <img src="https://images.pexels.com/photos/1472887/pexels-photo-1472887.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
               class="d-block w-100 img-fluid" alt="Yoga 2">
        </div>
        <div class="carousel-item">
          <img src="https://images.pexels.com/photos/4056723/pexels-photo-4056723.jpeg?auto=compress&cs=tinysrgb&w=600"
               class="d-block w-100 img-fluid" alt="Yoga 3">
        </div>
        <div class="carousel-item">
          <img src="https://images.pexels.com/photos/864091/pexels-photo-864091.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
               class="d-block w-100 img-fluid" alt="Yoga 4">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#yogaCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#yogaCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
</section>


  <!-- Banner Section -->
  <div class="container-fluid p-0">
    <div class="position-relative bg-image-banner"
         style="background-image: url('https://images.pexels.com/photos/3772502/pexels-photo-3772502.jpeg');">
      <div class="position-absolute bottom-0 w-100 text-white text-end p-4"
           style="background: linear-gradient(to top, rgba(0, 0, 0, 0.6), transparent);">
        <h2 class="fw-bold display-5 m-0 text-white">Reach your highest<br>potential</h2>
      </div>
    </div>
  </div>

  <!-- School and Community Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center fw-bold mb-5" style="color: #1a1a7f; font-family: 'Playfair Display', serif;">School and Community</h2>
      <div class="row gy-4">
        <div class="col-md-6">
          <div class="d-flex align-items-start">
            <span class="me-3 fs-4 text-primary">🔷</span>
            <p style="color: #1a1a7f; font-size: 20px; line-height: 1.6;">
              The school was opened on<br>
              the 6th of June 2016 and during this<br>
              time has successfully certified more<br>
              than 1,700 students
            </p>
          </div>
          <img src="https://images.pexels.com/photos/7596841/pexels-photo-7596841.jpeg?auto=compress&cs=tinysrgb&w=600"
               class="img-fluid rounded-4 shadow mt-4" alt="Community Hug">
        </div>
        <div class="col-md-6">
          <img src="https://images.pexels.com/photos/8172720/pexels-photo-8172720.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
               class="img-fluid rounded-4 shadow mb-4" alt="Students Smiling">
          <p class="text-muted" style="font-size: 18px; line-height: 1.6;">
            <strong style="color:#1a1a7f; font-size: 20px;">People come to us from all over the world.</strong><br>
            Your age, weight, or nationality are not important.<br>
            Our philosophy is <em style="color: #1a1a7f;">"You already have everything you need to start"</em>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Accommodation Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-center fw-bold mb-5" style="color: #1a1a7f; font-family: 'Playfair Display', serif;">ACCOMMODATION</h2>
      <div class="row gy-4">
        <div class="col-md-4">
          <div class="d-flex">
            <span class="me-2 fs-5 text-primary">🔷</span>
            <p style="font-size: 18px; color: #1a1a7f; line-height: 1.6;">
              Our concept is "Authentic". We search for the correct balance between the location, peace, nature, and serenity to combine them for the perfect Ambiance.
            </p>
          </div>
          <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=600"
               alt="Bungalow" class="img-fluid rounded-4 shadow mt-4">
        </div>
        <div class="col-md-4">
          <img src="https://images.pexels.com/photos/270588/pexels-photo-270588.jpeg?auto=compress&cs=tinysrgb&w=600"
               alt="Room" class="img-fluid rounded-4 shadow mb-3">
          <h5 style="color: #1a1a7f;">Rooms with river view</h5>
          <p style="font-size: 16px; color: #444;">We thought through every little detail. We have taken care of your comfort, so that nothing will disturb you.</p>
        </div>
        <div class="col-md-4">
          <img src="https://images.pexels.com/photos/261102/pexels-photo-261102.jpeg?auto=compress&cs=tinysrgb&w=600"
               alt="Pool" class="img-fluid rounded-4 shadow mb-3">
          <h5 style="color: #1a1a7f;">Outdoor pool</h5>
          <p style="font-size: 16px; color: #444;">A place where you can merge with nature, enjoy the practices and relax under the sun.</p>
        </div>
      </div>
    </div>
  </section>



  
  <!-- Footer -->
 <?php include '../includes/footer.php'?>
