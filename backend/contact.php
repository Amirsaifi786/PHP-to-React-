<?php include 'header.php'; ?>
<style>
    /* Basic Reset and Variables */
    :root {
        --primary-color: #000;
        --secondary-color: #fff;
        --accent-color: #4CAF50;
        --text-color-light: #fff;
        --text-color-dark: #333;
        --grey-text: #666;
        --form-bg-dark: #1a1a1a;
    }

    .contact-section {
        padding: 60px 0;
        font-family: sans-serif;
        background-color: var(--secondary-color);
    }

    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .contact-column {
        flex: 1;
        min-width: 300px;
        padding: 50px;
    }

    /* Left Column Styling */
    .contact-info-column {
        background-color: var(--secondary-color);
        /* White background for left column */
        color: var(--text-color-dark);
    }

    /* Right Column (Form) Styling */
    .contact-form-column {
        background-color: var(--form-bg-dark);
        /* Dark/Black background for the form section */
        color: var(--text-color-light);
    }


    .main-heading {
        font-size: 4em;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.1;
        color: var(--primary-color);
    }

    .sub-heading {
        font-size: 1.2em;
        font-weight: 400;
        margin-bottom: 30px;
        color: var(--grey-text);
    }

    .call-heading {
        font-size: 1em;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 5px;
        font-weight: 600;
        color: var(--primary-color);
    }

    .phone-number {
        font-size: 2em;
        font-weight: 700;
        margin-bottom: 30px;
        color: var(--primary-color);
    }

    .spacer {
        height: 40px;
        /* Visual separation */
    }

    /* CTA Button Styling */
    .cta-button {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        text-transform: uppercase;
        font-weight: 700;
        padding: 12px 25px;
        border: 2px solid var(--primary-color);
        color: var(--primary-color);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .cta-button:hover {
        background-color: var(--primary-color);
        color: var(--secondary-color);
    }

    .button-icon {
        width: 25px;
        height: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: var(--primary-color);
        margin-left: 15px;
        transition: background-color 0.3s ease;
    }

    .cta-button:hover .button-icon {
        background-color: white;

    }

    .button-icon svg {
        fill: #ffff;
        width: 7px;
        height: 7px;
        transition: transform 0.3s ease;
    }

    .cta-button:hover .button-icon svg {
        transform: translateX(3px);
    }

    .social-icons {
        display: flex;
        gap: 15px;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background-color: var(--primary-color);
        /* Icon background */
        transition: background-color 0.3s ease;
    }

    .social-icon svg {
        fill: var(--secondary-color);
        width: 20px;
        height: 20px;
    }

    .social-icon:hover {
        background-color: var(--accent-color);
        /* Example hover color */
    }


    /* --- Right Column Form Styling --- */
    .form-title {
        font-size: 2.5em;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--text-color-light);
    }

    .form-description {
        font-size: 1em;
        margin-bottom: 30px;
        color: #d6d6d6;
    }

    .form-fields-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        /* Space between fields */
    }

    .form-field {
        flex-grow: 1;
        min-width: 45%;
        /* Default minimum width for smaller screens */
    }

    .form-field.full-width {
        flex-basis: 100%;
    }

    .form-field.half-width {
        flex-basis: calc(50% - 10px);
        /* 50% minus half the gap */
    }

    .form-field input[type="text"],
    .form-field input[type="email"],
    .form-field input[type="tel"],
    .form-field textarea {
        width: 100%;
        padding: 15px 0;
        border: none;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        /* Light separator line */
        background-color: transparent;
        color: var(--text-color-light);
        font-size: 1em;
        outline: none;
        transition: border-bottom-color 0.3s ease;
    }

    .form-field input:focus,
    .form-field textarea:focus {
        border-bottom-color: var(--accent-color);
    }

    .form-field::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .submit-field {
        margin-top: 30px;
    }

    .submit-button {
        width: 100%;
        padding: 15px 30px;
        background-color: var(--secondary-color);
        color: var(--primary-color);
        border: none;
        text-transform: uppercase;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s ease;
        font-size: 1em;
    }

    .submit-button:hover {
        background-color: var(--accent-color);
        color: var(--secondary-color);
    }

    /* --- Media Queries for Responsiveness --- */
    @media (max-width: 768px) {
        .contact-container {
            flex-direction: column;
            /* Stack columns vertically on small screens */
        }

        .contact-column {
            padding: 30px;
        }

        .form-field.half-width {
            flex-basis: 100%;
            /* Fields become full-width */
        }

        .contact-section {
            padding: 10px 0;
        }
    }

    @media (max-width: 576px) {
        .contact-section {
            padding: 0px 0;
        }

    }

    .cta-button svg polygon {
        fill: rgb(255 255 255);
    }
</style>



