<!--header-->
<?php 
  $basePath = '../';
  include '../includes/header.php'; 
?>

<div class="container my-5 text-center">
  <h6 class="text-uppercase text-secondary mb-4">House of Om</h6>
  <h1 class="display-1 fw-bold text-primary mb-5">Blog</h1>
  <p class="fs-5 text-primary mb-5">Life-Changing Community & Holistic School</p>

  <!-- Social Icons -->
  <div class="my-5">
    <a href="#" class="text-black fs-2 mx-3"><i class="bi bi-youtube"></i></a>
    <a href="#" class="text-black fs-2 mx-3"><i class="bi bi-instagram"></i></a>
    <a href="#" class="text-black fs-2 mx-3"><i class="bi bi-facebook"></i></a>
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
 <?php include '../includes/footer.php'?>