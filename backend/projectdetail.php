<?php include 'header.php';

?>
<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT id, name, image FROM product WHERE id = $id ORDER BY id DESC";
$result = $conn->query($sql);
$pro = $result->fetch_assoc();
?>

<style>
  .swiper-slide {
    opacity: 1 !important;
}
  .project-detail-page {
    position: relative;
    width: 100%;
    overflow: hidden;
    z-index: 1;
  }

  .hero-slider {
    width: 100%;
    height: 70vh;
    position: relative;
    padding-left: 8%;
    padding-right: 8%;
  }

  .swiper {
    width: 100%;
    height: 100%;
  }

  .swiper-slide {
    position: relative;
    width: 100%;
    height: 100%;
  }

  .slide-bg {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  /* ===== PROJECT META SECTION ===== */
  .project-meta {
    background: #fff;
    /* padding: 80px 20px; */
    position: relative;
    z-index: 2;
    text-align: center;
    margin-top: 0;
  }

  .gallery-title {
    font-size: 32px;
    font-weight: 600;
    margin-bottom: 40px;
    color: #222;
    text-transform: uppercase;
  }

  .meta-item {
    margin-left: 5px;
    margin-right: 5px;
  }

  .meta-item h4 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
  }

  .meta-item p {
    font-size: 16px;
    color: #555;
    margin: 0;
  }

  /* ===== RESPONSIVE FIX ===== */
  @media (max-width: 768px) {
    .hero-slider {
      height: 60vh;
    }

    .project-meta {
      padding: 50px 15px;
    }

    .gallery-title {
      font-size: 26px;
      margin-bottom: 25px;
    }

    .meta-item h4 {
      font-size: 16px;
    }

    .meta-item p {
      font-size: 15px;
    }

  }


  /* === GALLERY SLIDER === */
  .gallery-section {
    padding: 80px 0;
  }

  .gallery-title {
    text-align: left;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 60px;
    letter-spacing: 4px;
    text-transform: uppercase;
  }

  .gallery-title1 {
    text-align: center;
    font-size: 3.0rem;
    font-weight: 700;
    margin-bottom: 60px;
    letter-spacing: 4px;
    /* text-transform: uppercase; */
  }

  .gallery-slider .swiper-slide {
    padding: 0 0px;
    
  }
  
  .gallery-slider .swiper-slide {
    margin-right: 0px !important;
      width: 35.35% !important;
  }
 
  .gallery-slider img {
    width: 100%!important;
    height: 390px;
    /* object-fit: cover; */
    /* border-radius: 12px; */
    transition: transform 0.4s ease;
    cursor: pointer;
  }

  /* .gallery-slider img:hover {
    transform: scale(1.05);
  } */


  /* === RESPONSIVE === */
  @media (max-width: 992px) {

    .gallery-title {
      font-size: 2.8rem;
    }
  }

  @media (max-width: 600px) {

 .projectslide {
      width: 300px !important;
    }
    .gallery-slider img {
      height: 200px;
    }
  }
      @media (max-width: 580px) {
 .gallery-title {
      font-size: 20px;
    }
      }


  .slide-bg {
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transform: scale(1.2);
    /* start zoomed in */
    animation: zoomOut 10s ease-in-out forwards;
  }

  /* ===== ZOOM OUT ANIMATION ===== */
  @keyframes zoomOut {
    0% {
      transform: scale(1.2);
    }

    100% {
      transform: scale(1);
    }
  }

  /* ===== RESPONSIVE FIX ===== */
  @media (max-width: 768px) {
    
  .projectslide {
      width: 250px !important;
    }
    .hero-slider {
      height: 60vh;
    }

    .slide-bg {
      animation-duration: 6s;
      /* faster zoom on mobile */
    }
  }
</style>


<section class="project-detail-page">
  <div class="container-fluid p-0">
    <div class="hero-slider">
      <div class="swiper">
        <div class="swiper-wrapper">
          <?php if (!empty($pro['image'])): ?>
            <div class="swiper-slide">
              <div class="slide-bg" style="background-image: url('admin/image/<?php echo htmlspecialchars($pro['image']); ?>');"></div>
            </div>
          <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
</section>


<section class="project-meta">
  <div class="container">

    <?php if (!empty($pro['name'])): ?>
      <h2 class="gallery-title1 mb-2 loadanimation"><?php echo htmlspecialchars($pro['name']); ?></h2>
    <?php endif; ?>

    <div class="row d-flex justify-content-center">
      <div class="col-md-3 meta-item">
        <h4>Client:</h4>
        <p>Mr. Ahmed</p>
      </div>
      <div class="col-md-3 meta-item">
        <h4>Theme:</h4>
        <p>Modern Luxury</p>
      </div>
      <div class="col-md-3 meta-item">
        <h4>Location:</h4>
        <p>DHA Phase 8, Karachi</p>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY SECTION -->
<section class="gallery-section pt-1">
  <div class="container">
    <h2 class="section-title loadanimation">Gallery</h2>

    <div class="gallery-slider">
      <div class="swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_1-Photo-2.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_1-Photo-2-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_2-Photo-2-1.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_2-Photo-2-1-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_2-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_2-Photo-3-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_3-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_3-Photo-3-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_4-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_4-Photo-3-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_5-Photo-2.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_5-Photo-2-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_6-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_6-Photo-3-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_7-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_7-Photo-3-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_8-Photo-1.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_8-Photo-1-650x650.jpg" alt="">
            </a>
          </div>
          <div class="swiper-slide projectslide">
            <a href="https://bukhariassociates.com/wp-content/uploads/2025/02/1_9-Photo-3.jpg" data-lightbox="gallery">
              <img src="https://bukhariassociates.com/wp-content/uploads/2025/02/1_9-Photo-3-650x650.jpg" alt="">
            </a>
          </div>

        </div>
        <div class=" arch-slider-prev ">←</div>
        <div class=" arch-slider-next">→</div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>
</section>


<!-- Swiper.js -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Lightbox2 (optional, for popup) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<script>
  // Hero Slider
  new Swiper('.hero-slider .swiper', {
    loop: true,
    autoplay: {
      delay: 7000,
      disableOnInteraction: false
    },
    effect: 'fade',
    fadeEffect: {
      crossFade: true
    },
    pagination: {
      el: '.hero-slider .swiper-pagination',
      clickable: true
    },
    speed: 1200,
  });

  // Gallery Slider
  new Swiper('.gallery-slider .swiper', {
    loop: true,
    slidesPerView: 3,
    spaceBetween: 20,
    centeredSlides: false,
    autoplay: {
      delay: 5000
    },
    navigation: {
      nextEl: '.gallery-slider .arch-slider-next',
      prevEl: '.gallery-slider .arch-slider-prev',
    },
    pagination: {
      el: '.gallery-slider .swiper-pagination',
      clickable: true
    },
    breakpoints: {
      320: {
        slidesPerView: 1
      },
      768: {
        slidesPerView: 2
      },
      1024: {
        slidesPerView: 3
      }
    }
  });
</script>

<?php include 'footer.php'; ?>