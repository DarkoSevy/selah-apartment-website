/**
 * Selah Apartment - Main JavaScript
 * Interactive features and functionality
 */

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function () {

    // Initialize Hero Slideshow
    initHeroSlideshow();

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');

    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function () {
            navMenu.classList.toggle('active');
            const icon = this.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            if (!navMenu.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                navMenu.classList.remove('active');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // Smooth Scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = this.getAttribute('href');
            if (target !== '#' && document.querySelector(target)) {
                e.preventDefault();
                document.querySelector(target).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Lazy Loading Images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        observer.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Form Validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // Initialize gallery lightbox
    initGalleryLightbox();

    // Initialize date pickers for booking form
    initDatePickers();

    // Scroll to top button
    initScrollToTop();

    // Contact form AJAX submission
    initContactForm();

    // Booking form AJAX submission
    initBookingForm();
});

/**
 * Premium Hero Slideshow with Advanced Features
 */
let slideIndex = 0;
let slideTimer;
let isPaused = false;
let touchStartX = 0;
let touchEndX = 0;

function initHeroSlideshow() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot');
    const heroSection = document.querySelector('.hero');

    if (slides.length === 0) return;

    // Auto advance slides
    function showSlides() {
        if (isPaused) return;

        // Remove active class from all slides and dots
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Increment index
        slideIndex++;
        if (slideIndex > slides.length) {
            slideIndex = 1;
        }

        // Show current slide and dot
        slides[slideIndex - 1].classList.add('active');
        dots[slideIndex - 1].classList.add('active');

        // Change slide every 5 seconds
        slideTimer = setTimeout(showSlides, 5000);
    }

    // Start slideshow
    showSlides();

    // Touch Swipe Support for mobile
    if (heroSection) {
        heroSection.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        heroSection.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                changeSlide(1);
            } else {
                // Swipe right - previous slide
                changeSlide(-1);
            }
        }
    }

    // Keyboard Navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            changeSlide(-1);
        } else if (e.key === 'ArrowRight') {
            changeSlide(1);
        } else if (e.key === ' ' || e.key === 'Spacebar') {
            e.preventDefault();
            togglePause();
        }
    });

    // Parallax Effect on scroll
    const heroSlideshow = document.querySelector('.hero-slideshow');
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallaxOffset = scrolled * 0.5;
        if (heroSlideshow && scrolled < 600) {
            heroSlideshow.style.setProperty('--parallax-offset', parallaxOffset + 'px');
        }
    });
}

// Change slide (for arrows)
function changeSlide(direction) {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot');

    // Clear auto timer
    clearTimeout(slideTimer);

    // Remove active class from all
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    // Calculate new index
    slideIndex += direction;
    if (slideIndex > slides.length) {
        slideIndex = 1;
    }
    if (slideIndex < 1) {
        slideIndex = slides.length;
    }

    // Show selected slide
    slides[slideIndex - 1].classList.add('active');
    dots[slideIndex - 1].classList.add('active');

    // Restart auto timer if not paused
    if (!isPaused) {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dots .dot');

        slideTimer = setTimeout(() => {
            if (isPaused) return;

            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].classList.add('active');
            dots[slideIndex - 1].classList.add('active');

            if (!isPaused) {
                slideTimer = setTimeout(arguments.callee, 5000);
            }
        }, 5000);
    }
}

// Manual slide navigation (for dots)
function currentSlide(n) {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dots .dot');

    // Clear auto timer
    clearTimeout(slideTimer);

    // Remove active class from all
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    // Set new slide index
    slideIndex = n;

    // Show selected slide
    slides[n - 1].classList.add('active');
    dots[n - 1].classList.add('active');

    // Restart auto timer if not paused
    if (!isPaused) {
        slideTimer = setTimeout(() => {
            if (isPaused) return;

            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].classList.add('active');
            dots[slideIndex - 1].classList.add('active');

            if (!isPaused) {
                slideTimer = setTimeout(arguments.callee, 5000);
            }
        }, 5000);
    }
}

