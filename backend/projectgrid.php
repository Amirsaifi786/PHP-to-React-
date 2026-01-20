<?php include 'header.php'; ?>
  <?php
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  $sql = "SELECT id, name,  image FROM product WHERE category = $id  ORDER BY id DESC";
  $result = $conn->query($sql);
  ?>
<style>
  /* .container {
      max-width: 1600px;
      margin: 0 auto;
      padding: 80px 20px;
    } */

  /* === Animated Title === */
  /* .title-section {
      text-align: center;
      margin-bottom: 80px;
    } */
  .animated-title {
    font-size: 4.5rem;
    font-weight: 700;
    letter-spacing: 8px;
    text-transform: uppercase;
  }

  .letter {
    display: inline-block;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s ease forwards;
  }

  .letter:nth-child(1) {
    animation-delay: 0s;
  }

  .letter:nth-child(2) {
    animation-delay: 0.06s;
  }

  .letter:nth-child(3) {
    animation-delay: 0.12s;
  }

  .letter:nth-child(4) {
    animation-delay: 0.18s;
  }

  .letter:nth-child(5) {
    animation-delay: 0.24s;
  }

  .letter:nth-child(6) {
    animation-delay: 0.30s;
  }

  .letter:nth-child(7) {
    animation-delay: 0.36s;
  }

  .letter:nth-child(8) {
    animation-delay: 0.42s;
  }

  .letter:nth-child(9) {
    animation-delay: 0.48s;
  }

  .letter:nth-child(10) {
    animation-delay: 0.54s;
  }

  .letter:nth-child(11) {
    animation-delay: 0.60s;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* === Grid Layout === */
  .portfolio-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 30px;
    padding: 0;
  }

  .project-card {
    position: relative;
    overflow: hidden;
    /* border-radius: 16px; */
    transition: all 0.4s ease;
    cursor: pointer;
    height: 220px;
  }



  .project-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
  }


  /* === FULL CENTERED TEXT OVERLAY === */
  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.4s ease;
    padding: 20px;
    text-align: center;
  }

  .project-card:hover .overlay {
    opacity: 1;
    background-color: #27252557;
  }

  .overlay h3 {
    font-size: 25px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #fff;
    /* text-shadow: 0 2px 10px rgba(0,0,0,0.6); */
    transform: translateY(20px);
    transition: transform 0.4s ease;
  }

  .project-card:hover .overlay h3 {
    transform: translateY(0);
  }

  /* Responsive */
  @media (max-width: 992px) {
    .animated-title {
      font-size: 3.5rem;
      letter-spacing: 4px;
    }

    .portfolio-grid {
      gap: 20px;
    }

    .overlay h3 {
      font-size: 1.8rem;
    }
  }

  @media (max-width: 600px) {
    .animated-title {
      font-size: 2.5rem;
    }

    .container {
      padding: 60px 15px;
    }

    .title-section {
      margin-bottom: 50px;
    }

    .overlay h3 {
      font-size: 1.5rem;
      letter-spacing: 2px;
    }
  }
</style>


<div class="container pb-4">

  <!-- Animated Title -->
  <div class="title-section">
    <h1 class="animated-title loadanimation">
      <!-- <span class="letter">R</span><span class="letter">E</span><span class="letter">S</span><span class="letter">I</span><span class="letter">D</span><span class="letter">E</span><span class="letter">N</span><span class="letter">T</span><span class="letter">I</span><span class="letter">A</span><span class="letter">L</span> -->
   RESIDENTIAL
    </h1>
  </div>



  <section class="portfolio-section">
    <div class="container">
      <div class="portfolio-grid">

        <?php if ($result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <a href="projectdetail.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="project-card">
              <img src="admin/image/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
              <div class="overlay">
                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
              </div>
            </a>
          <?php endwhile; ?>
        <?php else: ?>
          <p>No projects found in this category.</p>
        <?php endif; ?>

      </div>
    </div>
  </section>

  <?php $conn->close(); ?>

</div>

<script>
  // Optional: Trigger animation on load
  window.addEventListener('load', () => {
    document.querySelectorAll('.letter').forEach(letter => {
      letter.style.animationPlayState = 'running';
    });
  });
</script>

<?php include 'footer.php'; ?>