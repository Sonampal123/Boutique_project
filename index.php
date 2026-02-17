<?php
include'header.php';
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
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #fffaf8;
            }
            .clothing-section {
                padding: 50px 0;
            }
            .clothing-title {
                text-align: center;
                font-size: 2.2rem;
                font-weight: bold;
                color: #923535;
                margin-bottom: 40px;
                font-family: 'Dancing Script', cursive;
            }
            .clothing-card {
                position: relative;
                overflow: hidden;
                border-radius: 12px;
                height: 580px; /* Compressed height */
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .clothing-card img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center top; /* Focus on face/top */
                transition: transform 0.3s ease-in-out;
            }
            .clothing-card:hover img {
                transform: scale(1.05);
            }
            .clothing-info {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                background: rgba(146, 53, 53, 0.75);
                color: #fff;
                padding: 15px;
                text-align: center;
            }
            .clothing-info h5 {
                margin: 0;
                font-weight: bold;
                font-size: 1.2rem;
            } 
            @media (max-width: 576px) {
                .clothing-card {
                    height: 240px;
                }
            }
            /* Mobile: Apply 190px radius */
            @media (max-width: 767px) {
              .radius-left img {
                border-top-left-radius: 190px;
              }
              .radius-right img {
                border-top-right-radius: 190px;
              }
            }

            /* Desktop: Apply 12px radius */
            @media (min-width: 768px) {
              .radius-left img {
                border-top-left-radius: 12px;
              }
              .radius-right img {
                border-top-right-radius: 12px;
              }
            }

            .hover-effect {
                transition: color 0.3s, text-shadow 0.3s;
            }
            .gallery-text:hover .hover-effect {
                color: #bbc3bb;
                text-shadow: 0 2px 10px #000, 0 0 5px #002fff;
            }
          .gallery-item {
              position: relative;
              overflow: hidden;
              border-radius: 15px;
              cursor: pointer;
              transition: transform 0.3s ease;
          }

          .gallery-item img {
          width: 100%;
          height: auto;
          transition: opacity 0.3s ease;
          display: block;
          }

          .gallery-text {
          position: absolute;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          color: white;
          background-color: rgba(0, 0, 0, 0.4);
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.5rem;
          font-weight: 600;
          
          text-align: center;
          text-decoration: none;
          }

          .gallery-item:hover {
          transform: scale(1.03);
          }

          .lightboxOverlay {
              background: rgba(40, 0, 0, 0.92) !important;
              z-index: 1050 !important;
            }

        </style>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">

<a href="about.php" class="next-arrow-btn" aria-label="Go to Home">
  <i class="bi bi-arrow-right"></i>
</a>


<!-- Carousel header -->
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <!-- Slide 1 with text overlay -->
    <div class="carousel-item active">
      <img src="images/21.jpg" class="d-block w-100" img-fluid alt="First Slide" style=" height: 500px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block">
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="images/N1-scaled.jpg" class="d-block w-100" img-fluid alt="Second Slide" style="object-fit: cover; height: 500px;">
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="images/11.jpg" class="d-block w-100" img-fluid alt="Second Slide" style="object-fit: cover; height: 500px;">
    </div>
      <!-- Slide 4 -->
    <div class="carousel-item">
      <img src="images/18.jpg" class="d-block w-100" img-fluid alt="Second Slide" style="object-fit: cover; height: 500px;">
    </div>
    <!-- Slide 5-->
    <div class="carousel-item">
      <img src="images/6.jpg" class="d-block w-100" img-fluid alt="Third Slide" style="object-fit: cover; height: 500px;">
    </div>
  </div>
  <!-- Carousel controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
