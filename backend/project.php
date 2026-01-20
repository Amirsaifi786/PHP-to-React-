<?php include 'header.php'; ?>
<?php
$sql = "SELECT * FROM `category` WHERE `status` = '1' ORDER BY `status` DESC";
$result = $conn->query($sql);
?>
<style>
  /* SECTION TITLE */
  .projects-section {
    text-align: center;
    padding: 80px 20px;
  }

  /* GRID LAYOUT */
  .projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 30px;
    justify-items: center;
  }

  .project-card {
    text-decoration: none;
    color: var(--text-dark);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .project-image {
    width: 100%;
    /* border-radius: 12px; */
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    height: 350px;
  }

  .project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    height: 350px;
  }

  .project-card:hover .project-image img {
    transform: scale(1.08);
  }

  .project-name {
    margin-top: 15px;
    font-weight: 600;
    font-size: 18px;
    letter-spacing: 1px;
  }






  /* Animation effects */
  /* .animated-element {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 1s forwards;
  }

  .delay-200 {
    animation-delay: 0.2s;
  }

  .delay-400 {
    animation-delay: 0.4s;
  }

  @keyframes fadeUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  } */

  /* Typing animation for "Hello" */
  .typeout-text {
    color: #fff;
    font-weight: 600;
  }

  .typed-cursor {
    display: inline-block;
    /* animation: blink 0.7s infinite; */
  }

  @keyframes blink {
    50% {
      opacity: 0;
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .cta-main-heading {
      font-size: 2rem;
    }

    .cta-sub-heading {
      font-size: 1rem;
    }
  }
</style>
<section class="projects-section">
  <div class="container">
    <div class="animated-title-wrapper">
      <h1 class="section-title loadanimation show">Our Projects</h1>
    </div>
    <div class="projects-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <a href="projectgrid.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="project-card loadanimation">
            <div class="project-image">
              <img src="admin/image/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?> Projects Image">
            </div>
            <h2 class="project-name"><?php echo strtoupper(htmlspecialchars($row['name'])); ?></h2>
          </a>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No categories found.</p>
      <?php endif; ?>
      <?php $conn->close(); ?>

    </div>
  </div>

</section>


<section class="cta-section " >
    <div class="cta-overlay"></div>
    <div class="cta-container">

        <div class="cta-heading-group animated-element">
            <h1 class="cta-main-heading">
                Have a project in mind?
            </h1>
        </div>

        <div class="cta-heading-group animated-element delay-200">
            <h2 class="cta-sub-heading">
                Do not hesitate to say
                <span class="typeout-text">Hello</span>
                <span class="typed-cursor">|</span>
            </h2>
        </div>

        <div class="cta-button-wrapper animated-element delay-400">
            <a href="appointment.php" class="cta-button">
                <span class="button-text">Request An Appointment</span>
                <span class="button-icon-box">
                    <svg viewBox="1.25 1.25 7 7" aria-hidden="true" width="7px" height="7px">
                        <polygon points="1.25,1.25 1.25,2.25 6.543,2.25 1.25,7.543 1.958,8.25 7.25,2.957 7.25,8.25 8.25,8.25 8.25,1.25 8.25,1.25 "></polygon>
                    </svg>
                </span>
            </a>
        </div>

    </div>
</section>




<?php include 'footer.php'; ?>