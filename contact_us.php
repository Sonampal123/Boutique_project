<?php
include'header.php'
?>
   <style>
      body {
         background: #fefefe;
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }

      .review-section {
      background: #f7f2f2;
      padding: 60px 20px;
      }

      .review-title {
      font-family: 'Dancing Script', cursive;
      font-size: 40px;
      text-align: center;
      margin-bottom: 40px;
      color: #b35c7e;
      }

      .review-card {
      background: white;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: 0.3s;
      }

      .review-card:hover {
      transform: scale(1.02);
      }

      .review-img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #e6d1d1;
      }

      .review-name {
      font-weight: 600;
      font-size: 1.2rem;
      margin-top: 10px;
      color: #8e446b;
      }

      .review-stars {
      color: #f9c200;
      }

      .review-text {
      font-size: 0.95rem;
      color: #444;
      margin-top: 10px;
      }
      .breadcrumb-section {
         background: url(https://images.pexels.com/photos/1778412/pexels-photo-1778412.jpeg) no-repeat center center;
         background-size: cover;
         position: relative;
         padding: 0;
         min-height: 61vh;
         width: 100vw;
         margin: 0;
         display: flex;
         align-items: center;
         justify-content: center;
      }
      .breadcrumb-section::before {
         content: "";
         position: absolute;
         top: 0; left: 0; right: 0; bottom: 0;
         background-color:rgba(255, 255, 255, 0.5); 
         z-index: 1;
      }
      .breadcrumb-content {
         position: relative;
         z-index: 2;
      }
      .breadcrumb-title, .breadcrumb a, .breadcrumb-item {
         color: #923535 !important;
         font-weight: bold;
         text-shadow: 0 2px 8px rgba(255,255,255,0.7);
      }
      .breadcrumb a {
         text-decoration: none;
      }
      .contact-feature-card {
      transition: transform 0.25s cubic-bezier(.4,2,.6,1), box-shadow 0.25s;
      cursor: pointer;
      }
      .contact-feature-card:hover, .contact-feature-card:focus-within {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 8px 32px rgba(146,53,53,0.15), 0 2px 8px rgba(0,0,0,0.08);
      border-color: #923535 !important;
      }
      .contact-feature-card:hover .fa-2x,
      .contact-feature-card:focus-within .fa-2x {
      color: #c94d4d !important;
      transition: color 0.2s;
      }
   </style>

  <!-- Next Arrow Button  -->
  <a href="index.php" class="next-arrow-btn" aria-label="Go to Home">
    <i class="bi bi-arrow-right"></i>
  </a>

  <!-- Breadcrumb Section -->
  <section class="breadcrumb-section">
      <div class="container breadcrumb-content text-center position-relative" style="z-index:2;">
          <h2 class="mb-3 breadcrumb-title">Contact with us</h2>
          <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center bg-transparent">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item"><a href="contact_us.php">Contact</a></li> 
              </ol>
          </nav>
      </div>
  </section>

   <!-- Contact Section -->
   <section style="background-color: #FFE8CD;" id="contact">
      <div class="container">
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
        <h2 class="contact-cursive text-center fw-bold mb-2 py-3" style="font-family: 'Dancing Script', cursive;">Contact Us</h2>
        <p class="text-center text-muted mb-4">We'd love to hear from you! Please fill out the form below.</p>
        <!--contact section-->
         <div class="row g-4 align-items-stretch ">
            <!-- Contact Form -->
            <div class="col-md-6 mb-4">
               <form action="contact_us_conn.php" method="post" class="p-4 border rounded bg-white h-100 shadow-sm" style="margin-left: 16px; margin-right: 16px;">
                  <h3 class="mb-4">Get in Touch</h3>
                  <div class="mb-3">
                     <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name">
                  </div>
                  <div class="mb-3">
                     <input type="email" class="form-control" id="email" name="email" placeholder="Enter Your Email">
                  </div>
                  <div class="mb-3">
                     <input type="tel" class="form-control" id="phone" name="phone" placeholder="Your Mobile Number">
                  </div>
                  <div class="mb-3">
                     <textarea class="form-control" id="message" name="message" rows="5" placeholder="Your Message"></textarea>
                  </div>
                  <div class="text-start">
                     <button type="submit" name="submit" class="btn btn-outline-dark">Send Message</button>
                  </div>
               </form>
            </div>
            <!-- Contact Details --> 
            <div class="col-md-6 mb-4 d-flex align-items-start">
                <div class="p-4 border rounded bg-white h-100 shadow-sm w-100" style="margin-left: 16px; margin-right: 16px;">
                    <div class="d-flex align-items-center mb-4">
                        <h3 class="mb-0">Contact Details</h3>
                    </div>
                    <ul class="list-unstyled mb-3">
                        <li class="mb-3">
                            <i class="bi bi-geo-alt-fill me-2" style="color:#923535;"></i>
                            <span>VK IT Company, Mahmorganj, Sahi Tower 4th Floor, Rahunath Nagar Colony, Varanasi, India</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-envelope-fill me-2" style="color:#923535;"></i>
                            <a href="mailto:info@samboutique.in" class="text-decoration-none text-dark">info@samboutique.in</a>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-phone-fill me-2" style="color:#923535;"></i>
                            <a href="tel:+919305078697" class="text-decoration-none text-dark">+91 9305078697</a>
                        </li>
                        <li class="mb-3">
                            <i class="fab fa-whatsapp me-2" style="color:#25D366;"></i>
                            <a href="https://wa.me/919305078697" class="text-decoration-none text-dark" target="_blank">WhatsApp Us</a>
                        </li>
                    </ul>
                    <div>
                        <h5 class="mb-2">Business Hours</h5>
                        <p class="mb-1">Mon - Sat: 10:00 AM - 6:00 PM</p>
                        <p class="mb-0">Sunday: Closed</p>
                    </div>
                </div>
            </div>
         </div>
      </div>
   </section>
   <!-- Map Section -->
   <section class="position-relative" style="background-color: #FFF0DC; min-height: 450px; padding: 0;">
      <div style="position: absolute; inset: 0; z-index: 1;">
         <iframe
               src="https://www.google.com/maps?q=VK+IT+Company,+Mahmorganj,+Sahi+Tower+4th+Floor,+Rahunath+Nagar+Colony,+Varanasi&output=embed"
               width="100%" height="100%" style="border:0; min-height: 450px;" allowfullscreen="" loading="lazy"
               referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
   </section>
 
   <!-- Contact Us Features Section --> 
   <section style="background-color: #FFF7ED; padding: 48px 0;">
      <div class="container">
         <h2 class="text-center fw-bold mb-4" style="font-family: 'Dancing Script', cursive;">How Can We Help You?</h2>
         <div class="row g-4 justify-content-center">
            <div class="col-md-4">
            <a href="contact_us.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 contact-feature-card">
               <div class="card-body text-center">
                  <i class="fas fa-headset fa-2x mb-3" style="color: #923535;"></i>
                  <h5 class="card-title fw-bold">Personalized Support</h5>
                  <p class="card-text">Reach out for one-on-one assistance with your orders, styling advice, or boutique services—our team is here for you.</p>
               </div>
            </div>
            </a>
            </div>
            <div class="col-md-4">
            <a href="contact_us.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 contact-feature-card">
               <div class="card-body text-center">
                  <i class="fas fa-calendar-check fa-2x mb-3" style="color: #923535;"></i>
                  <h5 class="card-title fw-bold">Book Appointments</h5>
                  <p class="card-text">Schedule a visit, personal styling session, or try-at-home experience at your convenience—just let us know your preference.</p>
               </div>
            </div>
            </a>
            </div>
            <div class="col-md-4">
            <a href="contact_us.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 contact-feature-card">
               <div class="card-body text-center">
                  <i class="fas fa-question-circle fa-2x mb-3" style="color: #923535;"></i>
                  <h5 class="card-title fw-bold">Quick Queries</h5>
                  <p class="card-text">Have a question? Get fast responses about products, services, or your order status via email, phone, or WhatsApp.</p>
               </div>
            </div>
            </a>
            </div>
         </div>
         <div class="row g-4 justify-content-center mt-4">
            <div class="col-md-4">
            <href="contact_us.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 contact-feature-card">
               <div class="card-body text-center">
                  <i class="fas fa-map-marker-alt fa-2x mb-3" style="color: #923535;"></i>
                  <h5 class="card-title fw-bold">Visit Our Boutique</h5>
                  <p class="card-text">Drop by our Varanasi location for a personalized shopping experience and to explore our latest collections in person.</p>
               </div>
            </div>
            </a>
            </div>
            <div class="col-md-4">
            <a href="contact_us.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 contact-feature-card">
               <div class="card-body text-center">
                  <i class="fas fa-sync-alt fa-2x mb-3" style="color: #923535;"></i>
                  <h5 class="card-title fw-bold">Easy Returns & Exchanges</h5>
                  <p class="card-text">Contact us for hassle-free returns, exchanges, or any post-purchase support—we make your satisfaction our priority.</p>
               </div>
            </div>
            </a>
            </div>
         </div>
      </div>
   </section>

   <section class="review-section">
   <h2 class="review-title">What Our Customers Say</h2>
   <div class="container">
      <div class="row g-4">
         <!-- Review 1 -->
         <div class="col-md-4">
         <div class="review-card text-center">
            <img src="images/i4.jpeg" alt="Customer" class="review-img">
            <div class="review-name">Ananya Mehta</div>
            <div class="review-stars">
               <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
            </div>
            <p class="review-text">Loved the fabric and the unique designs. Perfect for festive occasions. Will shop again!</p>
         </div>
         </div>
         <!-- Review 2 -->
         <div class="col-md-4">
         <div class="review-card text-center">
            <img src="images/27.jpg" alt="Customer" class="review-img">
            <div class="review-name">Rohit Sharma</div>
            <div class="review-stars">
               <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><i class="far fa-star"></i>
            </div>
            <p class="review-text">Quick delivery and amazing customer service. My wife loved her kurti set!</p>
         </div>
         </div>
         <!-- Review 3 -->
         <div class="col-md-4">
         <div class="review-card text-center"> 
            <img src="images/12.jpg" alt="Customer" class="review-img">
            <div class="review-name">Sneha Rao</div>
            <div class="review-stars">
               <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="review-text">Absolutely gorgeous collection! Got so many compliments at my cousin’s wedding.</p>
         </div>
         </div>

         <div class="col-md-4">
   <div class="review-card text-center"> 
      <img src="images/i1.jpeg" alt="Customer" class="review-img">
      <div class="review-name">Deepak Kumar</div>
      <div class="review-stars">
         <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
      </div>
      <p class="review-text">Absolutely loved the custom saree blouse I got stitched here! The fitting was just perfect.</p>
   </div>
   </div>

   <div class="col-md-4">
   <div class="review-card text-center"> 
      <img src="images/i2.jpg" alt="Customer" class="review-img">
      <div class="review-name">Ritika Sharma</div>
      <div class="review-stars">
         <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
      </div>
      <p class="review-text">The boutique's personal styling service helped me find the perfect outfit for my engagement. Thank you!</p>
   </div>
   </div>

   <div class="col-md-4">
   <div class="review-card text-center"> 
      <img src="images/i3.jpeg" alt="Customer" class="review-img">
      <div class="review-name">Puran Verma</div>
      <div class="review-stars">
         <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
      </div>
      <p class="review-text">The accessories collection is so unique! I found the perfect jhumkas to match my lehenga.</p>
   </div>
   </div>
   </section>

<?php
include'footer.php'
?>