</div> 
    <!--about section-->
    <section id="about" class="py-5" style="background-color: #FFF5E1;">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="row align-items-center rounded-4 overflow-hidden" style="box-shadow: 0 4px 8px #923535;">
              
              <!-- Left Side: Image -->
              <div class="col-md-6 p-0">
                <img src="images/6.jpg" alt="About Sam Boutique"
                    class="img-fluid h-100 w-100"
                    style="object-fit: cover; min-height: 100%;">
              </div>
              <div class="col-md-6 p-4 p-md-5"  >
                <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
                <h2 class="mb-3 fw-bold" style="letter-spacing: 1px; font-family: 'Dancing Script', cursive;">About Sam Boutique</h2>
                <p class="text-muted mb-3"><strong>Sam Boutique</strong> is where elegance meets personal style. Based in Varanasi, we bring you handcrafted fashion inspired by heritage and tailored for the modern you.</p>
                <p class="text-muted">We specialize in:</p>
                <ul class="text-muted ps-3">
                  <li>✨ Custom Tailoring for every occasion</li>
                  <li>✨ Personalized Styling Consultations</li>
                  <li>✨ Try-at-Home Experience</li>
                  <li>✨ Festive, Ethnic & Fusion Collections</li>
                </ul>
                <p class="text-muted mt-3">We blend tradition with creativity — delivering fashion stitched with care, character, and charm.</p>
                <a href="#contact" class="btn btn-outline-dark mt-3">Get in Touch</a>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--services section-->
      <section class="py-5" id="services" style="background-color: #ffe6f0;">
        <div class="container">
          <h2 class="text-center fw-bold mb-5" style="font-family: 'Dancing Script', cursive; font-size: 2.5rem; letter-spacing: 1px;">
            Our Work Process
          </h2>
          <div class="row g-4 justify-content-center">
            <!-- Step Card Template -->
            <div class="col-md-4 col-lg-2">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100 text-center transition hover-shadow">
                <div class="card1">
                  <i class="bi bi-rulers"></i>
                </div>
                  <h5 class="measurement">Step 1: Measurement</h5>
                  <p class="measurementtext">Submit accurate measurements or schedule a virtual/home session.</p>
              </div>
            </div>
            <div class="col-md-4 col-lg-2">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100 text-center transition hover-shadow">
                <div class="mb-3 text-success display-6">
                  <i class="bi bi-palette2"></i>
                </div>
                <h5 class="fw-semibold mb-1">Step 2: Design & Fabric</h5>
                <p class="text-muted small">Choose fabric, color, and personalize your style preferences.</p>
              </div>
            </div>
            <div class="col-md-4 col-lg-2">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100 text-center transition hover-shadow">
                <div class="mb-3 text-warning display-6">
                  <i class="bi bi-scissors"></i>
                </div>
                  <h5 class="fw-semibold mb-1">Step 3: Pattern & Cutting</h5>
                  <p class="text-muted small">Fabric stretched, pattern made, and cut based on measurements.</p>
              </div>
            </div>
            <div class="col-md-4 col-lg-2">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100 text-center transition hover-shadow">
                <div class="mb-3 text-danger display-6">
                  <i class="bi bi-journal"></i>
                </div>
                  <h5 class="fw-semibold mb-1">Step 4: Stitching & Finishing </h5>
                  <p class="text-muted small">Garment stitched, ironed, and detailed for a perfect finish.</p>
              </div>
            </div>
            <div class="col-md-4 col-lg-2">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100 text-center transition hover-shadow">
                <div class="mb-3 text-info display-6">
                  <i class="bi bi-truck"></i>
                </div>
                  <h5 class="fw-semibold mb-1">Step 5: Delivery & feedback</h5>
                  <p class="text-muted small">Outfit delivered to your doorstep and feedback is collected.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
  <!--4 section of clothing-->
  <section class="clothing-section">
        <div class="container">
            <h2 class="clothing-title">Our Collection Preview</h2>
            <div class="row g-4">
        <?php
        include "admin/db_conn.php";
        $result = mysqli_query($conn, "SELECT * FROM collection_preview ORDER BY id DESC ");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-6">
                <div class="clothing-card radius-left">
                    <img src="admin/uploads/<?php echo $row['image']; ?>?v=<?php echo time(); ?>" alt="<?php echo $row['heading']; ?>">
                    <div class="clothing-info">
                        <h5><?php echo $row['heading']; ?></h5>
                        <p style="margin: 8px 0 0; font-size: 1rem;">
                            <?php echo $row['paragraph']; ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
     </div>
        </div>
  </section>

   <!--text with images-->
    <div class="container my-3 ml-3 mb-5">
          <h2 class="text-center mb-4">Our Boutique Collection</h2>
          
            <!-- Gallery Item 1 (Full Screen) -->
          <div class="col-12">
            <div class="gallery-item position-relative" style="height: 80vh;">
                <img src="images/2.jpg" alt="Item 1" data-images='["images/2.jpg","images/3.jpg","images/4.jpg"]' data-index="0" style="object-fit: cover; width: 100%; height: 100%;">
                <div class="gallery-text" onmouseover="cycleBackground(this)" style="font-size: 2.5rem; cursor: pointer">
                  <div>
                      <div class="hover-effect">"Fashion is the armor to survive the reality of everyday life."</div>
                      <div class="hover-effect">"Style is a way to say who you are without having to speak."</div>
                      <div class="hover-effect">"Elegance is not standing out, but being remembered."</div>
                  </div>
                </div>
            </div>
          </div>
    </div>
    <!-- Lightbox CSS -->
    <section id="gallery" class="py-5" style="background-color:#FFF5E1">
        <div class="container">
          <h2 class="gallery-cursive text-center fw-bold mb-5" style="font-family: 'Dancing Script', cursive;">Sam Boutique Gallery</h2>
          <div class="row g-3">
          <!-- Image Gallery Items with Lightbox -->
              <div class="col-md-4 col-lg-3">
              <a href="images/2.jpg" data-lightbox="gallery" data-title="Designer Saree">
                <img src="images/2.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Designer Saree">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/N1-scaled.jpg" data-lightbox="gallery" data-title="Lehengas Collection">
                <img src="images/N1-scaled.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Lehengas Collection">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/20.jpeg" data-lightbox="gallery" data-title="Kurtis Display">
                <img src="images/20.jpeg" class="img-fluid rounded shadow-sm gallery-img" alt="Kurtis Display">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/24.webp" data-lightbox="gallery" data-title="Tailoring Workstation">
                <img src="images/24.webp" class="img-fluid rounded shadow-sm gallery-img" alt="Tailoring Workstation">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/6.jpg" data-lightbox="gallery" data-title="Boutique Store Interior">
                <img src="images/6.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Boutique Store Interior">
              </a>
              </div>

          <div class="col-md-4 col-lg-3">
              <a href="images/7.jpg" data-lightbox="gallery" data-title="Changing Room Area">
                <img src="images/7.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Changing Room Area">
              </a>
              </div>

          <div class="col-md-4 col-lg-3">
              <a href="images/21.jpg" data-lightbox="gallery" data-title="Model in Boutique Dress">
                <img src="images/21.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Model in Boutique Dress">
              </a>
              </div>

          <div class="col-md-4 col-lg-3">
              <a href="images/19.jpg" data-lightbox="gallery" data-title="Boutique Product">
                <img src="images/19.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Boutique Product">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/10.jpg" data-lightbox="gallery" data-title="Fashion Accessories">
                <img src="images/10.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Fashion Accessories">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/22.jpeg" data-lightbox="gallery" data-title="Fashion Designer Working">
                <img src="images/22.jpeg" class="img-fluid rounded shadow-sm gallery-img" alt="Fashion Designer Working">
              </a>
              </div>

              <div class="col-md-4 col-lg-3">
              <a href="images/download.jpg" data-lightbox="gallery" data-title="Happy Customer">
                <img src="images/download.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Happy Customer">
              </a>
              </div>
                <div class="col-md-4 col-lg-3">
              <a href="images/15.jpg" data-lightbox="gallery" data-title="Happy Customer">
                <img src="images/15.jpg" class="img-fluid rounded shadow-sm gallery-img" alt="Happy Customer">
              </a>
                </div>
          </div>
        </div>
    </section>
   
   <script>
      function cycleBackground(textDiv) {
         const galleryItem = textDiv.closest('.gallery-item');
         const img = galleryItem.querySelector('img');
         const images = JSON.parse(img.getAttribute('data-images'));
         let index = parseInt(img.getAttribute('data-index'), 10);

         // Cycle to next image
         index = (index + 1) % images.length;
         img.setAttribute('src', images[index]);
         img.setAttribute('data-index', index);
      }
   </script> 
   <!--why choose us section-->