<section class="contact-section">
    <div class="contact-container">

        <div class="contact-column contact-info-column">
            <div class="info-content-wrap">
                <h1 class="main-heading loadanimation"><span class="animated-texts">Let's Talk</span></h1>
                <h2 class="sub-heading">Got a project on your mind? Let's discuss about the details.</h2>
                <a href="appointment.php" class="cta-button outlined-icon-right"><span class="button-text">Request An Appointment</span>
                    <span class="button-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="7px" height="7px" viewBox="1.25 1.25 7 7">
                            <polygon fill="#ffffff" points="1.25,1.25 1.25,2.25 6.543,2.25 1.25,7.543 1.958,8.25 7.25,2.957 7.25,8.25 8.25,8.25 8.25,1.25 8.25,1.25 "></polygon>
                        </svg>
                    </span>
                </a>
                <div class="spacer"></div>
                <h3 class="call-heading">Call Us</h3>
                <h2 class="phone-number">
                    <a href="tel:+918700683138" style="color : #000000;">+91 87006 83138</a>
                </h2>
                <h3 class="call-heading">Find Us</h3>
                <h2 class="location "><a href="https://goo.gl/maps/g4pU6vd3KWSCQHKr5" style="color : #000000;">BHARDWAJ ARCHITECTS, NAJAFGARH, NEW DELHI, 110043</a></h2>

                <div class="social-icons">

                </div>
            </div>
        </div>

        <div class="contact-column contact-form-column">
            <div class="form-wrapper">
                <h1 class="form-title">Contact Us</h1>
                <div class="appointment-form-grid text-center " id="response-message">
                    <div class="response-message" class="row"></div>
                </div>
                <p class="form-description">Fill out the form below and we will contact you as soon as possible</p>
                <!-- <div id="response-message" style=" padding:15px; margin-bottom: 20px; border-radius:5px; text-align:center; font-weight: bold; transition: all 0.5s;"></div> -->

                <form id="contactForm" class="contact-form" method="POST" action="">

                    <input type="hidden" name="form_type" value="contact">
                    <div class="form-fields-wrapper">
                        <div class="form-field half-width">
                            <input type="text" name="name" placeholder="Your Name" class="pl-2" required>
                        </div>
                        <div class="form-field half-width">
                            <input type="email" name="email" placeholder="Your Email" class="pl-2" required>
                        </div>
                        <div class="form-field half-width">
                            <input type="tel" name="phone" placeholder="Phone Number" class="pl-2" required>
                        </div>
                        <div class="form-field half-width">
                            <input type="text" name="area" placeholder="Area" class="pl-2" required>
                        </div>
                        <div class="form-field full-width">
                            <textarea name="message" rows="4" placeholder="Message" class="pl-2"></textarea>
                        </div>
                        <div class="form-field full-width submit-field">
                            <button type="submit" class="submit-button">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<section class="info-section pt-0">
    <div class="container page-wrappers  pl-2 pr-2">
        <div class="animated-title-wrapper">
            <h1 class="section-title  show  headerofmap loadanimation">DESIGNING ACROSS BORDERS</h1>
        </div>
        <div class="content-area">
            <div class="stats-column">
                <div class="map-counter">
                    <div class="map-counter-title ">LOCAL PROJECTS</div>
                    <div class="map-counter-number-wrapper milestone-counter">
                        <span class="map-counter-number" data-num="61">61</span>
                        <span class="map-counter-number-suffix">K</span>
                    </div>
                </div>



                <div class="map-counter">
                    <div class="map-counter-title ">INTERNATIONAL PROJECTS</div>
                    <div class="map-counter-number-wrapper milestone-counter">
                        <span class="map-counter-number" data-num="375">375</span>
                        <span class="map-counter-number-suffix"></span>
                    </div>
                </div>

                <div class="map-counter">
                    <div class="map-counter-title ">CONSTRUCTION PROJECTS</div>
                    <div class="map-counter-number-wrapper milestone-counter">
                        <span class="map-counter-number" data-num="1623">1,623</span>
                        <span class="map-counter-number-suffix"></span>
                    </div>
                </div>
            </div>

            <div id="chartdiv" class="map-column"></div>
        </div>

    </div>
</section>
<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const messageBox = document.getElementById('response-message');
        const submitButton = form.querySelector('.submit-button');

        // Set the target URL to the new PHP file
        const submitUrl = 'contactsubmit.php'; // <--- UPDATED TARGET FILE

        // Show loading state
        submitButton.disabled = true;
        submitButton.innerText = 'Sending...';
        messageBox.style.display = 'none';
        messageBox.style.opacity = '0';

        fetch(submitUrl, {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok || res.headers.get('content-type').indexOf('application/json') === -1) {
                    throw new Error('Server returned an invalid response (not JSON).');
                }
                return res.json();
            })
            .then(data => {
                // Handle the JSON response
                messageBox.style.opacity = '1';
                messageBox.style.display = 'block';
                messageBox.innerHTML = data.message;

                if (data.status === 'success') {
                    messageBox.style.background = '#d4edda';
                    messageBox.style.color = '#155724';
                    form.reset();
                } else {
                    messageBox.style.background = '#f8d7da';
                    messageBox.style.color = '#721c24';
                }

                // Restore button state
                submitButton.disabled = false;
                submitButton.innerText = 'Submit';

                // Hide message after 5 seconds
                setTimeout(() => {
                    messageBox.style.opacity = '0';
                    setTimeout(() => messageBox.style.display = 'none', 500);
                }, 5000);
            })
            .catch((error) => {
                // Network/Non-JSON error handler
                console.error('Fetch Error:', error);
                messageBox.style.opacity = '1';
                messageBox.style.display = 'block';
                messageBox.style.background = '#f8d7da';
                messageBox.style.color = '#721c24';
                messageBox.innerHTML = '❌ An unexpected error occurred. Check the console for details.';

                // Restore button state
                submitButton.disabled = false;
                submitButton.innerText = 'Submit';

                setTimeout(() => {
                    messageBox.style.opacity = '0';
                    setTimeout(() => messageBox.style.display = 'none', 500);
                }, 5000);
            });
    });
</script>
<?php include 'footer.php'; ?>