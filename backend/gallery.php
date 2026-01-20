<?php include 'header.php'; ?>
<style>
/* --- Filter Controls Styling (Minor Tweaks) --- */
.filter-controls {
    text-align: center;
    margin-bottom: 40px;
    /* Use flexbox to manage button wrapping on small screens */
    display: flex;
    flex-wrap: wrap; 
    justify-content: center;
    gap: 10px; /* Space between buttons */
}

.filter-btn {
    background-color: transparent;
    color: var(--color-secondary, #6c757d); /* Added fallback colors */
    border: 2px solid var(--color-secondary, #6c757d);
    padding: 7px 10px; /* Slightly reduced padding */
    margin: 0; /* Removed margin-5 to rely on gap in flexbox */
    cursor: pointer;
    font-size: 14px; /* Slightly smaller font for mobile */
    font-weight: 600;
    border-radius: 50px; /* Pill-shaped button for a modern look */
    transition: all 0.3s ease;
    text-transform: uppercase;
    /* Added to prevent buttons from being too wide */
    white-space: nowrap; 
}

.filter-btn:hover {
     color: #ffff;
    border-color: #ffff;
     background-color: #000000;
}

.filter-btn.active {
    background-color: #000000;
    color: #ffff;
    border-color:  #ffff;
}

/* --- Gallery Grid Layout --- */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px; /* Increased gap for better spacing */
    transition: all 0.6s ease-in-out;
    
    /* 💥 CRITICAL FIX: Removed fixed margins and used padding for container */
    max-width: 1200px; /* Optional: Set a max width */
    margin: 0 auto; /* Center the grid */
    padding: 0 20px; /* Added horizontal padding for safe spacing */
}

/* --- Gallery Item & Hover Effect (Minor Tweaks) --- */
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 12px; /* Slightly larger border radius */
    
    /* Using a fixed aspect ratio for consistent image size */
    padding-bottom: 75%; /* 4:3 Aspect Ratio (100% is 1:1) */
    height: 0;
    cursor: pointer;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); /* Stronger, softer shadow */
}

.gallery-item img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease-out, filter 0.4s ease-out; /* Added transitions */
    filter: brightness(95%); /* Subtle effect even when not hovered */
}

.gallery-item:hover img {
    filter: brightness(105%); /* Slightly brighter on hover */
    transform: scale(1.03); /* Smaller scale effect for smoothness */
}
.gallery-item.hidden {
    display: none;
}

/* --- Overlay Styling (Minor Tweaks) --- */
.overlay {
    /* Style remains good, just ensure z-index is high */
    z-index: 2; 
}
.overlay {
    background-color: rgb(255 254 254 / 2%);   
}
.item-title1 {
    font-size: 1.1rem; /* Slightly smaller title */
    letter-spacing: 1px;
}

/* --- Responsive Adjustments --- */

/* 💻 Tablet View (991px and below) */
@media (max-width: 991px) {
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr); /* 2 Columns */
        gap: 20px;
        padding: 0 15px; /* Adjust padding */
    }
    
    .gallery-item {
        padding-bottom: 65%; /* Adjust aspect ratio for a taller look on tablets */
        border-radius: 10px;
    }

    .main-title {
        font-size: 2.5em; /* Smaller header */
    }
}

/* 📱 Mobile View (575px and below) */
@media (max-width: 575px) {
    .gallery-grid {
        grid-template-columns: 1fr; /* 1 Column Stacked */
        gap: 15px; /* Smaller gap */
        padding: 0 10px;
    }
    
    .gallery-item {
        /* Full width, 4:3 ratio for a nice large image */
        padding-bottom: 75%; 
        border-radius: 8px;
    }

    /* Filters: Ensure they wrap attractively */
    .filter-controls {
        padding: 0 10px;
        margin-bottom: 30px;
        /* Buttons will wrap naturally due to flex-wrap: wrap; */
    }

    .filter-btn {
        font-size: 13px;
        padding: 8px 12px;
    }
}

</style>

<section class="gallery-section section-content-boxed" style="padding-bottom:300px;">
    <div class="page-header">
        <div class="header-inner">
            <h1 class="main-title loadanimation">
                OUR Gallery
            </h1>
        </div>
    </div>
    <div class="container-inner">
        <div class="filter-controls">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="design">Web Design</button>
            <button class="filter-btn" data-filter="architecture">Architecture</button>
            <button class="filter-btn" data-filter="interior">Interior</button>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item" data-category="design">
                <img src="assets/images/services/imgi_9_17.jpg" alt="Web Design Project 1">
                <div class="overlay">
                    <p class="item-title1">Minimalist Website</p>
                </div>
            </div>

            <div class="gallery-item" data-category="architecture">
                <img src="assets/images/services/imgi_9_17.jpg" alt="Architecture Project 1">
                <div class="overlay">
                    <p class="item-title1">Modern Residence</p>
                </div>
            </div>

            <div class="gallery-item" data-category="interior">
                <img src="assets/images/services/imgi_18_9.jpg" alt="Interior Project 1">
                <div class="overlay">
                    <p class="item-title1">Office Space</p>
                </div>
            </div>

            <div class="gallery-item" data-category="design">
                <img src="assets/images/services/imgi_19_1.jpg" alt="Web Design Project 2">
                <div class="overlay">
                    <p class="item-title1">E-commerce UI</p>
                </div>
            </div>

            <div class="gallery-item" data-category="architecture">
                <img src="assets/images/services/imgi_20_2.jpg" alt="Architecture Project 2">
                <div class="overlay">
                    <p class="item-title1">Skyscraper Model</p>
                </div>
            </div>

            <div class="gallery-item" data-category="interior">
                <img src="assets/images/services/imgi_9_17.jpg" alt="Interior Project 2">
                <div class="overlay">
                    <p class="item-title1">Living Room</p>
                </div>
            </div>
        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                const filterValue = button.getAttribute('data-filter');
                galleryItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');

                    if (filterValue === 'all' || itemCategory === filterValue) {
                        item.classList.remove('hidden');
                        item.style.display = 'block';

                    } else {
                        item.classList.add('hidden');
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
    
</script>



<?php include 'footer.php'; ?>