<style>
  .hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }
</style>

<section class="py-5" style="background-color: #f0f8ff;">
  <div class="container">
    <h2 class="text-center fw-bold mb-5" style="font-family: 'Dancing Script', cursive;">Why Choose Us</h2>

    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-gem fs-1 text-primary"></i>
          <h4 class="mt-3">Exclusive Designs</h4>
          <p>Our boutique offers one-of-a-kind pieces curated with passion and crafted with precision, ensuring you stand out with style.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-people fs-1 text-primary"></i>
          <h4 class="mt-3">Personalized Service</h4>
          <p>We believe fashion is personal. Our stylists assist you in finding pieces that match your unique taste and body type.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-star fs-1 text-primary"></i>
          <h4 class="mt-3">Premium Quality</h4>
          <p>From fabrics to finishes, every product is made using high-quality materials to ensure durability and luxury.</p>
        </div>
      </div>
    </div>

    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-clock-history fs-1 text-primary"></i>
          <h4 class="mt-3">On-Time Delivery</h4>
          <p>We value your time. Whether it’s a custom order or a ready piece, we deliver on time without compromising quality.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-heart fs-1 text-primary"></i>
          <h4 class="mt-3">Customer Satisfaction</h4>
          <p>Happy clients are our priority. We go the extra mile to make sure every customer leaves with a smile.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow rounded h-100 hover-card">
          <i class="bi bi-recycle fs-1 text-primary"></i>
          <h4 class="mt-3">Eco-Friendly Fashion</h4>
          <p>We promote sustainable fashion with eco-conscious practices that support the planet and future generations.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Upcoming Offer/Event Modal -->
