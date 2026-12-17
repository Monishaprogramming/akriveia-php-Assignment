
const menuToggle = document.querySelector(".menu-toggle");
const navigation = document.querySelector(".navigation");

function closeMenu() {
    navigation.classList.remove("active");
    menuToggle.setAttribute("aria-expanded", "false");
}

menuToggle.addEventListener("click", () => {
    const isOpen = navigation.classList.toggle("active");

    menuToggle.setAttribute(
        "aria-expanded",
        String(isOpen)
    );
});

navigation.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", closeMenu);
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape" &&
        navigation.classList.contains("active")) {
        closeMenu();
        menuToggle.focus();
    }
});


//animation

document.addEventListener("DOMContentLoaded", function () {

    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
        return;
    }

    const elements = document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target);
                }

            });

        },
        {
            threshold: 0.1
        }
    );

    elements.forEach(function (element) {
        observer.observe(element);
    });

    document.documentElement.classList.add("motion-ready");

});

//masterpla-map-zoom

// Cursor Based Map Zoom

document.querySelectorAll(".map-zoom").forEach(map => {

    const image = map.querySelector("img");

    map.addEventListener("mousemove", function (e) {

        const rect = map.getBoundingClientRect();

        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;

        image.style.transformOrigin = `${x}% ${y}%`;

    });

    map.addEventListener("mouseleave", function () {

        image.style.transformOrigin = "center center";

    });

});

//SVG Line Drawing animation
/* =================================
   AMENITIES SCROLL DRAW ANIMATION
================================= */

document.addEventListener("DOMContentLoaded", function () {

    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches
    ) {
        return;
    }

    const amenityItems = document.querySelectorAll(
        ".amenity-draw"
    );

    if (!amenityItems.length) {
        return;
    }

    const drawObserver = new IntersectionObserver(
        function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add(
                        "draw-active"
                    );

                    drawObserver.unobserve(
                        entry.target
                    );

                }

            });

        },
        {
            threshold: 0.15
        }
    );

    amenityItems.forEach(function (item) {

        drawObserver.observe(item);

    });

    document.documentElement.classList.add(
        "draw-ready"
    );

});

/*scroll down*/
/* =================================
   SHRINKING STICKY HEADER
================================= */

document.addEventListener("DOMContentLoaded", function () {

    const header = document.querySelector(".header");

    if (!header) return;

    function updateHeader() {

        if (window.scrollY > 80) {

            header.classList.add("header-scrolled");

        } else {

            header.classList.remove("header-scrolled");

        }

    }

    window.addEventListener("scroll", updateHeader, {
        passive: true
    });

    updateHeader();

});

//floating animation

/* =================================
   ENQUIRY FLOATING LABEL ANIMATION
================================= */

function initEnquiryFloatingLabels() {

    const inputs = document.querySelectorAll(
        "#enquiry form input[placeholder]"
    );

    inputs.forEach((input, index) => {

        if (input.type === "hidden") return;

        if (input.closest(".floating-field")) return;

        const text = input.getAttribute("placeholder");

        if (!text || !text.trim()) return;

        const wrapper = document.createElement("div");

        wrapper.className = "floating-field";

        input.before(wrapper);

        wrapper.appendChild(input);

        if (!input.id) {
            input.id = "enquiry-input-" + index;
        }

        const label = document.createElement("label");

        label.textContent = text;

        label.htmlFor = input.id;

        input.setAttribute("placeholder", " ");

        wrapper.appendChild(label);

    });

}

if (document.readyState === "loading") {

    document.addEventListener(
        "DOMContentLoaded",
        initEnquiryFloatingLabels
    );

} else {

    initEnquiryFloatingLabels();

}

/* =========================================
   INTERACTIVE EARTH EXPERIENCE
========================================= */

(() => {

    const earth = document.querySelector(
        '#eco-earth .earth-experience'
    );

    if (!earth) return;

    const buttons = earth.querySelectorAll(
        '.earth-option'
    );

    const description = earth.querySelector(
        '.earth-description'
    );

    const descriptions = {

        all: 'Explore sustainable living above and below the earth.',

        water: 'Rainwater harvesting and efficient water grids support responsible water management.',

        utility: 'Thoughtfully planned underground utilities keep infrastructure beneath the surface.'

    };

    function selectEarthMode(mode) {

        earth.dataset.mode = mode;

        buttons.forEach(button => {

            const selected =
                button.dataset.earthMode === mode;

            button.classList.toggle(
                'active',
                selected
            );

            button.setAttribute(
                'aria-pressed',
                String(selected)
            );

        });

        description.textContent = descriptions[mode];

    }

    buttons.forEach(button => {

        button.addEventListener('click', () => {

            selectEarthMode(
                button.dataset.earthMode
            );

        });

    });

    /* Scroll Reveal */

    if ('IntersectionObserver' in window) {

        const earthObserver = new IntersectionObserver(

            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            'eco-reveal'
                        );

                        earthObserver.unobserve(
                            entry.target
                        );

                    }

                });

            },

            {
                threshold: 0.15
            }

        );

        earthObserver.observe(earth);

    }

})();

/* =========================================
   ABOUT US CINEMATIC PARALLAX
========================================= */

