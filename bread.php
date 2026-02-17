<marquee 
    style="background-color: #923535; color: #fff; padding: 10px 0; font-size: 1.1rem; letter-spacing: 1px;"
    onmouseover="this.stop();" 
    onmouseout="this.start();">
    Welcome to Sam Boutique – Discover handcrafted designer wear, custom tailoring, and exclusive collections for every occasion! Visit us in Varanasi or contact us for personalized styling and try-at-home services.
</marquee>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Boutique Website</title>
    <meta name="description" content="Sam Boutique is a women-led fashion boutique that offers a handpicked selection of designer clothing, handcrafted jewelry, and statement pieces. Our mission is to help every woman feel stylish and empowered..">
    <meta name="keywords" content="Boutique, women's fashion, trendy clothing, stylish outfits, boutique clothing store, luxury fashion">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  </head> 
<body> 
  <!-- Header --> 
  <header>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center flex-wrap py-3">
      <!-- Logo -->
      <img src="images/logo.png" width="150" height="auto" alt="Logo">
      <!-- Navigation -->
      <nav>
        <!-- Responsive Navbar using Bootstrap -->
        <nav class="navbar navbar-expand-lg navbar-light bg-transparent p-0">
          <div class="container-fluid p-0">
            <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button> 
            <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
              <ul class="navbar-nav mb-2 mb-lg-0 gap-lg-4 align-items-lg-center;">
  <li class="nav-item">
    <a class="nav-link nav-hover" href="index.php" style="color: #923535; border-bottom: 2px solid #000;">
      <i class="bi bi-house-door me-1"></i> Home
    </a>
  </li> 
  <li class="nav-item">
    <a class="nav-link nav-hover" href="about.php" style="color: #923535; border-bottom: 2px solid #000;">
      <i class="bi bi-person-fill me-1"></i> About
    </a>
  </li>
  <li class="nav-item"> 
    <a class="nav-link nav-hover" href="services.php" style="color: #923535; border-bottom: 2px solid #000;">
      <i class="bi bi-gear-fill me-1"></i> Services
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link nav-hover" href="gallery.php" style="color: #923535;border-bottom: 2px solid #000;">
      <i class="bi bi-images me-1"></i> Gallery
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link nav-hover" href="contact_us.php" style="color: #923535;border-bottom: 2px solid #000;">
      <i class="bi bi-envelope-fill me-1"></i> Contact Us
    </a>
  </li>
  <li class="nav-item">
    <a href="https://wa.me/919305078697" target="_blank" class="btn" style="background-color: #25D366; color: white;">
      <i class="fab fa-whatsapp me-2"></i> WhatsApp
    </a>
  </li>
</ul>

            </div>
            <style>
              .nav-hover:hover, .nav-hover:focus {
                color: #000 !important;
                transition: color 0.2s;
              }
            </style>
          </div>  
        </nav>
      </nav>
      </div>
    </div>
  </header>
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
</style>

</head>
<body>


  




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
  </style>
 <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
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

 

  


  <!-- Footer section -->
  <footer class="pt-5 pb-4" style="background-color: #923535; color: white; font-family: 'Poppins', sans-serif;">
  <div class="container text-center text-md-start">
    <div class="row text-center text-md-start">

      <!-- Boutique Info -->
      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 " style="letter-spacing: 1px; color: white; font-weight: 1000;border-bottom: 2px solid white; display: inline-block;">Sam Boutique</h5>
        <p class="text-white">
          Where elegance meets style. Handcrafted fashion inspired by tradition, tailored for the modern you.
        </p>
      </div>
      <!-- Floating Social Buttons -->
      <style>
      .floating-social {
        position: fixed;
        bottom: 60px;
        left: 30px;
        
        display: flex;
        flex-direction: column;
        gap: 12px;
      }
      .floating-social a {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        color: #fff;
        font-size: 1.3rem;
        background: #25D366;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        margin-left: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.12);
      }
      .floating-social a.whatsapp { background: #25D366; }
      .floating-social a.call { background: #25D366; }
      .floating-social a:hover { transform: scale(1.08); }
      </style>
      <div class="floating-social">
        <a href="https://wa.me/919305078697" class="whatsapp" target="_blank" aria-label="WhatsApp">
          <i class="fab fa-whatsapp"></i>
        </a>
        <a href="tel:+919305078697" class="call" aria-label="Call">
          <i class="fas fa-phone-alt"></i>
        </a>
      </div>
      

      <!-- Useful Links -->
      <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
        <h6 class="text-uppercase mb-4" style=" letter-spacing: 1px; color: white; font-weight: 1000; border-bottom: 2px solid white; display: inline-block;">Links</h6>
        <p><a href="#" class="footer-link">Home</a></p>
        <p><a href="#" class="footer-link">Gallery</a></p>
        <p><a href="#" class="footer-link">About</a></p>
        <p><a href="#" class="footer-link">Contact</a></p>
      </div>

      <!-- Services -->
      <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
        <h6 class="text-uppercase mb-4" style=" letter-spacing: 1px; color: white; font-weight: 1000; border-bottom: 2px solid white; display: inline-block;">Services</h6>
        <p><a href="#" class="footer-link">Custom Tailoring</a></p>
        <p><a href="#" class="footer-link">Personal Styling</a></p>
        <p><a href="#" class="footer-link">Try at Home</a></p>
        <p><a href="#" class="footer-link">Express Delivery</a></p>
        <p><a href="#" class="footer-link">Boutique Membership</a></p>
        <p><a href="#" class="footer-link">Return & Exchanges</a></p>
      </div>

      <!-- Contact -->
      <div class=" col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
        <h6 class="text-uppercase mb-4" style=" letter-spacing: 1px; color: white; font-weight: 1000;border-bottom: 2px solid white; display: inline-block;">Contact</h6>
        <p style="color: white;">
          <i class="bi bi-geo-alt-fill me-2" style="color: white;"></i>
          Varanasi, India
        </p>
        <p style="color: white;">
          <i class="bi bi-envelope-fill me-2" style="color: white;"></i>
          <a href="mailto:info@samboutique.in" class="text-decoration-none" style="color: white;">info@samboutique.in</a>
        </p>
        <p style="color: white;">
          <i class="bi bi-phone-fill me-2" style="color: white;"></i>
          <a href="tel:+919305078697" class="text-decoration-none" style="color: white;">+91 9305078697</a>
        </p>
      </div>

    </div>

    <!-- Divider -->
    <hr class="my-4" style="border-color: #d8b4b4;"/>

    <!-- Copyright -->
    <div class="row align-items-center">
      <div class="col-md-7 col-lg-8">
        <p class="mb-0" style="color: white;">&copy; 2025 <strong>Sam Boutique</strong>. All rights reserved.</p>
      </div>
      
    </div>
  </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
