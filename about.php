<?php
include'header.php'
?>
    <style>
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
    </style>

    <a href="services.php" class="next-arrow-btn" aria-label="Go to Home">
        <i class="bi bi-arrow-right"></i>
    </a>
    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section">
        <div class="container breadcrumb-content text-center position-relative" style="z-index:2;">
            <h2 class="mb-3 breadcrumb-title">About Us</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center bg-transparent">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="about.php">About</a></li>
                    
                </ol>
            </nav>
        </div>
    </section>

    <!-- About Section -->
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

    <section class="clothing-section">
        <div class="container">
            <h2 class="clothing-title">Our Boutique Styles</h2>
            <div class="row g-4">
                <!-- Sets -->
                <div class="col-md-6">
                    <div class="clothing-card radius-left">
                        <img src="https://cdn.pixabay.com/photo/2017/10/17/17/34/blue-2861452_1280.jpg" alt="Sets" style="object-position: center 30%;">
                        <div class="clothing-info">
                            <h5>Sets</h5>
                            <p style="margin: 8px 0 0; font-size: 1rem;">
                                Coordinated outfits for effortless style and comfort, perfect for any occasion.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Dresses -->
                <div class="col-md-6">
                    <div class="clothing-card radius-right">
                        <img src="https://images.unsplash.com/photo-1550639525-c97d455acf70?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fGRyZXNzfGVufDB8fDB8fHww" alt="Dresses">
                        <div class="clothing-info">
                            <h5>Dresses</h5>
                            <p style="margin: 8px 0 0; font-size: 1rem;">
                                Elegant dresses designed for every occasion and style.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Tops -->
                <div class="col-md-6">
                    <div class="clothing-card radius-left">
                        <img src="https://cdn.pixabay.com/photo/2023/10/16/05/01/women-8318437_1280.jpg" alt="Tops">
                        <div class="clothing-info">
                            <h5>Tops</h5>
                            <p style="margin: 8px 0 0; font-size: 1rem;">
                                Stylish tops designed to elevate your everyday look with unique patterns and fabrics.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Accessories -->
                <div class="col-md-6">
                    <div class="clothing-card radius-right">
                        <img src="https://images.pexels.com/photos/135620/pexels-photo-135620.jpeg" alt="Accessories">
                        <div class="clothing-info">
                            <h5>Accessories</h5>
                            <p style="margin: 8px 0 0; font-size: 1rem;">
                                Unique accessories to complement your outfits and express your personal style.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


      

    <!-- Our Story Section -->
<section class="py-5" style="background-color: #FDEFE3;">
    <div class="container">
        <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
            <img src="images/11.jpg" alt="Our Story" class="img-fluid rounded-4 shadow-sm" style="width:100%;height:auto;">
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <h3 class="fw-bold mb-3" style="color: #923535;">Our Story</h3>
            <p class="text-muted">
            Founded by passionate women entrepreneurs, Sam Boutique began as a dream to bring unique, handcrafted fashion to Varanasi. Our journey started in a small studio, where creativity and tradition blended seamlessly. Today, we are proud to serve a growing community of women who value authenticity, quality, and style.
            </p>
            <p class="text-muted">
            Every piece in our collection is thoughtfully curated and crafted, reflecting our commitment to empowering women through fashion. We believe in celebrating individuality and making every customer feel special.
            </p>
        </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: #fef6f0; font-family: 'Poppins', sans-serif;">
  <div class="container">
    <div class="text-center mb-5">
      <h3 class="fw-bold" style="color: #923535; font-family: 'Dancing Script', cursive;">How We Work</h3>
      <p class="text-muted">A step-by-step look into our boutique's creative process</p>
    </div>
    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <div class="mb-3" style="font-size: 2rem; color: #923535;"><i class="bi bi-chat-dots"></i></div>
          <h5 class="fw-bold mb-2">Consultation</h5>
          <p class="text-muted mb-0">We begin by understanding your preferences, style, and requirements.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <div class="mb-3" style="font-size: 2rem; color: #923535;"><i class="bi bi-palette"></i></div>
          <h5 class="fw-bold mb-2">Design</h5>
          <p class="text-muted mb-0">Our designers craft unique patterns and styles tailored for you.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <div class="mb-3" style="font-size: 2rem; color: #923535;"><i class="bi bi-scissors"></i></div>
          <h5 class="fw-bold mb-2">Stitching</h5>
          <p class="text-muted mb-0">Our skilled team brings your outfit to life with precision and care.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <div class="mb-3" style="font-size: 2rem; color: #923535;"><i class="bi bi-gift"></i></div>
          <h5 class="fw-bold mb-2">Delivery</h5>
          <p class="text-muted mb-0">We ensure timely delivery and a perfect fit – every time!</p>
        </div>
      </div>

    </div>
  </div>
