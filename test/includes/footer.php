 <!-- Footer -->

 <section class="instagram-section py-5">
   <div class="container text-center">

     <!-- Vertical Line -->
     <div class="mx-auto mb-5 mt-5" style="width: 2px; height: 100px; background-color: #150e70;"></div>

     <!-- Instagram Icon (linked, but no image loaded) -->
     <a href="https://www.instagram.com/houseofom.bali" target="_blank" rel="noopener noreferrer">
       <img src="https://cdn-icons-png.flaticon.com/128/1077/1077042.png"
         alt="Instagram Icon"
         class="img-fluid mb-3"
         width="50" height="50">
     </a>

     <!-- Follower Count -->
     <h2 class="mb-2 fs-1 fw-bold">200k Instagram followers</h2>

     <!-- Instagram Handle -->
     <p class="mb-0 fs-3">
       <a href="https://www.instagram.com/houseofom.bali"
         target="_blank"
         rel="noopener noreferrer"
         class="text-decoration-none text-dark">
         @houseofom.bali
       </a>
     </p>

   </div>
 </section>





 <div class="container py-5">
   <div class="row justify-content-center">
     <div class="col-lg-6">

       <h2 class="text-center fw-bold mb-4" style="color: #2e2a7c; font-size: 2.5rem;">
         Do you have any questions?
       </h2>

       <p class="text-center mb-5" style="font-size: 1.25rem;">
         Write your questions. We will respond during the working day.
       </p>

       <form action="../forms/send-message.php" method="POST">
         <div class="mb-4">
           <input type="email" name="email" class="form-control rounded-pill px-4 py-3 fs-5" placeholder="E-mail" required>
         </div>
         <div class="mb-4">
           <input type="text" name="name" class="form-control rounded-pill px-4 py-3 fs-5" placeholder="Your Name" required>
         </div>
         <div class="mb-5">
           <textarea name="message" class="form-control px-4 py-3 fs-5" placeholder="What's on your mind?" rows="6" style="border-radius: 1.5rem;" required></textarea>
         </div>
         <div class="form-check mb-5">
           <input class="form-check-input" type="checkbox" name="consent" id="consentCheck" required>
           <label class="form-check-label ms-2" for="consentCheck" style="font-size: 1rem;">
             I agree to the processing of my personal data in accordance with the
             <a href="/privacy-policy.html" class="text-decoration-underline" style="color: #2e2a7c;" target="_blank">Privacy Policy</a>.
           </label>
         </div>
         <div class="text-center">
           <button type="submit" class="btn px-5 py-2 fs-5 fw-bold text-white" style="background-color: #2e2a7c; border-radius: 2rem;">
             SEND
           </button>
         </div>
       </form>


     </div>
   </div>
 </div>




 <footer>
   <div class="container">
     <div class="row text-center text-md-start gy-4">
       <div class="col-md-4">
         <h5>Programs</h5>
         <ul class="list-unstyled" style="line-height: 1.9;">
           <li><a href="#" class="footer-link">200-hour YTT in Bali. The Mansion</a></li>
           <li><a href="#" class="footer-link">200-hour YTT in Bali. Yoga Amertham</a></li>
           <li><a href="#" class="footer-link">200-hour YTT in Bali. Melati</a></li>
           <li><a href="#" class="footer-link">200-hour YTT in Bali, Pelaga</a></li>
           <li><a href="#" class="footer-link">9/18 days MTT in Bali, Pelaga</a></li>
           <li><a href="#" class="footer-link">200-hour YTT Online</a></li>
           <li><a href="#" class="footer-link">300-hour YTT Online</a></li>
           <li><a href="#" class="footer-link">200-hour YTT in India. Rishikesh</a></li>
           <li><a href="#" class="footer-link">300-hour YTT in India. Rishikesh</a></li>
         </ul>
       </div>
       <div class="col-md-4 text-center">
         <img src="your-logo.svg" alt="Logo" class="footer-logo mb-3">
         <div class="d-flex justify-content-center gap-3 mt-3">
           <a href="#" class="text-dark fs-5"><i class="fab fa-youtube"></i></a>
           <a href="#" class="text-dark fs-5"><i class="fab fa-instagram"></i></a>
           <a href="#" class="text-dark fs-5"><i class="fab fa-facebook"></i></a>
         </div>
       </div>
       <div class="col-md-4 text-center text-md-end">
         <h5>About Us</h5>
         <h6 class="mt-3">Contacts</h6>
         <p class="mb-1 text-dark">care@houseofom.com</p>
         <p class="mb-1 text-dark">+62 811-3831-2243</p>
         <p class="text-dark">Bali, Ubud, Jalan Raya Bona,<br>Gianyar 80514</p>
         <a href="#" class="footer-link">Privacy Policy</a>
       </div>
     </div>
   </div>
 </footer>

 <!-- Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="<?= $basePath ?>assets/js/script.js"></script>
 </body>

 </html>