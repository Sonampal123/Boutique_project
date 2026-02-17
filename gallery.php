<?php
include'header.php';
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
  </style>

  <a href="contact_us.php" class="next-arrow-btn" aria-label="Go to Home">
    <i class="bi bi-arrow-right"></i>
  </a>
  <!-- Breadcrumb Section -->
  <section class="breadcrumb-section">
      <div class="container breadcrumb-content text-center position-relative" style="z-index:2;">
          <h2 class="mb-3 breadcrumb-title">Our Gallery Section</h2>
          <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center bg-transparent">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item"><a href="gallery.php">Gallery</a></li>
                  
              </ol>
          </nav>
      </div>
  </section>
 
  <!-- Gallery Hero Section with Animation -->
  <section class="gallery-hero position-relative py-5" style="background: linear-gradient(120deg, #fff0dc 60%, #fbeee6 100%);">
    <div class="container text-center">
      <h1 class="display-5 fw-bold mb-3 animate__animated animate__fadeInDown" style="color: #923535; font-family: 'Poppins', sans-serif;">
        Welcome to Our Gallery
      </h1>
      <p class="lead text-muted mb-4 animate__animated animate__fadeInUp" style="max-width: 600px; margin: 0 auto;">
        Explore our curated collection of designer outfits and handcrafted jewelry. Each piece tells a story of elegance and tradition.
      </p>
      <a href="#gallery" class="btn btn-lg px-4" id="viewCollectionBtn" style="background-color: #923535; color: #fff; font-weight: 500; border-radius: 30px; box-shadow: 0 2px 8px rgba(146,53,53,0.08); transition: background 0.2s;" onmouseover="this.style.backgroundColor='#b04a4a'" onmouseout="this.style.backgroundColor='#923535'">
        View Collection <i class="bi bi-arrow-down ms-2"></i>
      </a>
      <!-- Gallery Quick Filter Options (hidden by default) -->
      <div id="galleryFilters" class="d-flex justify-content-center gap-2 mt-3 flex-wrap" style="display: none;">
        <button class="btn btn-outline-secondary filter-btn" data-filter="all">All</button>
        <button class="btn btn-outline-secondary filter-btn" data-filter="dress">Dresses</button>
        <button class="btn btn-outline-secondary filter-btn" data-filter="sets">Sets</button>
        <button class="btn btn-outline-secondary filter-btn" data-filter="accessories">Accessories</button>
        <button class="btn btn-outline-secondary filter-btn" data-filter="interior">Interior</button>
      </div>
    </div>
  </section>
  
  <!-- Gallery Section with hover effect-->
  <section id="gallery" class="py-3" style="background-color: #fff8f0;">
    <div class="container">
      <h2 class="text-center mb-4" style="color: #923535; font-family: 'Poppins', sans-serif;">Our Gallery</h2>
      <p class="text-center text-muted mb-5">Discover our latest collections and handcrafted pieces.</p>
      
      <div class="row g-4 gallery-grid">
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="dress">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/21.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/21.jpg" class="card-img-top gallery-card-img" alt="Designer Dress 1"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="dress">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/22.jpeg" class="glightbox" data-gallery="gallery1">
              <img src="images/22.jpeg" class="card-img-top gallery-card-img" alt="Designer Dress 2"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="dress">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/57.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/57.jpg" class="card-img-top gallery-card-img" alt="Handcrafted Jewelry"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="dress">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/25.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/25.jpg " class="card-img-top gallery-card-img" alt="Boutique Collection"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>  
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="sets">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/images (2).jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/images (2).jpg" class="card-img-top gallery-card-img" alt="Traditional Wear"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="sets">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/26.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/26.jpg" class="card-img-top gallery-card-img" alt="Modern Outfits"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="sets">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/55.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/55.jpg" class="card-img-top gallery-card-img" alt="Statement Pieces" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="sets">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/images.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/images.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="interior">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/interior.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/interior.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="interior">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/interior1.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/interior1.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="interior">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/interior2.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/interior2.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="interior">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/interior3.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/interior3.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories" style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="accessories">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/accessories.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/accessories.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories"  style="object-fit:cover; min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="accessories">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/accessories1.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/accessories1.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="accessories">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/accessories2.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/accessories2.jpg" class="card-img-top gallery-card-img" alt="Fashion Accessories"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="accessories">
          <div class="card border-0 shadow-sm h-100">
            <a href="images/accessories.jpg" class="glightbox" data-gallery="gallery1">
              <img src="images/download.jpeg" class="card-img-top gallery-card-img" alt="Fashion Accessories"  style="object-fit:cover;  min-height:250px; max-height:320px;">
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- Lightbox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/js/glightbox.min.js"></script>
<script>
  const lightbox = GLightbox({
    selector: '.glightbox'
  });
</script>
 <script>
      // Show filter options when "View Collection" is clicked
      document.getElementById('viewCollectionBtn').addEventListener('click', function(e) {
      e.preventDefault();
      document.getElementById('galleryFilters').style.display = 'flex';
      document.getElementById('gallery').scrollIntoView({ behavior: 'smooth' });
      });
      // Gallery filter functionality
      document.querySelectorAll('.filter-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var filter = this.getAttribute('data-filter');
        document.querySelectorAll('.gallery-item').forEach(function(item) {
        if (filter === 'all' || item.getAttribute('data-category') === filter) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
        });
        // Highlight active filter
        document.querySelectorAll('.filter-btn').forEach(function(b) {
        b.classList.remove('active');
        });
        this.classList.add('active');
      });
      });
  </script>

<?php
include'footer.php';
?>







  