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
     #boutique-services .card {
      transition: transform 0.25s cubic-bezier(.4,2,.6,1), box-shadow 0.25s;
    }
    #boutique-services .card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 8px 32px rgba(146,53,53,0.15), 0 1.5px 6px rgba(0,0,0,0.07);
      z-index: 2;
    }
    #boutique-services .card-body i {
      transition: color 0.25s;
    }
    #boutique-services .card:hover .bi-person-bounding-box { color: #c2185b !important; }
    #boutique-services .card:hover .bi-stars { color: #f1c40f !important; }
    #boutique-services .card:hover .bi-house-heart { color: #1abc9c !important; }
    #boutique-services .card:hover .bi-truck { color: #2874a6 !important; }
    #boutique-services .card:hover .bi-gem { color: #7d3c98 !important; }
    #boutique-services .card:hover .bi-arrow-repeat { color: #c0392b !important; }
</style>


  <a href="gallery.php" class="next-arrow-btn" aria-label="Go to Home">
    <i class="bi bi-arrow-right"></i>
  </a>


  <!-- Breadcrumb Section -->
  <section class="breadcrumb-section">
      <div class="container breadcrumb-content text-center position-relative" style="z-index:2;">
          <h2 class="mb-3 breadcrumb-title"> know our services</h2>
          <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center bg-transparent">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item"><a href="services.php">services</a></li>
                  
              </ol>
          </nav>
      </div>
  </section>

  <!--services section-->
  <section class="py-5" id="services" style="background-color: #FFF0DC;">
    <div class="container">
      <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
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

  <!-- Animated Counters Section -->
  <section class="py-5" style="background-color: #fff0f3;" id="counters">
    <div class="container text-center">
      <div class="row g-4">
        <div class="col-md-3">
          <div class="p-4 bg-white rounded shadow-sm">
            <h2 class="display-6 fw-bold" style="color: #923535;" data-count="500">0</h2>
            <p class="text-muted mt-2">Happy Clients</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-4 bg-white rounded shadow-sm">
            <h2 class="display-6 fw-bold" style="color: #923535;" data-count="1200">0</h2>
            <p class="text-muted mt-2">Custom Orders</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-4 bg-white rounded shadow-sm">
            <h2 class="display-6 fw-bold" style="color: #923535;" data-count="100">0</h2>
            <p class="text-muted mt-2">Dresses Collections</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="p-4 bg-white rounded shadow-sm">
            <h2 class="display-6 fw-bold" style="color: #923535;" data-count="50">0</h2>
            <p class="text-muted mt-2">Awards & Features</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Boutique Services Section -->
  <section class="py-5" id="boutique-services" style="background-color: #fff7fa;">
    <div class="container">
      <h2 class="text-center fw-bold mb-5" style="font-family: 'Dancing Script', cursive; font-size: 2.3rem; color: #923535;">
        Our Boutique Services
      </h2>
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
              <i class="bi bi-stars display-5 mb-3" style="color: #f7b731;"></i>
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
        
        <!-- Service 6 -->
        <div class="col-md-6 col-lg-4">
          <a href="return&exchange.php" class="text-decoration-none"></a>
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

  <script> 
    const counters = document.querySelectorAll('[data-count]');
    counters.forEach(counter => {
      const updateCount = () => {
        const target = +counter.getAttribute('data-count');
        const count = +counter.innerText;
        const increment = target / 200;
        if (count < target) {
          counter.innerText = Math.ceil(count + increment);
          setTimeout(updateCount, 10);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    }); 
  </script>
  
<?php
include'footer.php'
?>