<div id="eventPopup" class="popup-overlay">
  <div class="popup-box">
    <span class="popup-close" onclick="closePopup()">&times;</span>
    <h3> Festive Glam Sale – Up to 50% Off!</h3>
    <p><strong>Offer Valid:</strong> July20th - August 1st </p>
    <ul>
      <li>✨ 50% Off on Traditional & Ethnic Wear</li>
      <li>🎁 Free Accessories on Orders Above ₹3,000</li>
      <li>🧵 Custom Fittings at No Extra Cost</li>
    </ul>
    <p><strong>Don’t miss out – Limited period offer!</strong></p>
  </div>
</div>
<!-- CSS -->
 <style>
    .popup-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 9999;
      justify-content: center;
      align-items: center;
    }
    .popup-box {
      background: #fff;
      padding: 30px;
      width: 90%;
      max-width: 450px;
      border-radius: 20px;
      position: relative;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      animation: popFade 0.3s ease;
    }

    .popup-box h3 {
      margin-bottom: 10px;
      color: #c2185b;
    }

    .popup-box ul {
      list-style: none;
      padding-left: 0;
      text-align: left;
    }

    .popup-box ul li::before {
      content: "✔️ ";
      margin-right: 5px;
    }

    .popup-close {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 25px;
      cursor: pointer;
      color: #333;
    }

    @keyframes popFade { 
      from { transform: scale(0.8); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
</style>
    <!-- JavaScript -->
<script>
  window.onload = function () {
    setTimeout(() => {
      document.getElementById("eventPopup").style.display = "flex";
    }, 2000); // Show after 2 seconds
  };

  function closePopup() {
    document.getElementById("eventPopup").style.display = "none";
  }

  // Close when clicking outside the popup-box
  document.addEventListener("click", function (event) {
    const popupOverlay = document.getElementById("eventPopup");
    const popupBox = document.querySelector(".popup-box");

    if (popupOverlay.style.display === "flex" && !popupBox.contains(event.target)) {
      closePopup();
    }
  });
</script>


    <!-- Meet the Team Section -->
<section class="py-5" style="background-color: #FFF5E1; font-family: 'Poppins', sans-serif;">
  <div class="container px-2">
    <div class="text-center mb-5">
      <h3 class="fw-bold" style="color: #923535; font-family: 'Dancing Script', cursive;">Meet the Team</h3>
      <p class="text-muted">The creative minds and skilled hands behind Sam Boutique</p>
    </div>

    <div class="row g-4 justify-content-center">

      <!-- Team Member -->
      <div class="col-md-4 d-flex flex-column align-items-center">
        <div class="team-card">
          <div class="team-img" style="background-image: url('images/12.jpg');"></div>
          <div class="overlay">
            <p class="text-white fw-semibold">Owner</p>
          </div>
        </div>
        <h5 class="fw-bold mt-3 mb-1">Samaira Singh</h5>
        <p class="text-muted mb-0">Owner</p>
      </div>

      <!-- Team Member -->
      <div class="col-md-4 d-flex flex-column align-items-center">
        <div class="team-card">
          <div class="team-img" style="background-image: url('images/11.jpg');"></div>
          <div class="overlay">
            <p class="text-white fw-semibold">Stylist</p>
          </div>
        </div>
        <h5 class="fw-bold mt-3 mb-1">Priya Verma</h5>
        <p class="text-muted mb-0">stylist</p>
      </div>

      <!-- Team Member -->
      <div class="col-md-4 d-flex flex-column align-items-center">
        <div class="team-card">
          <div class="team-img" style="background-image: url('images/17.jpg');"></div>
          <div class="overlay">
            <p class="text-white fw-semibold">Stitching Expert</p>
          </div>
        </div>
        <h5 class="fw-bold mt-3 mb-1">Anjali Mishra</h5>
        <p class="text-muted mb-0">stitching Expert</p>
      </div>

    </div>
  </div>
</section>

<!-- CSS Styles -->
<style>
  .team-card {
    position: relative;
    width: 300px;
    height: 300px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 3px solid #e0bfbf;
  }

  .team-card:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
  }

  .team-img {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    transition: transform 0.3s ease;
  }

  .team-card:hover .team-img {
    transform: scale(1.1);
  }

  .overlay {
    position: absolute;
    bottom: 0;
    background: rgba(0, 0, 0, 0.55);
    color: #fff;
    width: 100%;
    padding: 12px;
    text-align: center;
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  .team-card:hover .overlay {
    opacity: 1;
  }

  .team-card h5 {
    font-family: 'Poppins', sans-serif;
    color: #333;
  }
</style>
<!-- CSS for rectangular team photo -->
<style>
  .team-photo {
    width: 120px;
    height: 120px;
    background-size: cover;
    background-position: center;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  }
</style>

<!-- Achievements Section -->
<section class="py-3" style="background-color: #f0f8ff;">
  <div class="container text-center">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">   
    
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
<h2 style="
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: #8e44ad;
    text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
">
  Our Achievements
</h2>




    
    <div class="row justify-content-center">

      <!-- Happy Customers -->
      <div class="col-md-3 col-6 mb-4">
        <div class="p-4 shadow rounded bg-white">
          <h3 class="text-primary display-5 fw-bold counter" data-count="1200">0</h3>
          <p class="mb-0">Happy Customers</p>
        </div>
      </div>

      <!-- Outfits Designed -->
      <div class="col-md-3 col-6 mb-4">
        <div class="p-4 shadow rounded bg-white">
          <h3 class="text-success display-5 fw-bold counter" data-count="850">0</h3>
          <p class="mb-0">Outfits Designed</p>
        </div>
      </div>

      <!-- Year s of Experience --> 
      <div class="col-md-3 col-6 mb-4">
        <div class="p-4 shadow rounded bg-white">
          <h3 class="text-danger display-5 fw-bold counter" data-count="7">0</h3>
          <p class="mb-0">Years of Experience</p>
        </div>
      </div>

      <!-- Awards Gained -->
      <div class="col-md-3 col-6 mb-4">
        <div class="p-4 shadow rounded bg-white">
          <h3 class="text-warning display-5 fw-bold counter" data-count="5">0</h3>
          <p class="mb-0">Awards Gained</p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- Smooth Counter Script -->
<script>
    const animateCounter = (el, duration = 2000) => {
      const target = +el.getAttribute('data-count');
      const start = 0;
      const startTime = performance.now();

      const step = (currentTime) => {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const value = Math.floor(progress * (target - start) + start);
        el.innerText = value;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.innerText = target; // Final value
        }
      };

      requestAnimationFrame(step);
    };

    document.addEventListener("DOMContentLoaded", () => {
      const counters = document.querySelectorAll(".counter");
      counters.forEach(counter => animateCounter(counter, 1500)); // Adjust duration if needed
    });
</script>



<!-- Featured Services Section -->
<style>
  .card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
  }

  .card i {
    transition: color 0.3s ease, transform 0.3s ease;
  }

  .card:hover i {
    transform: scale(1.1);
    filter: brightness(1.2);
  }
