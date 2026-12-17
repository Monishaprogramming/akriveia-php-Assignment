<footer class="footer luxury-footer">

    <div class="luxury-footer-grid">

        <!-- COLUMN 1: BRAND & SOCIAL MEDIA -->

        <div class="lf-brand">

            <a class="lf-logo" href="#home">
                <?php asset('logo.png', 'Anthill'); ?>
            </a>

            <p>
                Thoughtfully planned spaces.<br>
                Timeless living.
            </p>

            <span class="lf-social-title">FOLLOW US</span>

            <?php
            $socialLinks = [
                ['Instagram', 'instagram', ''],
                ['Facebook', 'facebook', ''],
                ['LinkedIn', 'linkedin', ''],
                ['YouTube', 'youtube', '']
            ];
            ?>

            <div class="lf-socials">

                <?php foreach ($socialLinks as [$name, $icon, $url]): ?>

                    <?php if ($url !== ''): ?>

                        <a href="<?= e($url) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="<?= e($name) ?>"
                           title="<?= e($name) ?>">


                           <i class="fa-brands fa-<?= e($icon) ?>"
   aria-hidden="true"></i>
                        </a>

                    <?php else: ?>

                        <span class="lf-social-placeholder"
                              title="<?= e($name) ?> - Coming soon"
                              role="img"
                              aria-label="<?= e($name) ?> - Coming soon">

<i class="fa-brands fa-<?= e($icon) ?>"
   aria-hidden="true"></i>
                        </span>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- COLUMN 2: QUICK LINKS -->

        <div class="lf-column">

            <h3>Quick Links</h3>

            <nav class="lf-links" aria-label="Footer navigation">

                <a href="#home">
                    <i data-lucide="chevron-right"></i>
                    Home
                </a>

                <a href="#about">
                    <i data-lucide="chevron-right"></i>
                    About Us
                </a>

                <a href="#story">
                    <i data-lucide="chevron-right"></i>
                    Our Story
                </a>

                <a href="#projects">
                    <i data-lucide="chevron-right"></i>
                    Projects
                </a>

                <a href="#contact">
                    <i data-lucide="chevron-right"></i>
                    Contact
                </a>

            </nav>

        </div>

        <!-- COLUMN 3: OFFICE ADDRESS -->

        <div class="lf-column">

            <h3>Office Address</h3>

            <div class="lf-contact-item">

                <i data-lucide="map-pin"></i>

                <p>
                    #227, 4th Cross, 10th Main,<br>
                    HAL 2nd Stage, Indiranagar,<br>
                    Bangalore - 38.
                </p>

            </div>

            <a class="lf-contact-item"
               href="mailto:info@anthillprojects.com">

                <i data-lucide="mail"></i>

                <span>info@anthillprojects.com</span>

            </a>

        </div>

        <!-- COLUMN 4: CALL TO ACTION -->

        <div class="lf-column">

            <h3>Let's Connect</h3>

            <p>
                Your journey towards a better
                tomorrow begins here.
            </p>

            <a href="#contact"
               class="lf-visit-btn"
               id="footerSiteVisit">

                <i data-lucide="calendar-days"></i>

                <span>Book a Site Visit</span>

                <i data-lucide="arrow-up-right"></i>

            </a>

        </div>

    </div>

    <!-- DISCLAIMER -->

    <div class="lf-disclaimer">

        <p>
            <strong>Disclaimer:</strong>
            The images, illustrations, plans, and specifications
            contained herein are artistic impressions and are
            for representational purposes only.
        </p>

    </div>

    <!-- FOOTER BOTTOM -->

    <div class="lf-bottom">

        <span>
            RERA No: ACK/KA/RERA/1250/304/PR/220325/009061
        </span>

        <span>
            © <?= date('Y') ?> All Rights Reserved. Anthill Projects
        </span>

        <span>Privacy Policy (pending)</span>

    </div>

</footer>

<!-- GET PRICE POPUP -->

