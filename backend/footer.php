</div>
<div class="bottom-footer">
    <div class="container text-center">
        <h5 class="text-light m-auto">© Copyright 2025 by Bhardwaj Architects </h5>
    </div>
</div>

<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>

    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"></span>
        <div class="logo-box">
            <a href="http://localhost/gtech" aria-label="logo image"><img src="assets/images/logo.png" class="logoimg" alt="" /></a>
        </div>
        <div class="mobile-nav__container"></div>
        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="pylon-icon-email1"></i>
                <a href="mailto:hey@gtechlogicsindia.com">hey@gtechlogicsindia.com</a>
            </li>
            <li>
            </li>
        </ul>
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                <a href="#" aria-label="twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="facebook"><i class="fab fa-facebook-square"></i></a>
                <a href="#" aria-label="pinterest"><i class="fab fa-pinterest-p"></i></a>
                <a href="#" aria-label="instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</div>
<div class="search-popup">
    <div class="search-popup__overlay search-toggler"></div>

    <div class="search-popup__content">
        <form action="#">
            <label for="search" class="sr-only">search here</label>
            <input type="text" id="search" placeholder="Search Here..." />
            <button type="submit" aria-label="search submit" class="thm-btn">
                <i class="fa fa-search"></i>
            </button>
        </form>
    </div>
</div>
<a href="https://wa.me/918700683138" target="_blank" class="whatsapp-btn">
    <img src="assets/images/favicons/whatsapp.png" alt="WhatsApp" style="height:65px;width:65px" />
</a>