</style>
<section class="py-5" id="boutique-services" style="background-color: #fff7fa;">
  <div class="container">
    <h2 class="text-center fw-bold mb-7" style="font-family: 'Dancing Script', cursive; font-size: 2.3rem; color: #923535;">
      ✨ Featured Boutique Services  
    </h2>
    <p class="mb-5 text-muted text-center">Discover the exclusive services we offer to enhance your fashion experience.</p>
    <div class="row g-4 justify-content-center">

      <!-- Service 1 -->
      <div class="col-md-6 col-lg-4">
        <a href="customtailoring.php" class="text-decoration-none">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
              <i class="bi bi-person-bounding-box display-5 mb-3" style="color: #e75480;"></i>
              <h5 class="fw-semibold mb-2">Custom Tailoring</h5>
              <p class="text-muted small">Get outfits tailored to your exact measurements and style preferences for a perfect fit every time.</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Service 2 -->
      <div class="col-md-6 col-lg-4">
        <a href="personalstyling.php" class="text-decoration-none">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
              <i class="bi bi-stars display-5 mb-1" style="color: #f7b731;"></i>
              <h5 class="fw-semibold mb-2">Personal Styling</h5>
              <p class="text-muted small">Our stylists help you choose the right fabrics, colors, and designs to match your personality and occasion.</p>
            </div>
          </div>
        </a>
      </div>
      <!-- Service 3 -->
      <div class="col-md-6 col-lg-4">
        <a href="tryathome.php" class="text-decoration-none">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
              <i class="bi bi-house-heart display-5 mb-3" style="color: #25D366;"></i>
              <h5 class="fw-semibold mb-2">Try at Home</h5>
              <p class="text-muted small">Experience the convenience of trying outfits at home before making your final selection.</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Service 4 -->
      <div class="col-md-6 col-lg-4">
        <a href="expressdelivery.php" class="text-decoration-none">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
              <i class="bi bi-truck display-5 mb-3" style="color: #5dade2;"></i>
              <h5 class="fw-semibold mb-2">Express Delivery</h5>
              <p class="text-muted small">Fast and reliable delivery service ensures your outfits reach you on time, every time.</p>
            </div>
          </div>
        </a>
      </div>

      <!-- Service 5 -->
      <div class="col-md-6 col-lg-4">
        <a href="return&exchange.php" class="text-decoration-none">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body">
              <i class="bi bi-arrow-repeat display-5 mb-3" style="color: #f1948a;"></i>
              <h5 class="fw-semibold mb-2">Returns & Exchanges</h5>
              <p class="text-muted small">Enjoy hassle-free returns and exchanges to ensure complete satisfaction with your purchase.</p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>


