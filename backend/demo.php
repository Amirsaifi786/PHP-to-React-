<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Architectural Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #0a0a0a;
      color: #fff;
      line-height: 1.6;
    }
    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 60px 20px;
    }
    .header {
      text-align: center;
      margin-bottom: 60px;
    }
    .header h1 {
      font-size: 3rem;
      font-weight: 600;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }
    .header p {
      font-size: 1.1rem;
      color: #ccc;
      max-width: 600px;
      margin: 0 auto;
    }
    .portfolio-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      grid-gap: 30px;
      grid-auto-rows: 250px; /* Base height for masonry feel */
    }
    .grid-item {
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      cursor: pointer;
    }
    .grid-item:hover {
      transform: scale(1.02);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    }
    .grid-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .grid-item:hover img {
      transform: scale(1.1);
    }
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.8));
      opacity: 0;
      transition: opacity 0.4s ease;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 30px;
      text-align: left;
    }
    .grid-item:hover .overlay {
      opacity: 1;
    }
    .overlay h3 {
      font-size: 1.4rem;
      font-weight: 600;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }
    .overlay p {
      font-size: 0.95rem;
      color: #ddd;
      margin-bottom: 20px;
    }
    .view-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #fff;
      color: #000;
      padding: 10px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s ease;
    }
    .view-btn:hover {
      background: #ffcc00;
    }
    /* Lightbox Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.9);
      z-index: 1000;
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      max-width: 90%;
      max-height: 90%;
      position: relative;
    }
    .modal img {
      width: 100%;
      height: auto;
      border-radius: 8px;
    }
    .close {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 3rem;
      color: #fff;
      cursor: pointer;
    }
    /* Responsive */
    @media (max-width: 768px) {
      .header h1 { font-size: 2rem; }
      .portfolio-grid {
        grid-template-columns: 1fr;
        grid-gap: 20px;
        grid-auto-rows: 200px;
      }
      .overlay { padding: 20px; }
    }
    @media (max-width: 480px) {
      .container { padding: 40px 15px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <header class="header">
      <h1>Portfolio</h1>
      <p>Explore our latest architectural projects, from residential havens to bold commercial spaces.</p>
    </header>

    <div class="portfolio-grid">
      <div class="grid-item" onclick="openModal('assets/images/about/2-photo-300x300.jpg', 'Urban Tower', 'A 45-story mixed-use development in the city center, blending modern aesthetics with sustainable design.')">
        <img src="assets/images/about/2-photo-300x300.jpg" alt="Urban Tower">
        <div class="overlay">
          <h3>Urban Tower</h3>
          <p>A 45-story mixed-use development in the city center, blending modern aesthetics with sustainable design.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/about/2-photo-300x300.jpg', 'Urban Tower', 'A 45-story mixed-use development in the city center, blending modern aesthetics with sustainable design.')">View Project →</a>
        </div>
      </div>

      <div class="grid-item" onclick="openModal('assets/images/about/2-photo-300x300.jpg', 'Coastal Villa', 'Luxury waterfront residence featuring open-plan living and eco-friendly materials.')">
        <img src="assets/images/about/2-photo-300x300.jpg" alt="Coastal Villa">
        <div class="overlay">
          <h3>Coastal Villa</h3>
          <p>Luxury waterfront residence featuring open-plan living and eco-friendly materials.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/about/2-photo-300x300.jpg', 'Coastal Villa', 'Luxury waterfront residence featuring open-plan living and eco-friendly materials.')">View Project →</a>
        </div>
      </div>

      <div class="grid-item" onclick="openModal('assets/images/about/2-photo-300x300.jpg', 'Modern Loft', 'Industrial-chic interior renovation with custom millwork and natural light optimization.')">
        <img src="assets/images/about/2-photo-300x300.jpg" alt="Modern Loft">
        <div class="overlay">
          <h3>Modern Loft</h3>
          <p>Industrial-chic interior renovation with custom millwork and natural light optimization.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/about/2-photo-300x300.jpg', 'Modern Loft', 'Industrial-chic interior renovation with custom millwork and natural light optimization.')">View Project →</a>
        </div>
      </div>

      <div class="grid-item" onclick="openModal('assets/images/about/2-photo-300x300.jpg', 'Eco Office Park', 'Sustainable corporate campus with green roofs and biophilic design elements.')">
        <img src="assets/images/about/2-photo-300x300.jpg" alt="Eco Office Park">
        <div class="overlay">
          <h3>Eco Office Park</h3>
          <p>Sustainable corporate campus with green roofs and biophilic design elements.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/about/2-photo-300x300.jpg', 'Eco Office Park', 'Sustainable corporate campus with green roofs and biophilic design elements.')">View Project →</a>
        </div>
      </div>

      <div class="grid-item" onclick="openModal('assets/images/portfolio/residential-2.jpg', 'Mountain Retreat', 'Rustic-modern cabin nestled in the Rockies, emphasizing passive solar and local stone.')">
        <img src="assets/images/portfolio/residential-2.jpg" alt="Mountain Retreat">
        <div class="overlay">
          <h3>Mountain Retreat</h3>
          <p>Rustic-modern cabin nestled in the Rockies, emphasizing passive solar and local stone.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/portfolio/residential-2.jpg', 'Mountain Retreat', 'Rustic-modern cabin nestled in the Rockies, emphasizing passive solar and local stone.')">View Project →</a>
        </div>
      </div>

      <div class="grid-item" onclick="openModal('assets/images/portfolio/interior-2.jpg', 'Urban Penthouse', 'High-end apartment redesign with panoramic views and smart home integration.')">
        <img src="assets/images/portfolio/interior-2.jpg" alt="Urban Penthouse">
        <div class="overlay">
          <h3>Urban Penthouse</h3>
          <p>High-end apartment redesign with panoramic views and smart home integration.</p>
          <a href="#" class="view-btn" onclick="event.preventDefault(); openModal('assets/images/portfolio/interior-2.jpg', 'Urban Penthouse', 'High-end apartment redesign with panoramic views and smart home integration.')">View Project →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Lightbox Modal -->
  <div id="modal" class="modal" onclick="closeModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
      <span class="close" onclick="closeModal()">&times;</span>
      <img id="modalImg" src="" alt="">
      <div style="text-align: center; padding: 20px;">
        <h2 id="modalTitle"></h2>
        <p id="modalDesc"></p>
      </div>
    </div>
  </div>

  <script>
    function openModal(imgSrc, title, desc) {
      const modal = document.getElementById('modal');
      const modalImg = document.getElementById('modalImg');
      const modalTitle = document.getElementById('modalTitle');
      const modalDesc = document.getElementById('modalDesc');
      modal.style.display = 'flex';
      modalImg.src = imgSrc;
      modalTitle.textContent = title;
      modalDesc.textContent = desc;
    }
    function closeModal() {
      document.getElementById('modal').style.display = 'none';
    }
    // Close on Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeModal();
    });
  </script>
</body>
</html>