// Toggle pause/play
function togglePause() {
    const pauseBtn = document.getElementById('pauseBtn');
    const icon = pauseBtn.querySelector('i');

    isPaused = !isPaused;

    if (isPaused) {
        clearTimeout(slideTimer);
        pauseBtn.classList.add('paused');
        icon.classList.remove('fa-pause');
        icon.classList.add('fa-play');
        pauseBtn.setAttribute('aria-label', 'Play slideshow');
    } else {
        pauseBtn.classList.remove('paused');
        icon.classList.remove('fa-play');
        icon.classList.add('fa-pause');
        pauseBtn.setAttribute('aria-label', 'Pause slideshow');
        // Resume from current slide
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dots .dot');

        slideTimer = setTimeout(() => {
            if (isPaused) return;

            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            slideIndex++;
            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].classList.add('active');
            dots[slideIndex - 1].classList.add('active');

            if (!isPaused) {
                slideTimer = setTimeout(arguments.callee, 5000);
            }
        }, 5000);
    }
}

/**
 * Form Validation
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');

    inputs.forEach(input => {
        const errorElement = input.parentElement.querySelector('.form-error');
        if (errorElement) {
            errorElement.remove();
        }

        if (!input.value.trim()) {
            showError(input, 'This field is required');
            isValid = false;
        } else if (input.type === 'email' && !validateEmail(input.value)) {
            showError(input, 'Please enter a valid email address');
            isValid = false;
        } else if (input.type === 'tel' && !validatePhone(input.value)) {
            showError(input, 'Please enter a valid phone number');
            isValid = false;
        } else if (input.name === 'check_out' && input.value) {
            const checkIn = form.querySelector('[name="check_in"]').value;
            if (checkIn && new Date(input.value) <= new Date(checkIn)) {
                showError(input, 'Check-out date must be after check-in date');
                isValid = false;
            }
        }
    });

    return isValid;
}

/**
 * Show error message
 */
function showError(input, message) {
    const error = document.createElement('span');
    error.className = 'form-error';
    error.textContent = message;
    input.parentElement.appendChild(error);
    input.focus();
}

/**
 * Email validation
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Phone validation (Rwanda format)
 */
function validatePhone(phone) {
    const re = /^(\+?250|0)?[7][0-9]{8}$/;
    return re.test(phone.replace(/\s/g, ''));
}

/**
 * Gallery Lightbox
 */
function initGalleryLightbox() {
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (galleryItems.length === 0) return;

    galleryItems.forEach((item, index) => {
        item.addEventListener('click', function () {
            const imgSrc = this.querySelector('img').src;
            openLightbox(imgSrc, index, galleryItems);
        });
    });
}

function openLightbox(imgSrc, currentIndex, items) {
    // Create lightbox overlay
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox-overlay';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <button class="lightbox-close">&times;</button>
            <button class="lightbox-prev">&lsaquo;</button>
            <img src="${imgSrc}" alt="Gallery Image">
            <button class="lightbox-next">&rsaquo;</button>
        </div>
    `;

    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';

    // Add styles dynamically
    if (!document.querySelector('#lightbox-styles')) {
        const style = document.createElement('style');
        style.id = 'lightbox-styles';
        style.textContent = `
            .lightbox-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.95);
                z-index: 10000;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: fadeIn 0.3s;
            }
            .lightbox-content {
                position: relative;
                max-width: 90%;
                max-height: 90vh;
            }
            .lightbox-content img {
                max-width: 100%;
                max-height: 90vh;
                object-fit: contain;
            }
            .lightbox-close, .lightbox-prev, .lightbox-next {
                position: absolute;
                background: rgba(255, 255, 255, 0.2);
                color: white;
                border: none;
                font-size: 30px;
                padding: 10px 20px;
                cursor: pointer;
                transition: all 0.3s;
            }
            .lightbox-close:hover, .lightbox-prev:hover, .lightbox-next:hover {
                background: rgba(255, 255, 255, 0.3);
            }
            .lightbox-close {
                top: 20px;
                right: 20px;
            }
            .lightbox-prev {
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
            }
            .lightbox-next {
                right: 20px;
                top: 50%;
                transform: translateY(-50%);
            }
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    }

    // Close lightbox
    lightbox.querySelector('.lightbox-close').addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // Navigation
    let current = currentIndex;

    lightbox.querySelector('.lightbox-prev').addEventListener('click', function () {
        current = (current - 1 + items.length) % items.length;
        lightbox.querySelector('img').src = items[current].querySelector('img').src;
    });

    lightbox.querySelector('.lightbox-next').addEventListener('click', function () {
        current = (current + 1) % items.length;
        lightbox.querySelector('img').src = items[current].querySelector('img').src;
    });

    // Keyboard navigation
    document.addEventListener('keydown', function handleKeyboard(e) {
        if (e.key === 'Escape') {
            closeLightbox();
            document.removeEventListener('keydown', handleKeyboard);
        } else if (e.key === 'ArrowLeft') {
            lightbox.querySelector('.lightbox-prev').click();
        } else if (e.key === 'ArrowRight') {
            lightbox.querySelector('.lightbox-next').click();
        }
    });
}