<!-- Fashion Tips Carousel Section -->
<section id="fashion-tips" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold" style="font-family:'Dancing Script', cursive;">💡 Fashion Tips & Quotes</h2>

    <div id="fashionTipsCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">

        <div class="carousel-item active">
            <p class="fs-5">"Style is a way to say who you are without having to speak."</p>
        </div>

        <div class="carousel-item">
            <p class="fs-5">"Fashion is the armor to survive the reality of everyday life."</p>
        </div>

        <div class="carousel-item">
            <p class="fs-5">"Dress like you're already famous."</p>
        </div>

        <div class="carousel-item">
            <p class="fs-5">"Accessories are the exclamation point of an outfit."</p>
        </div>

        <div class="carousel-item">
            <p class="fs-5">"When in doubt, overdress."</p>
        </div>

      </div>

      <!-- Carousel controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#fashionTipsCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#fashionTipsCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</section>
<!--FAQS section-->
<section id="faqs" class="py-5" style="background-color: #fde7ed;">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold" style="font-family:'Dancing Script',cursive;">❓ Frequently Asked Questions</h2>

    <div class="accordion" id="faqAccordion">

      <!-- Question 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqOne">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
            <i class="bi bi-arrow-right-circle me-2 text-danger"></i> Do you offer custom outfit designs?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            <i class="bi bi-chat-dots-fill me-2 text-secondary"></i> Yes, we specialize in custom-made designs tailored to your preferences, measurements, and event needs.
          </div>
        </div>
      </div>

      <!-- Question 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqTwo">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            <i class="bi bi-arrow-right-circle me-2 text-danger"></i> How long does it take to get a custom order?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            <i class="bi bi-chat-dots-fill me-2 text-secondary"></i> Custom orders typically take 7–14 days depending on design complexity. We’ll provide a timeline during consultation.
          </div>
        </div>
      </div>

      <!-- Question 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqThree">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
            <i class="bi bi-arrow-right-circle me-2 text-danger"></i> Do you ship outside of India?
          </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            <i class="bi bi-chat-dots-fill me-2 text-secondary"></i> Yes, we offer international shipping with tracking. Shipping charges may vary by location.
          </div>
        </div>
      </div>

      <!-- Question 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqFour">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
            <i class="bi bi-arrow-right-circle me-2 text-danger"></i> What is your return or exchange policy?
          </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            <i class="bi bi-chat-dots-fill me-2 text-secondary"></i> We offer exchanges within 7 days for unused products. Custom orders are non-returnable unless there is a defect.
          </div>
        </div>
      </div>

      <!-- Question 5 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqFive">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
            <i class="bi bi-arrow-right-circle me-2 text-danger"></i> Can I book a styling consultation?
          </button>
        </h2>
        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            <i class="bi bi-chat-dots-fill me-2 text-secondary"></i> Absolutely! You can book a personal styling session via our contact form or by calling our store directly.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<!--before&after style transformation section-->
<section id="style-transformation" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4">✨ Before & After Transformations</h2>
    <p class="mb-5">From plain fabric to elegant wear — see how our boutique transforms materials and people into timeless beauty.</p>

    <div class="row g-5 justify-content-center">

      <!-- Fabric to Dress -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0">🧵 Fabric to Final Dress</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <img src="images/plainfebric.jpeg" alt="Plain Fabric" class="img-fluid rounded mb-2">
                <p class="small text-muted">Plain Raw Fabric</p>
              </div>
              <div class="col-6">
                <img src="images/finalimage.jpeg" alt="Final Dress" class="img-fluid rounded mb-2">
                <p class="small text-muted">Finished Boutique Outfit</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Client Transformation -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-white">
            <h5 class="mb-0">💃 Client Style Makeover</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-6">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9" alt="Client Before" class="img-fluid rounded mb-2">
                <p class="small text-muted">Before Styling</p>
              </div>
              <div class="col-6">
                <img src="images/finalstyling.jpg" alt="Client After" class="img-fluid rounded mb-2">
                <p class="small text-muted">After Boutique Styling</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      
      <!-- Casual to Couture -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-white">
          <h5 class="mb-0">👗 Casual to Couture</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-6">
              <img src="images/casual.jpeg" alt="Casual Wear" class="img-fluid rounded mb-2">
              <p class="small text-muted">Simple Casual Outfit</p>
            </div>
            <div class="col-6">
              <img src="images/couture.jpeg" alt="Couture Makeover" class="img-fluid rounded mb-2">
              <p class="small text-muted">High-End Couture Look</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Traditional to Trendy -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-white">
          <h5 class="mb-0"> Traditional to Trendy </h5>
        </div>
        <div class="card-body">
          <div class="row">
            <!-- Before Styling -->
            <div class="col-6 text-center">
              <img src="images/11.jpg" alt="Traditional Style" class="img-fluid rounded mb-2">
              <p class="small text-muted fst-italic">Conventional Traditional Wear</p>
            </div>
            <!-- After Styling -->
            <div class="col-6 text-center">
              <img src="images/trendy.avif" alt="Trendy Look" class="img-fluid rounded mb-2">
              <p class="small text-muted fst-italic">Chic & Trendy Boutique Finish</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    </div>
  </div>