<script src="assets/js/jquery-3.5.1.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/jquery.ajaxchimp.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/bootstrap-select.min.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/jquery.appear.min.js"></script>
<script src="assets/js/wNumb.min.js"></script>
<script src="assets/js/nouislider.min.js"></script>
<script src="assets/js/theme.js"></script>
<script type="text/javascript" src="assets/js/loan-calculator.js"></script>
<script type="text/javascript" src="assets/js/jquery-1.12.4.js"></script>
<script type="text/javascript" src="assets/js/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/maps.js"></script>
<script src="https://cdn.amcharts.com/lib/4/geodata/worldLow.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================================
       1️⃣ Swiper Sliders Initialization
    =========================================================== */
    const swiperConfigs = [
        {
            selector: '.testimonial-slider-wrapper',
            options: {
                slidesPerView: 3,
                centeredSlides: true,
                spaceBetween: 30,
                loop: true,
                navigation: { nextEl: '.bdt-navigation-next', prevEl: '.bdt-navigation-prev' },
                breakpoints: {
                    768: { slidesPerView: 1, spaceBetween: 20 },
                    1024: { slidesPerView: 3, spaceBetween: 30 }
                }
            }
        },
        {
            selector: '.testimonials-slider',
            options: {
                loop: true,
                autoplay: { delay: 4000, disableOnInteraction: false },
                speed: 800,
                spaceBetween: 30,
                centeredSlides: true,
                initialSlide: 1,
                navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                breakpoints: {
                    320: { slidesPerView: 1 },
                    768: { slidesPerView: 2 },
                    992: { slidesPerView: 3 }
                }
            }
        },
        {
            selector: '.unique-arch-slider',
            options: {
                slidesPerView: 3,
                spaceBetween: 60,
                centeredSlides: true,
                loop: true,
                navigation: { nextEl: '.unique-arch-next', prevEl: '.unique-arch-prev' },
                breakpoints: {
                    0: { slidesPerView: 1, spaceBetween: 20 },
                    768: { slidesPerView: 2, spaceBetween: 30 },
                    1024: { slidesPerView: 3, spaceBetween: 40 }
                }
            }
        },
         {
            selector: '.unique-arch-slider',
            options: {
                slidesPerView: 3,
                spaceBetween: 60,
                centeredSlides: true,
                loop: true,
                navigation: { nextEl: '.unique-arch-next', prevEl: '.unique-arch-prev' },
                breakpoints: {
                    0: { slidesPerView: 1, spaceBetween: 20 },
                    768: { slidesPerView: 2, spaceBetween: 30 },
                    1024: { slidesPerView: 3, spaceBetween: 40 }
                }
            }
        }
    ];

    swiperConfigs.forEach(cfg => {
        if (document.querySelector(cfg.selector)) new Swiper(cfg.selector, cfg.options);
    });


    /* ==========================================================
       2️⃣ Radio-based Prime Slider Autoplay
    =========================================================== */
    const totalSlides = 4;
    let currentSlide = 1;
    const intervalTime = 7000;
    const dots = document.querySelectorAll('.slideshow-nav .dot');

    const nextSlide = () => {
        document.getElementById(`slide${currentSlide}`)?.removeAttribute('checked');
        currentSlide = (currentSlide % totalSlides) + 1;
        document.getElementById(`slide${currentSlide}`)?.setAttribute('checked', true);
    };

    let autoplayTimer = setInterval(nextSlide, intervalTime);

    dots.forEach(dot => {
        dot.addEventListener('click', e => {
            const targetId = e.target.getAttribute('for');
            currentSlide = parseInt(targetId.replace('slide', ''), 10);
            clearInterval(autoplayTimer);
            autoplayTimer = setInterval(nextSlide, intervalTime);
        });
    });


    /* ==========================================================
       3️⃣ Map Initialization (amCharts)
    =========================================================== */
    if (window.am4core) {
        am4core.ready(() => {
            am4core.useTheme(am4themes_animated);
            const chart = am4core.create("chartdiv", am4maps.MapChart);
            chart.geodata = am4geodata_worldLow;
            chart.projection = new am4maps.projections.Miller();

            const polygonSeries = chart.series.push(new am4maps.MapPolygonSeries());
            polygonSeries.useGeodata = true;
            polygonSeries.exclude = ["AQ"];

            const polygonTemplate = polygonSeries.mapPolygons.template;
            polygonTemplate.tooltipText = "{name}";
            polygonTemplate.fill = am4core.color("#e0e0e0");
            polygonTemplate.stroke = am4core.color("#fff");
            polygonTemplate.strokeWidth = 0.5;

            polygonTemplate.states.create("hover").properties.fill = am4core.color("#ccc");

            polygonSeries.data = [
                { id: "CA", fill: am4core.color("#4a90e2") },
                { id: "US", fill: am4core.color("#0a0606") },
                { id: "AE", fill: am4core.color("#0a0606") },
                { id: "SA", fill: am4core.color("#0a0606") },
                { id: "IN", fill: am4core.color("#0a0606") },
                { id: "GB", fill: am4core.color("#0a0606") },
                { id: "PT", fill: am4core.color("#060a07ff") },
                { id: "CH", fill: am4core.color("#008000") }
            ];

            polygonTemplate.propertyFields.fill = "fill";
            chart.zoomControl = new am4maps.ZoomControl();
        });
    }


    /* ==========================================================
       4️⃣ Animated Counters on Scroll
    =========================================================== */
    const countersAnimated = new Set();

    const startCounter = el => {
        const num = parseInt(el.dataset.num.replace(/[^\d]/g, ''), 10);
        if (isNaN(num)) return;
        const duration = 2000;
        const startTime = performance.now();
        const originalText = el.dataset.num;

        const update = now => {
            const progress = Math.min((now - startTime) / duration, 1);
            el.textContent = Math.floor(progress * num).toLocaleString('en-US');
            if (progress < 1) requestAnimationFrame(update);
            else el.textContent = originalText;
        };
        requestAnimationFrame(update);
    };

    const checkCounters = () => {
        document.querySelectorAll('.milestone-counter .num, .milestone-counter .map-counter-number')
            .forEach(el => {
                if (!countersAnimated.has(el) && el.getBoundingClientRect().top < window.innerHeight - 50) {
                    startCounter(el);
                    countersAnimated.add(el);
                }
            });
    };

    window.addEventListener('scroll', checkCounters);
    window.addEventListener('load', checkCounters);
    checkCounters();


    /* ==========================================================
       5️⃣ Typing Animation
    =========================================================== */
    const dataText = ["Sustainable Structures.", "Timeless Designs.", "Innovative Spaces.", "Elegant Architecture."];
    const cursor = document.querySelector(".typed-cursor");

    const typeWriter = (text, i = 0, done) => {
        if (!cursor) return;
        if (i < text.length) {
            cursor.innerHTML = text.substring(0, i + 1) + '<span class="caretenimation" aria-hidden="true"></span>';
            setTimeout(() => typeWriter(text, i + 1, done), 100);
        } else if (done) setTimeout(done, 700);
    };

    const startTyping = (i = 0) => {
        if (i >= dataText.length) i = 0;
        typeWriter(dataText[i], 0, () => startTyping(i + 1));
    };
    startTyping();


    /* ==========================================================
       6️⃣ Load Animation Observer
    =========================================================== */
    const observer = new IntersectionObserver(entries => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting && !entry.target.classList.contains("animate")) {
                setTimeout(() => entry.target.classList.add("animate"), index * 300);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll(".loadanimation").forEach(el => observer.observe(el));

});

</script>



</body>

</html>