<dialog class="plot-price-modal"
        id="plotPriceModal"
        aria-labelledby="plotPopupTitle">

    <div class="plot-modal-content">

        <button type="button"
                class="plot-modal-close"
                id="closePricePopup"
                aria-label="Close popup">

            <i data-lucide="x"></i>

        </button>

        <p class="plot-modal-eyebrow">
            ANTHILL SILVERFIELDS
        </p>

        <h2 id="plotPopupTitle">
            Get Your Cost Sheet
        </h2>

        <p class="plot-modal-description">
            Discover pricing for your preferred plot.
            Fill in your details and our team will contact you.
        </p>

        <!-- Selected Plot Details -->

        <div class="plot-modal-selection">

            <i data-lucide="land-plot"></i>

            <div>

                <small>YOUR SELECTED CONFIGURATION</small>

                <strong id="popupPlotDimension">
                    30 × 40 ft.
                </strong>

                <span id="popupPlotArea">
                    1,200 sq. ft.
                </span>

            </div>

        </div>

        <!-- Enquiry Form -->

        <form class="plot-price-form"
              action="contact.php"
              method="post">

            <input type="hidden"
                   name="csrf"
                   value="<?= e($_SESSION['csrf']) ?>">

            <input type="hidden"
                   name="kind"
                   value="enquiry">

            <input type="hidden"
                   name="plot_dimension"
                   id="formPlotDimension">

            <input type="hidden"
                   name="plot_area"
                   id="formPlotArea">

            <div class="plot-form-field">

                <label for="plotCustomerName">Full Name</label>

                <input type="text"
                       id="plotCustomerName"
                       name="name"
                       placeholder="Enter your name"
                       autocomplete="name"
                       maxlength="100"
                       required>

            </div>

            <div class="plot-form-field">

                <label for="plotCustomerPhone">Phone Number</label>

                <input type="tel"
                       id="plotCustomerPhone"
                       name="phone"
                       placeholder="Enter your mobile number"
                       autocomplete="tel"
                       maxlength="25"
                       required>

            </div>

            <div class="plot-form-field">

                <label for="plotCustomerEmail">Email Address</label>

                <input type="email"
                       id="plotCustomerEmail"
                       name="email"
                       placeholder="Enter your email address"
                       autocomplete="email"
                       maxlength="254"
                       required>

            </div>

            <button type="submit" class="plot-price-btn">

                Request Price
                <i data-lucide="arrow-right"></i>

            </button>

        </form>

    </div>

</dialog>

<script src="assets/js/script.js?v=<?= time(); ?>" defer></script>


<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

<!-- PREMIUM MAP ANIMATION START -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const maps = document.querySelectorAll(".premium-map");

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reducedMotion) return;

    const canHover = window.matchMedia(
        "(hover: hover) and (pointer: fine)"
    ).matches;

    const observer = "IntersectionObserver" in window
        ? new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("map-visible");

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.15
        })
        : null;

    maps.forEach(function (map) {

        const image = map.querySelector("img");

        // Cursor-based zoom

        if (image && canHover) {

            map.addEventListener("mousemove", function (e) {

                const rect = map.getBoundingClientRect();

                const x =
                    ((e.clientX - rect.left) / rect.width) * 100;

                const y =
                    ((e.clientY - rect.top) / rect.height) * 100;

                image.style.transformOrigin = `${x}% ${y}%`;

            });

            map.addEventListener("mouseleave", function () {

                image.style.transformOrigin = "center center";

            });

        }

        // Scroll reveal animation

        if (observer) {

            map.classList.add("map-reveal-ready");

            observer.observe(map);

        }

    });

});

</script>

<!-- PREMIUM MAP ANIMATION END -->
 <script>