</section>


<!-- Boutique Style Evolution Timeline Section -->
<style>
  .timeline {
    position: relative;
    margin: 2rem 0;
    padding-left: 20px;
  }

  .timeline::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    width: 3px;
    height: 100%;
    background-color: #923535;
    transform: translateX(-50%);
  }

  .timeline-item {
    position: relative;
    width: 50%;
    padding: 1rem 2rem;
    box-sizing: border-box;
  }

  .timeline-item h4 {
    color: #923535;
    font-size: 1.2rem;
    margin-bottom: 5px;
  }

  .timeline-item p {
    color: #555;
    font-size: 0.95rem;
    margin: 0;
  }

  .timeline-item:nth-child(odd) {
    left: 0;
    text-align: right;
  }

  .timeline-item:nth-child(even) {
    left: 50%;
    text-align: left;
  }

  .timeline-item::before {
    content: '';
    position: absolute;
    top: 15px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background-color: #f8c8dc;
    border: 3px solid #923535;
    z-index: 1;
  }

  .timeline-item:nth-child(odd)::before {
    right: -8px;
  }

  .timeline-item:nth-child(even)::before {
    left: -8px;
  }

  /* Mobile Responsive */
  @media screen and (max-width: 768px) {
    .timeline::before {
      left: 10px;
    }

    .timeline-item {
      width: 100%;
      padding-left: 30px;
      text-align: left !important;
    }

    .timeline-item:nth-child(even),
    .timeline-item:nth-child(odd) {
      left: 0;
    }
    .timeline-item::before {
      left: 0;
    }
  }
</style>

<section style="background-color: #fce7e7; padding: 40px 0; font-family: 'Poppins', sans-serif;">
  <div style="max-width: 900px; margin: auto; padding: 0 20px;">
    <h2 style="text-align: center; color: #923535; font-size: 28px; margin-bottom: 10px;">🧵 Boutique Style Evolution</h2>
    <p style="text-align: center; color: #555; margin-bottom: 40px;">
      A journey through our fashion milestones — handcrafted with love.
    </p>

    <div class="timeline">
      <div class="timeline-item">
        <h4>2019 – Launched Boutique</h4>
        <p>Started with handcrafted traditional wear using local fabrics.</p>
      </div>

      <div class="timeline-item">
        <h4>2020 – Custom Stitching</h4>
        <p>Introduced personalized stitching services for all occasions.</p>
      </div>

      <div class="timeline-item">
        <h4>2021 – Festive Collections</h4>
        <p>Launched festive wear with floral designs and embroidery.</p>
      </div>

      <div class="timeline-item">
        <h4>2023 – Bridal Couture</h4>
        <p>Unveiled luxurious bridal wear with rich fabrics and styling.</p>
      </div>

      <div class="timeline-item">
        <h4>2024 – Online Boutique</h4>
        <p>Expanded to a global audience through our online store.</p>
      </div>
    </div>
  </div>
</section>


<!-- CSS (place inside <style> or external stylesheet) -->
<style>
  .timeline {
    border-left: 3px solid #923535;
    padding-left: 20px;
  }

  .timeline-item {
    background-color: #fff0f5;
    padding: 15px 20px;
    margin-bottom: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, background-color 0.3s ease;
  }

  .timeline-item:hover {
    transform: scale(1.02);
    background-color: #fad1d1;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .timeline-item h4 {
    margin-bottom: 5px;
    color: #923535;
  }

  .timeline-item p {
    margin: 0;
    color: #333;
  }
</style>


<!-- Simple Boutique Membership Card with Logo -->
<style>
  .membership-card {
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.4s ease;
  }

  .membership-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  }

  .membership-card ul li::before {
    content: '✔ ';
    color: #28a745;
    margin-right: 5px;
  }

  .membership-card a.btn:hover {
    transform: scale(1.05);
    transition: transform 0.3s ease;
  }
