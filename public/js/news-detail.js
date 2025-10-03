// News Detail Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize animations
    if (typeof WOW !== 'undefined') {
        new WOW().init();
    }

    // Image zoom effect
    const newsImages = document.querySelectorAll('.news-content-text img');
    newsImages.forEach(img => {
        img.addEventListener('click', function() {
            this.classList.toggle('zoomed');
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading state for images
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });
        
        img.addEventListener('error', function() {
            this.src = 
            this.alt = 'Gambar tidak dapat dimuat';
        });
    });
});

// Initialize Magic Cursor if available
if (typeof MagicCursor !== 'undefined') {
    const magicCursor = new MagicCursor({
        element: '.text-anime-style-3',
        cursor: '-opaque'
    });
}