document.addEventListener("DOMContentLoaded", function () {

    const amenities = document.querySelectorAll(
        ".animated-amenities .amenity-draw"
    );

    // Normalize SVG path lengths for drawing animation

    amenities.forEach(function (card) {

        const shapes = card.querySelectorAll(
            ".draw-icon path, .draw-icon circle, " +
            ".draw-icon rect, .draw-icon line, " +
            ".draw-icon polyline, .draw-icon polygon, " +
            ".draw-icon ellipse"
        );

        shapes.forEach(function (shape) {

            shape.setAttribute("pathLength", "100");

        });

    });

    if (window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches) return;

    if (!("IntersectionObserver" in window)) return;

    const amenityObserver = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("amenity-visible");

                    amenityObserver.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.2
        }
    );

    amenities.forEach(function (card) {

        amenityObserver.observe(card);

    });

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const viewer = document.getElementById("masterViewer");
    const viewport = document.getElementById("masterViewport");

    if (!viewer || !viewport) return;

    const image = viewport.querySelector("img");

    if (!image) return;

    const zoomIn = document.getElementById("masterZoomIn");
    const zoomOut = document.getElementById("masterZoomOut");
    const reset = document.getElementById("masterReset");
    const fullscreen = document.getElementById("masterFullscreen");
    const zoomLevel = document.getElementById("masterZoomLevel");

    let scale = 1;
    let positionX = 0;
    let positionY = 0;

    let isDragging = false;
    let startX = 0;
    let startY = 0;

    const minScale = 1;
    const maxScale = 4;
    const zoomStep = 0.25;

    // Prevent image from moving outside its limits

    function clampPosition() {

        const maxX =
            viewport.clientWidth * (scale - 1) / 2;

        const maxY =
            viewport.clientHeight * (scale - 1) / 2;

        positionX = Math.max(
            -maxX, Math.min(maxX, positionX)
        );

        positionY = Math.max(
            -maxY, Math.min(maxY, positionY)
        );

    }

    // Update image position and zoom

    function updateImage() {

        clampPosition();

        image.style.transform =
            `translate(${positionX}px, ${positionY}px)
             scale(${scale})`;

        zoomLevel.textContent =
            Math.round(scale * 100) + "%";

        viewport.classList.toggle(
            "is-zoomed", scale > 1
        );

        zoomIn.disabled = scale >= maxScale;
        zoomOut.disabled = scale <= minScale;

    }

    // Zoom In

    zoomIn.addEventListener("click", function () {

        scale = Math.min(maxScale, scale + zoomStep);

        updateImage();

    });

    // Zoom Out

    zoomOut.addEventListener("click", function () {

        scale = Math.max(minScale, scale - zoomStep);

        updateImage();

    });

    // Reset

    reset.addEventListener("click", function () {

        scale = 1;
        positionX = 0;
        positionY = 0;

        updateImage();

    });

    // Start dragging

    viewport.addEventListener("pointerdown", function (e) {

        if (scale <= 1 || e.button !== 0) return;

        isDragging = true;

        startX = e.clientX - positionX;
        startY = e.clientY - positionY;

        viewport.classList.add("is-dragging");

        viewport.setPointerCapture(e.pointerId);

    });

    // Drag image

    viewport.addEventListener("pointermove", function (e) {

        if (!isDragging) return;

        positionX = e.clientX - startX;
        positionY = e.clientY - startY;

        updateImage();

    });

    // Stop dragging

    function stopDragging() {

        isDragging = false;

        viewport.classList.remove("is-dragging");

    }

    viewport.addEventListener("pointerup", stopDragging);
    viewport.addEventListener("pointercancel", stopDragging);
    viewport.addEventListener("lostpointercapture", stopDragging);

    // Full Screen

    if (!viewer.requestFullscreen ||
        !document.fullscreenEnabled) {

        fullscreen.disabled = true;

    }

    fullscreen.addEventListener("click", async function () {

        try {

            if (document.fullscreenElement === viewer) {

                await document.exitFullscreen();

            } else {

                await viewer.requestFullscreen();

            }

        } catch (error) {

            console.warn("Fullscreen unavailable:", error);

        }

    });

    // Update fullscreen icon

    document.addEventListener("fullscreenchange", function () {

        const active = document.fullscreenElement === viewer;

        fullscreen.innerHTML = active
            ? '<i data-lucide="minimize"></i>'
            : '<i data-lucide="maximize"></i>';

        fullscreen.title = active
            ? "Exit Full Screen"
            : "Full Screen";

        fullscreen.setAttribute(
            "aria-label", fullscreen.title
        );

        if (window.lucide) {

            lucide.createIcons();

        }

        requestAnimationFrame(updateImage);

    });

    // Handle window resizing

    window.addEventListener("resize", updateImage);

    // Initial state

    updateImage();

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const sections = document.querySelectorAll(
        ".cinematic-highlights"
    );

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reducedMotion) return;

    // Animated number counter

    function animateCounter(counter) {

        const target = Number(counter.dataset.target);

        if (!Number.isFinite(target)) return;

        const suffix = counter.dataset.suffix || "";

        const decimals = Number.isInteger(target) ? 0 : 2;

        const duration = 1800;

        let startTime = null;

        function updateCounter(timestamp) {

            if (startTime === null) {
                startTime = timestamp;
            }

            const progress = Math.min(
                (timestamp - startTime) / duration,
                1
            );

            // Smooth ease-out animation

            const easedProgress =
                1 - Math.pow(1 - progress, 3);

            const currentValue = target * easedProgress;

            counter.textContent =
                currentValue.toFixed(decimals) + suffix;

            if (progress < 1) {

                requestAnimationFrame(updateCounter);

            } else {

                counter.textContent =
                    target.toFixed(decimals) + suffix;

            }

        }

        requestAnimationFrame(updateCounter);

    }

    // Start animation when section enters viewport

    if (!("IntersectionObserver" in window)) return;

    const observer = new IntersectionObserver(

        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    const section = entry.target;

                    section.classList.add(
                        "highlights-visible"
                    );

                    const counters = section.querySelectorAll(
                        ".highlight-counter"
                    );

                    counters.forEach(function (counter, index) {

                        setTimeout(function () {

                            animateCounter(counter);

                        }, index * 100);

                    });

                    observer.unobserve(section);

                }

            });

        },

        {
            threshold: 0.15
        }

    );

    sections.forEach(function (section) {

        section.classList.add("highlights-ready");

        observer.observe(section);

    });

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const explorer = document.querySelector(".plot-explorer");

    if (!explorer) return;

    const options = explorer.querySelectorAll(".plot-option");

    const drawing = document.getElementById("plotDrawing");

    const modal = document.getElementById("plotPriceModal");

    const openButton = document.getElementById("openPricePopup");

    const closeButton = document.getElementById("closePricePopup");

    if (!options.length || !drawing || !modal ||
        !openButton || !closeButton) return;

    let selectedWidth = 30;
    let selectedLength = 40;

    // Format square feet

    function formatArea(area) {

        return area.toLocaleString("en-IN");

    }

    // =================================
    // DYNAMIC ARCHITECTURAL DRAWING
    // =================================

    function drawPlot(width, length) {

        const area = width * length;

        // Maintain actual dimension ratio

        const scale = Math.min(
            190 / width,
            190 / length
        );

        const rectWidth = width * scale;
        const rectHeight = length * scale;

        const x = 180 - rectWidth / 2;
        const y = 155 - rectHeight / 2;

        const right = x + rectWidth;
        const bottom = y + rectHeight;

        drawing.setAttribute(
            "aria-label",
            `${width} by ${length} feet, ${area} square feet`
        );

        drawing.innerHTML = `

            <defs>

                <pattern id="architecturalGrid"
                         width="12"
                         height="12"
                         patternUnits="userSpaceOnUse">

                    <path d="M12 0 H0 V12"
                          fill="none"
                          stroke="#b3c0a8"
                          stroke-width="0.5"/>

                </pattern>

            </defs>

            <!-- Grid Background -->

            <rect width="360"
                  height="320"
                  fill="url(#architecturalGrid)"/>

            <!-- Plot Background -->

            <rect x="${x}"
                  y="${y}"
                  width="${rectWidth}"
                  height="${rectHeight}"
                  fill="#c9d6bf"/>

            <!-- Animated Plot Outline -->

            <rect class="plot-draw-outline"
                  pathLength="100"
                  x="${x}"
                  y="${y}"
                  width="${rectWidth}"
                  height="${rectHeight}"
                  fill="none"
                  stroke="#53665b"
                  stroke-width="2"/>

            <!-- Inner Decorative Border -->

            <rect x="${x + 9}"
                  y="${y + 9}"
                  width="${rectWidth - 18}"
                  height="${rectHeight - 18}"
                  fill="none"
                  stroke="#788b78"
                  stroke-dasharray="4 4"/>

            <!-- Horizontal Measurement -->

            <g stroke="#53665b"
               stroke-width="1"
               fill="none">

                <path d="
                    M${x} ${y - 18}
                    H${right}

                    M${x} ${y - 24}
                    V${y - 12}

                    M${right} ${y - 24}
                    V${y - 12}
                "/>

            </g>

            <!-- Width Label -->

            <text x="180"
                  y="${y - 28}"
                  fill="#354b3e"
                  font-size="14"
                  font-weight="500"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${width} ft.

            </text>

            <!-- Vertical Measurement -->

            <g stroke="#53665b"
               stroke-width="1"
               fill="none">

                <path d="
                    M${right + 18} ${y}
                    V${bottom}

                    M${right + 12} ${y}
                    H${right + 24}

                    M${right + 12} ${bottom}
                    H${right + 24}
                "/>

            </g>

            <!-- Length Label -->

            <text x="${right + 34}"
                  y="155"
                  transform="rotate(
                      90 ${right + 34} 155
                  )"
                  fill="#354b3e"
                  font-size="14"
                  font-weight="500"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${length} ft.

            </text>

            <!-- Center Area Text -->

            <text x="180"
                  y="150"
                  fill="#354b3e"
                  font-family="Georgia, serif"
                  font-size="27"
                  text-anchor="middle"
                  class="plot-drawing-label">

                ${formatArea(area)}

            </text>

            <text x="180"
                  y="171"
                  fill="#354b3e"
                  font-size="12"
                  letter-spacing="2"
                  text-anchor="middle">

                SQ. FT.

            </text>

            <!-- Frontage Line -->

            <path d="
                M${x} ${bottom + 18}
                H${right}
            "
            stroke="#788b78"
            stroke-width="1"
            stroke-dasharray="5 4"/>

            <text x="180"
                  y="${bottom + 34}"
                  fill="#53665b"
                  font-size="10"
                  text-anchor="middle">

                ILLUSTRATIVE PLOT FRONTAGE

            </text>

        `;

    }

    // =================================
    // UPDATE SELECTED CONFIGURATION
    // =================================

    function selectPlot(option) {

        selectedWidth = Number(option.dataset.width);

        selectedLength = Number(option.dataset.length);

        const index = Number(option.dataset.index);

        const area = selectedWidth * selectedLength;

        options.forEach(function (item) {

            const active = item === option;

            item.classList.toggle("selected", active);

            item.setAttribute(
                "aria-pressed",
                String(active)
            );

            const arrow = item.querySelector(
                ".plot-option-arrow"
            );

            arrow.innerHTML = active
                ? '<i data-lucide="circle-check"></i>'
                : '<i data-lucide="chevron-right"></i>';

        });

        document.getElementById("plotNumber").textContent =

            String(index + 1).padStart(2, "0") +
            " / " +
            String(options.length).padStart(2, "0");

        document.getElementById(
            "selectedPlotArea"
        ).textContent = formatArea(area) + " sq. ft.";

        document.getElementById(
            "selectedPlotDimension"
        ).textContent =

            selectedWidth + " × " +
            selectedLength + " ft.";

        drawPlot(selectedWidth, selectedLength);

        if (window.lucide) {

            lucide.createIcons();

        }

    }

    // Plot option click

    options.forEach(function (option) {

        option.addEventListener("click", function () {

            selectPlot(option);

        });

    });

    // =================================
    // OPEN GET PRICE POPUP
    // =================================

    openButton.addEventListener("click", function () {

        const area = selectedWidth * selectedLength;

        const dimension =

            selectedWidth + " × " +
            selectedLength + " ft.";

        document.getElementById(
            "popupPlotDimension"
        ).textContent = dimension;

        document.getElementById(
            "popupPlotArea"
        ).textContent = formatArea(area) + " sq. ft.";

        // Hidden form values

        document.getElementById(
            "formPlotDimension"
        ).value = dimension;

        document.getElementById(
            "formPlotArea"
        ).value = area;

        if (!modal.open) {

            modal.showModal();

            document.body.classList.add(
                "plot-modal-open"
            );

            document.getElementById(
                "plotCustomerName"
            ).focus();

        }

    });

    // =================================
    // CLOSE POPUP
    // =================================

    closeButton.addEventListener("click", function () {

        modal.close();

    });

    // Close when clicking outside popup

    modal.addEventListener("click", function (event) {

        if (event.target === modal) {

            modal.close();

        }

    });

    // Restore page scrolling after closing

    modal.addEventListener("close", function () {

        document.body.classList.remove(
            "plot-modal-open"
        );

        openButton.focus();

    });

    // Escape key works automatically
    // with the native dialog element.

    // Initial plot selection

    selectPlot(options[0]);

});