</style>

<section class="py-5 bg-gradient" style="background: linear-gradient(135deg, #fff8f3, #fcebe3); font-family: 'Poppins', sans-serif;">
  <div class="container text-center">
    <h2 class="mb-4 text-dark fw-bold">💎 Exclusive Boutique Membership</h2>
    <p class="mb-5 text-muted fs-5">
      Choose the perfect plan and unlock premium styling experiences with Sam Boutique.
    </p>

    <div class="row justify-content-center g-4">
      <!-- Silver Card -->
      <div class="col-md-4">
        <div class="membership-card" style="background: #ccc; color: #333;">
          <h4 class="fw-bold mb-2">🥈 Silver Membership</h4>
          <h5 class="mb-3">₹999/year</h5>
          <ul class="list-unstyled text-start ps-0">
            <li>2 Custom Outfits/year</li>
            <li>Early Access to Sales</li>
            <li>Free Styling Tips</li>
            <li>🎁 Welcome Gift</li>
          </ul>
          <a href="contact_us.php" class="btn btn-outline-dark mt-3 px-4 rounded-pill">Join Silver</a>
        </div>
      </div>

      <!-- Gold Card -->
      <div class="col-md-4">
        <div class="membership-card" style="background: #e19595; color: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.15);">
          <h4 class="fw-bold mb-2">🥇 Gold Membership</h4>
          <h5 class="mb-3">₹1,999/year</h5>
          <ul class="list-unstyled text-start ps-0">
            <li>5 Custom Outfits/year</li>
            <li>Priority Appointments</li>
            <li>Style Consultation Calls</li>
            <li>📸 10% Off Photoshoots</li>
            <li>🎨 Seasonal Trend Previews</li>
          </ul>
          <a href="contact_us.php" class="btn btn-light mt-3 px-4 rounded-pill">Join Gold</a>
        </div>
      </div>

      <!-- Platinum Card -->
      <div class="col-md-4">
        <div class="membership-card" style="background: linear-gradient(135deg, #3e3c3c, #666); color: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
          <h4 class="fw-bold mb-2">💎 Platinum Membership</h4>
          <h5 class="mb-3">₹2,999/year</h5>
          <ul class="list-unstyled text-start ps-0">
            <li>Unlimited Outfit Design</li>
            <li>Personal Fashion Advisor</li>
            <li>VIP Event Invites</li>
            <li>📸 Free Fashion Photoshoot (1/year)</li>
            <li>🧵 Priority Stitching & Delivery</li>
            <li>🎨 Seasonal Trend Previews</li>
          </ul>
          <a href="contact_us.php" class="btn btn-outline-light mt-3 px-4 rounded-pill">Join Platinum</a>
        </div>
      </div>
    </div>
  </div>
</section>



<!--review section-->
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

  
  <!--contact section-->
   <section class="py-5" style="background-color: #FFE8CD;" id="contact">
      <div class="container">
         <h2 class="contact-cursive text-center fw-bold mb-4" style="font-family: 'Dancing Script', cursive;">Contact Us</h2>
         
         <p class="text-center text-muted mb-5">We'd love to hear from you! Please fill out the form below.</p>
         <div class="row g-4 align-items-stretch">
         <!-- Contact Form -->
            <div class="col-md-6">
               <form  id="contact_form" class="p-4 border rounded bg-white h-100 shadow-sm" style="margin-left: 16px; margin-right: 16px;">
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
                        <select class="form-select" id="service" name="service">
                        <option value="" disabled selected>Your Subject</option>
                        <option value="custom_tailoring">Custom Tailoring</option>
                        <option value="personal_styling">Personal Styling</option>
                        <option value="try_at_home">Try at Home</option>
                        <option value="other">Other</option>
                        </select>
                  </div>
                     <div class="mb-3">
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Your Message"></textarea>
                        </div>
                        <div class="text-start">
                           <button type="submit" class="btn btn-outline-dark">Send Message</button>
                           </div>
               </form>
            </div>
         <!-- Google Map -->
         <div class="col-md-6">
            <div class="h-100 border rounded overflow-hidden shadow-sm">
               <iframe
               src="https://www.google.com/maps?q=VK+IT+Company,+Mahmorganj,+Sahi+Tower+4th+Floor,+Rahunath+Nagar+Colony,+Varanasi&output=embed"  width="100%" height="100%" style="border:0; min-height: 460px;" allowfullscreen="" loading="lazy"
               referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
         </div>
         </div>
      </div>
   </section>   

  

<?php
include'footer.php'
?>