</section>




    <!-- Meet the Team Section -->
    <section class="py-5" style="background-color: #FFF5E1;">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold" style="color: #923535;">Meet the Team</h3>
                <p class="text-muted">The creative minds and skilled hands behind Sam Boutique</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-4 text-center mb-4">
                    <img src="images/12.jpg" alt="Founder" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                    <h5 class="fw-bold mb-1">Samaira Singh</h5>
                    <p class="text-muted mb-0">Founder & Creative Director</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <img src="images/11.jpg" alt="Lead Designer" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                    <h5 class="fw-bold mb-1">Priya Verma</h5>
                    <p class="text-muted mb-0">Lead Designer</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <img src="images/17.jpg" alt="Stylist" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                    <h5 class="fw-bold mb-1">Anjali Mishra</h5>
                    <p class="text-muted mb-0">Personal Stylist</p>
                </div>
            </div>
        </div>
    </section>

<section class="py-5" style="background-color: #fff0e6; font-family: 'Poppins', sans-serif;">
  <div class="container">
    <div class="text-center mb-5">
      <h3 class="fw-bold" style="color: #923535; font-family: 'Dancing Script', cursive;">What Makes Us Different</h3>
      <p class="text-muted">Discover the unique elements that set Sam Boutique apart in the world of fashion and style.</p>
    </div>

    <div class="row g-4">
      <!-- Unique Point 1 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4" style="background-color: #fff;">
          <i class="bi bi-scissors fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Custom Tailoring</h5>
          <p class="text-muted">Every outfit is custom-crafted to fit your body and personality perfectly.</p>
        </div>
      </div>

      <!-- Unique Point 2 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4" style="background-color: #fff;">
          <i class="bi bi-gem fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Premium Fabrics</h5>
          <p class="text-muted">We use only the finest quality materials to create timeless designs.</p>
        </div>
      </div>

      <!-- Unique Point 3 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4" style="background-color: #fff; ">
          <i class="bi bi-person-hearts fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Personal Styling</h5>
          <p class="text-muted">Get personalized style advice to enhance your look and confidence.</p>
        </div>
      </div>

      <!-- Unique Point 4 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4" style="background-color: #fff; ">
          <i class="bi bi-stars fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Attention to Detail</h5>
          <p class="text-muted">Every stitch is crafted with care to ensure perfection in your outfit.</p>
        </div>
      </div>

      <!-- Unique Point 5 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4" style="background-color: #fff; ">
          <i class="bi bi-award fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Award-Winning Designs</h5>
          <p class="text-muted">Our work has been recognized in local fashion events and exhibitions.</p>
        </div>
      </div>

      <!-- Unique Point 6 -->
      <div class="col-md-6 col-lg-4 text-center">
        <div class="p-4 " style="background-color: #fff;">
          <i class="bi bi-emoji-smile fs-2 mb-3" style="color: #923535;"></i>
          <h5 class="fw-bold">Client Happiness</h5>
          <p class="text-muted">Our focus is not just fashion, but making every customer feel special.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  AOS.init();
</script>
 
<?php
include'footer.php'
?>



 