function closeLightbox() {
    const lightbox = document.querySelector('.lightbox-overlay');
    if (lightbox) {
        lightbox.style.opacity = '0';
        setTimeout(() => {
            lightbox.remove();
            document.body.style.overflow = '';
        }, 300);
    }
}

/**
 * Date Pickers
 */
function initDatePickers() {
    const checkInInput = document.querySelector('[name="check_in"]');
    const checkOutInput = document.querySelector('[name="check_out"]');

    if (checkInInput) {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        checkInInput.setAttribute('min', today);

        checkInInput.addEventListener('change', function () {
            if (checkOutInput) {
                const minCheckOut = new Date(this.value);
                minCheckOut.setDate(minCheckOut.getDate() + 1);
                checkOutInput.setAttribute('min', minCheckOut.toISOString().split('T')[0]);
            }
        });
    }
}

/**
 * Scroll to Top
 */
function initScrollToTop() {
    const scrollBtn = document.createElement('button');
    scrollBtn.className = 'scroll-to-top';
    scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollBtn.setAttribute('aria-label', 'Scroll to top');
    document.body.appendChild(scrollBtn);

    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .scroll-to-top {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 998;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
        }
        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        .scroll-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
        }
    `;
    document.head.appendChild(style);

    // Show/hide on scroll
    window.addEventListener('scroll', function () {
        if (window.pageYOffset > 300) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    });

    // Scroll to top on click
    scrollBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * Contact Form AJAX
 */
function initContactForm() {
    const contactForm = document.querySelector('#contactForm');
    if (!contactForm) return;

    contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (!validateForm(this)) return;

        const submitBtn = this.querySelector('[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;

        const formData = new FormData(this);

        try {
            const response = await fetch('/api/contact.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showMessage('success', result.message);
                this.reset();
            } else {
                showMessage('error', result.message);
            }
        } catch (error) {
            showMessage('error', 'An error occurred. Please try again.');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

/**
 * Booking Form AJAX
 */
function initBookingForm() {
    const bookingForm = document.querySelector('#bookingForm');
    if (!bookingForm) return;

    bookingForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (!validateForm(this)) return;

        const submitBtn = this.querySelector('[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Processing...';
        submitBtn.disabled = true;

        const formData = new FormData(this);

        try {
            const response = await fetch('/api/booking.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                showMessage('success', result.message);
                this.reset();
            } else {
                showMessage('error', result.message);
            }
        } catch (error) {
            showMessage('error', 'An error occurred. Please try again.');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });
}

/**
 * Show message alert
 */
function showMessage(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.textContent = message;

    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alert, container.firstChild);
        window.scrollTo({ top: 0, behavior: 'smooth' });

        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    }
}

/**
 * Format price input
 */
function formatPrice(amount) {
    return new Intl.NumberFormat('en-RW', {
        style: 'currency',
        currency: 'RWF',
        minimumFractionDigits: 0
    }).format(amount);
}