</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const gallery = document.getElementById("socialGallery");

    if (!gallery) return;

    const section = document.getElementById("clubhouse");

    const cards = gallery.querySelectorAll(".social-card");

    const dots = section.querySelectorAll(".social-dot");

    const prevButton = document.getElementById("socialPrev");

    const nextButton = document.getElementById("socialNext");

    const counter = document.getElementById("socialCount");

    if (!cards.length) return;

    let currentIndex = 0;
    let timer = null;

    let isHovered = false;
    let isFocused = false;
    let isVisible = false;

    const duration = 4000;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    // =================================
    // STOP AUTOMATIC EXPANSION
    // =================================

    function stopAutoExpand() {

        clearTimeout(timer);
        timer = null;

        gallery.classList.add("is-paused");

    }

    // =================================
    // RESTART PROGRESS BAR
    // =================================

    function restartProgress() {

        const progress = cards[currentIndex].querySelector(
            ".social-progress > span"
        );

        if (!progress) return;

        progress.style.animation = "none";

        void progress.offsetWidth;

        progress.style.animation = "";

    }

    // =================================
    // START AUTOMATIC EXPANSION
    // =================================

    function startAutoExpand() {

        stopAutoExpand();

        if (
            isHovered ||
            isFocused ||
            !isVisible ||
            document.hidden ||
            reducedMotion.matches
        ) return;

        gallery.classList.remove("is-paused");

        restartProgress();

        timer = setTimeout(function () {

            showCard(currentIndex + 1);

        }, duration);

    }

    // =================================
    // ACTIVATE SELECTED CARD
    // =================================

    function showCard(index) {

        currentIndex =
            (index + cards.length) % cards.length;

        cards.forEach(function (card, i) {

            const active = i === currentIndex;

            card.classList.toggle("active", active);

            card.setAttribute(
                "aria-pressed",
                String(active)
            );

        });

        dots.forEach(function (dot, i) {

            const active = i === currentIndex;

            dot.classList.toggle("active", active);

            dot.setAttribute(
                "aria-pressed",
                String(active)
            );

        });

        counter.textContent = String(
            currentIndex + 1
        ).padStart(2, "0");

        restartProgress();

        startAutoExpand();

    }

    // =================================
    // HOVER AND CLICK INTERACTION
    // =================================

    cards.forEach(function (card, index) {

        card.addEventListener("pointerenter", function (event) {

            if (event.pointerType !== "mouse") return;

            isHovered = true;

            showCard(index);

        });

        card.addEventListener("click", function () {

            showCard(index);

        });

    });

    gallery.addEventListener("pointerleave", function (event) {

        if (event.pointerType !== "mouse") return;

        isHovered = false;

        startAutoExpand();

    });

    // =================================
    // KEYBOARD ACCESSIBILITY
    // =================================

    section.addEventListener("focusin", function () {

        isFocused = true;

        stopAutoExpand();

    });

    section.addEventListener("focusout", function () {

        requestAnimationFrame(function () {

            isFocused = section.contains(
                document.activeElement
            );

            startAutoExpand();

        });

    });

    // =================================
    // PREVIOUS AND NEXT BUTTONS
    // =================================

    prevButton.addEventListener("click", function () {

        showCard(currentIndex - 1);

    });

    nextButton.addEventListener("click", function () {

        showCard(currentIndex + 1);

    });

    // =================================
    // PAGINATION DOTS
    // =================================

    dots.forEach(function (dot, index) {

        dot.addEventListener("click", function () {

            showCard(index);

        });

    });

    // =================================
    // START ONLY WHEN GALLERY IS VISIBLE
    // =================================

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                isVisible = entry.isIntersecting;

                if (isVisible) {

                    startAutoExpand();

                } else {

                    stopAutoExpand();

                }

            });

        },
        {
            threshold: 0.3
        }
    );

    observer.observe(gallery);

    // Pause when browser tab is inactive

    document.addEventListener(
        "visibilitychange",
        function () {

            if (document.hidden) {

                stopAutoExpand();

            } else {

                startAutoExpand();

            }

        }
    );

    reducedMotion.addEventListener(
        "change",
        startAutoExpand
    );

    // Initial card

    showCard(0);

});

</script>


</body>
</html>