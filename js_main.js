// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initCarousel();
    initScrollReveals();
    initCounters();
    initFormValidation();
});

// Carousel
function initCarousel() {
    const carousel = document.getElementById('carousel');
    if (!carousel) return;

    let current = 0;
    const slides = carousel.querySelectorAll('.carousel-slide');

    setInterval(() => {
        slides.forEach(slide => slide.classList.remove('active'));
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 4000);
}

// Scroll Reveals
function initScrollReveals() {
    const reveals = document.querySelectorAll('.scroll-reveal');

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    reveals.forEach(reveal => observer.observe(reveal));
}

// Animated Counters
function initCounters() {
    const numbers = document.querySelectorAll('.stat-number');

    const counter = (element) => {
        const target = +element.getAttribute('data-target');
        const increment = target / 200;

        const updateCount = () => {
            const count = +element.innerText;
            if (count < target) {
                element.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 10);
            } else {
                element.innerText = target.toLocaleString();
            }
        };

        updateCount();
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                counter(entry.target);
                entry.target.classList.add('counted');
            }
        });
    });

    numbers.forEach(num => observer.observe(num));
}

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(