(() => {

    const about = document.querySelector(
        '#about.cinematic-about'
    );

    if (!about) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    /* Scroll Reveal */

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(

            entries => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        about.classList.add(
                            'about-visible'
                        );

                        observer.unobserve(about);

                    }

                });

            },

            {
                threshold: 0.15
            }

        );

        observer.observe(about);

    } else {

        about.classList.add('about-visible');

    }

    /* Smooth Background Parallax */

    let ticking = false;

    function updateParallax() {

        const rect = about.getBoundingClientRect();

        const viewportHeight = window.innerHeight;

        if (
            !reducedMotion.matches &&
            rect.top < viewportHeight &&
            rect.bottom > 0
        ) {

            const offset =
                viewportHeight / 2 -
                (rect.top + rect.height / 2);

            const movement = Math.max(
                -35,
                Math.min(35, offset * 0.12)
            );

            about.style.setProperty(
                '--about-parallax',
                `${movement}px`
            );

        }

        ticking = false;

    }

    function requestParallax() {

        if (!ticking) {

            requestAnimationFrame(updateParallax);

            ticking = true;

        }

    }

    window.addEventListener(
        'scroll',
        requestParallax,
        { passive: true }
    );

    window.addEventListener(
        'resize',
        requestParallax
    );

    requestParallax();

})();

/* =========================================
   INTERACTIVE JOURNEY CONTACT
========================================= */

(() => {

    function initJourneyContact() {

        const section = document.querySelector(
            '#contact.journey-contact'
        );

        if (!section) return;

        if (section.dataset.initialized === 'true') return;

        section.dataset.initialized = 'true';

        const tabs = Array.from(
            section.querySelectorAll('.journey-tab')
        );

        const panels = section.querySelectorAll(
            '.journey-panel'
        );

        /* Activate Selected Tab */

        function activateTab(selectedTab) {

            const target = selectedTab.dataset.panel;

            tabs.forEach(tab => {

                const isActive = tab === selectedTab;

                tab.classList.toggle('active', isActive);

                tab.setAttribute(
                    'aria-selected',
                    String(isActive)
                );

                tab.tabIndex = isActive ? 0 : -1;

            });

            panels.forEach(panel => {

                const isActive = panel.id === target;

                panel.hidden = !isActive;

                panel.classList.toggle('active', isActive);

            });

        }

        /* Tab Click */

        tabs.forEach((tab, index) => {

            tab.addEventListener('click', () => {

                activateTab(tab);

            });

            /* Keyboard Accessibility */

            tab.addEventListener('keydown', event => {

                let nextIndex;

                if (event.key === 'ArrowRight') {

                    nextIndex = (index + 1) % tabs.length;

                } else if (event.key === 'ArrowLeft') {

                    nextIndex =
                        (index - 1 + tabs.length) % tabs.length;

                } else if (event.key === 'Home') {

                    nextIndex = 0;

                } else if (event.key === 'End') {

                    nextIndex = tabs.length - 1;

                } else {

                    return;

                }

                event.preventDefault();

                activateTab(tabs[nextIndex]);

                tabs[nextIndex].focus();

            });

        });

        /* Form Submission Loading */

        section.querySelectorAll('.journey-form')
            .forEach(form => {

                form.addEventListener('submit', () => {

                    const button = form.querySelector(
                        '.journey-submit'
                    );

                    if (!button) return;

                    button.disabled = true;

                    button.querySelector('span').textContent =
                        'Submitting...';

                });

            });

        /* Scroll Reveal */

        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver(

                entries => {

                    entries.forEach(entry => {

                        if (entry.isIntersecting) {

                            section.classList.add(
                                'journey-visible'
                            );

                            observer.unobserve(section);

                        }

                    });

                },

                {
                    threshold: 0.15
                }

            );

            observer.observe(section);

        }

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initJourneyContact
        );

    } else {

        initJourneyContact();

    }

})();


/* =========================================
   FOOTER SITE VISIT BUTTON
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const footerVisit = document.getElementById(
        "footerSiteVisit"
    );

    const contactSection = document.getElementById(
        "contact"
    );

    if (!footerVisit || !contactSection) return;

    footerVisit.addEventListener("click", function (event) {

        event.preventDefault();

        const tabs = contactSection.querySelectorAll(
            ".journey-tab"
        );

        const siteVisitTab = Array.from(tabs).find(function (tab) {

            return tab.textContent
                .trim()
                .toLowerCase()
                .includes("site visit");

        });

        if (siteVisitTab) {
            siteVisitTab.click();
        }

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        contactSection.scrollIntoView({
            behavior: reducedMotion ? "auto" : "smooth",
            block: "start"
        });

    });

});


/* =========================================
   HERO SITE VISIT BUTTON
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const heroVisit = document.getElementById(
        "heroSiteVisit"
    );

    const contactSection = document.getElementById(
        "contact"
    );

    if (!heroVisit || !contactSection) return;

    heroVisit.addEventListener("click", function (event) {

        event.preventDefault();

        const tabs = contactSection.querySelectorAll(
            ".journey-tab"
        );

        const siteVisitTab = Array.from(tabs).find(
            function (tab) {

                return tab.textContent
                    .trim()
                    .toLowerCase()
                    .includes("site visit");

            }
        );

        if (siteVisitTab) {
            siteVisitTab.click();
        }

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        contactSection.scrollIntoView({
            behavior: reducedMotion ? "auto" : "smooth",
            block: "start"
        });

    });

});

