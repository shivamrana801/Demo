<!--header-->
<?php 
  $basePath = '../';
  include '../includes/header.php'; 
?>

<div class="container mt-5">
  <p class="text-center display-5 mt-5 fw-semibold">Why House of Om?</p>
  <p class="text-center fs-4 mt-5">
    Thousands of satisfied people <br>
    have changed their lives with us. <br>
    Take a look at reviews from students <br>
    in our YouTube channel.
  </p>

  <div class="text-center mt-6 mb-6">

    <img src="https://optim.tildacdn.one/tild6630-3333-4832-b239-376435613564/-/resize/692x/-/format/webp/testimonials.png.webp" 
         alt="Testimonials" 
         class="img-fluid" 
         style="max-width: 100%; height: auto;">
  </div>
</div>



<section class="testimonial-section">
    <div class="container text-center">
        <div class="testimonial-stars mb-2">★ ★ ★ ★ ★</div>
        <div class="testimonial-title">
            What are the students and instructors saying<br>about our course?
        </div>
        <div class="testimonial-subtitle mb-4">
            200hrs Yoga Teacher Training has 180+ reviews<br>on Facebook with a 5-star rating
        </div>
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6">
                            <img src="https://images.pexels.com/photos/317157/pexels-photo-317157.jpeg" alt="Yoga Pose" class="testimonial-img mb-4">
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="testimonial-card">
                                <div style="font-style:italic; font-size: 1.25rem;">
                                    «IT HAS HELPED ME TO BECOME MUCH MORE CONFIDENT».
                                </div>
                                <div class="mt-3" style="font-weight: bold;">
                                    RACHEL ENNIS<br>
                                    <span style="font-weight: normal;">(LONDON, UK)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-6">
                            <img src="https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg" alt="Yoga Pose" class="testimonial-img mb-4">
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="testimonial-card">
                                <div style="font-style:italic; font-size: 1.25rem;">
                                    «THE TRAINERS WERE AMAZING AND THE COURSE CHANGED MY LIFE!»
                                </div>
                                <div class="mt-3" style="font-weight: bold;">
                                    SAMIRA KHAN<br>
                                    <span style="font-weight: normal;">(DUBAI, UAE)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</section>



<!-- Footer -->
 <?php include '../includes/footer.php'?>