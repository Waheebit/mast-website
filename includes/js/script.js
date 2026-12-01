// Initialize Hero Swiper
function initHeroSwiper() {
    if (document.querySelector(".mySwiper")) {
        var heroSwiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 0,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    }
}

// Initialize Testimonials Swiper
function initTestimonialsSwiper() {
    if (document.querySelector(".testimonialsSwiper")) {
        var testimonialsSwiper = new Swiper(".testimonialsSwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".testimonialsSwiper .swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".testimonialsSwiper .swiper-button-next",
                prevEl: ".testimonialsSwiper .swiper-button-prev",
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1200: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                }
            }
        });
    }
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
    } else {
        navbar.classList.remove('navbar-scrolled');
    }
});

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Read more/less functionality for testimonials
// Read more/less functionality for testimonials
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('read-more-link')) {
        e.preventDefault();
        const link = e.target;
        const testimonialText = link.previousElementSibling;
        const fullText = link.getAttribute('data-full-text');
        const shortText = link.getAttribute('data-short-text');
        const isExpanded = testimonialText.textContent === fullText;
        
        if (isExpanded) {
            testimonialText.textContent = shortText;
            link.textContent = window.siteConfig.readMoreText;
        } else {
            testimonialText.textContent = fullText;
            link.textContent = window.siteConfig.readLessText;
        }
    }
});

// Initialize everything when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initHeroSwiper();
    initTestimonialsSwiper();
});