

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
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css" rel="stylesheet" />
   <style>
      .nav-hover:hover, .nav-hover:focus {
        color: #000 !important;
        transition: color 0.2s;
      }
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
</head> 
<body>
  <marquee class="sticky-top"
  style="background-color: #923535; color: #fff; padding: 10px 0; font-size: 1.1rem; letter-spacing: 1px;"
  onmouseover="this.stop();" 
  onmouseout="this.start();"
>
  Welcome to Sam Boutique – Discover handcrafted designer wear, custom tailoring, and exclusive collections for every occasion! Visit us in Varanasi or contact us for personalized styling and try-at-home services.
</marquee>
  <!-- Header --> 
  <header class="sticky-top">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center flex-wrap py-3">
      <!-- Logo -->
      <button onclick=location.href = "index.php" class="btn btn-link p-0 m-0" style="background-color: transparent; border: none;">
      <img src="images/logo.png" width="150" height="auto" alt="Logo"></button>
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
          </div>  
        </nav>
      </nav>
      </div>
    </div>
  </header>