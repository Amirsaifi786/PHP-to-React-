<?php include 'header.php'; ?>
<style>
    /* -------------------------------------- */
    /* 1. Base Styles & Layout Helpers        */
    /* -------------------------------------- */


    .section-content-boxed {
        width: 100%;
        padding: 60px 0;
    }

    .container-inner {
        width: 100%;
        max-width: var(--max-width);
        margin-left: auto;
        margin-right: auto;
        padding: 0 20px;
    }

    /* Flexbox for the Service Content (Alternating Text/Image Sections) */
    .content-columns {
        display: flex;
        gap: 40px;
        align-items: center;
        /* Vertically align text and image */
    }

    .column-content,
    .column-image {
        flex-basis: 50%;
        /* Equal width columns on desktop */
    }

    /* Layout Reversal for Alternating Sections (Image on Left, Content on Right) */
    .columns-reverse-desktop {
        flex-direction: row-reverse;
    }


    /* -------------------------------------- */
    /* 3. Service Grid Section Styling        */
    /* -------------------------------------- */
    .service-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        /* 4 columns on desktop */
        gap: 30px;
        /* Space between grid items */
    }

    .service-grid-item {
        text-align: center;
        padding: 15px;
        background-color: #fff;
        border-radius: 8px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-grid-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .service-grid-item img {
        max-width: 100%;
        height: 180px;
        /* Fixed height for images */
        object-fit: cover;
        /* Ensures images cover the area without distortion */
        border-radius: 4px;
        margin-bottom: 20px;
        filter: grayscale(20%);
        /* Slightly desaturate images */
        transition: filter 0.3s ease;
    }

    .service-grid-item:hover img {
        filter: grayscale(0%);
        /* Full color on hover */
    }

    .grid-item-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .grid-item-description {
        font-size: 0.95rem;
        color: var(--color-text-light);
        line-height: 1.5;
    }


    /* -------------------------------------- */
    /* 4. Individual Service Item Styling     */
    /* -------------------------------------- */

    .service-title {
        font-size: 40px;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 25px;
        text-transform: uppercase;
        line-height: 1.2;
        font-family: var(--font-heading);
    }

    .service-description {
        font-size: 16px;
        color: var(--color-secondary);
        line-height: 1.6;
    }

    .column-image img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 8px;
        /* Optional: adds a nice touch */
        object-fit: cover;
    }


    /* -------------------------------------- */
    /* 5. CTA/Footer Placeholder              */
    /* -------------------------------------- */

    .section-cta-placeholder {
        min-height: 300px;
        background: url('https://placehold.co/1920x300') no-repeat center center/cover;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 60px;
    }

    /* -------------------------------------- */
    /* 6. Responsiveness                      */
    /* -------------------------------------- */
    /* -------------------------------------- */
    /* 6. Responsiveness (Refined)            */
    /* -------------------------------------- */

    /* --- Tablet & Smaller Laptop Adjustments (Max 991px) --- */
    @media (max-width: 991px) {

        /* Main Layout Stacking */
        .content-columns {
            flex-direction: column;
            gap: 30px;
        }

        .column-content,
        .column-image {
            flex-basis: 100%;
            /* Take up full width */
        }

        /* CRITICAL FIX: Ensure the "Image on Left" section reverts to "Image on Top" on mobile. */
        /* By default, content-columns is 'column'. 'columns-reverse-desktop' needs to be reset 
       to prevent the image from being pushed below the text on mobile. */
        .columns-reverse-desktop {
            flex-direction: column;
        }

        /* Grid Layout */
        .service-grid {
            grid-template-columns: repeat(2, 1fr);
            /* 2 Columns on Tablet */
            gap: 25px;
        }

        /* Typography Adjustments */
        .main-title {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .service-title {
            font-size: 36px;
            margin-top: 0;
            /* Remove top margin if the image was above it */
            margin-bottom: 20px;
        }

        .section-content-boxed {
            padding: 40px 0;
            /* Reduced vertical padding */
        }

        .intro-text {
            font-size: 15px;
        }
    }

    /* --- Mobile Phone Adjustments (Max 575px) --- */
    @media (max-width: 575px) {

        /* Global Padding */
        .container-inner {
            padding: 0 15px;
            /* Tighter padding for very small screens */
        }

        /* Main Titles */
        .main-title {
            font-size: 36px;
        }

        .service-title {
            font-size: 28px;
        }

        .intro-text {
            font-size: 10px;
        }

        /* Service Grid Stacking */
        .service-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        /* Service Item Image Sizing */
        .service-grid-item img {
            height: 200px;
            /* Slightly taller image on mobile to look better stacked */
        }

        /* Content/Text Spacing */
        .service-description {
            font-size: 15px;
        }

        /* Intro Section Padding */
        .section-intro {
            padding: 50px 0;
            /* Reduced intro padding */
        }
    }

    .intro-text {
        font-size: 25px;
        padding-bottom: 87px;
        font-weight: 300;
    }
</style>

<section class="section-intro">
    <div class="container">
        <div class="animated-title-wrapper">
            <h1 class="section-title loadanimation show">Our Services</h1>
        </div>
        <p class="intro-text pb-1">
            “At Bhardwaj Architech associates, we provide comprehensive solutions in residential and interior design, structural engineering, landscaping, construction, real estate, and MEP design, delivering quality, innovation, and precision in every project.”
        </p>
    </div>
</section>
<?php
$sql = "SELECT name, description, subdescription, image FROM service";
$result = $conn->query($sql);
?>
<section class="service-grid-section section-content-boxed">
    <div class="container">
        <div class="service-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="service-grid-item">
                        <img src="admin/image/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <h3 class="grid-item-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="grid-item-description"><?php echo $row['description']; ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No services found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
$result2 = $conn->query($sql);
?>
<section class="service-item pt-4">
    <div class="container">
        <div class="animated-title-wrapper">
            <h1 class="section-title loadanimation show">Our Services</h1>
        </div>

        <p class="intro-text">
            “At Bhardwaj Architech Associates, we provide comprehensive solutions in residential and interior design, structural engineering, landscaping, construction, real estate, and MEP design, delivering quality, innovation, and precision in every project.”
        </p>

        <?php if ($result2->num_rows > 0): ?>
            <?php while ($row1 = $result2->fetch_assoc()): ?>
                <div class="row flex p-3">
                    <div class="column-content">
                        <h2 class="service-title loadanimation"><?php echo htmlspecialchars($row1['name']); ?></h2>
                        <p class="service-description">
                            <?php echo $row1['subdescription']; ?>
                        </p>
                    </div>
                    <div class="column-image">
                        <img src="admin/image/<?php echo htmlspecialchars($row1['image']); ?>" alt="<?php echo htmlspecialchars($row1['name']); ?>">
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No service details available.</p>
        <?php endif; ?>
    </div>
</section>
<section class="cta-section " style="background-image: url('assets/images/services/imgi_13_16.jpg');">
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