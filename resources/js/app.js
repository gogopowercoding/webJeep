document.addEventListener('DOMContentLoaded', function () {

    // Navbar: tambah class .scrolled saat scroll
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // Navigation Mobile 
    const hamburger  = document.getElementById('hamburger');
    const navLinks   = document.getElementById('navLinks');
    const navOverlay = document.getElementById('navOverlay');
    const navClose   = document.getElementById('navClose');

    if (hamburger && navLinks) {

        function openNav() {
            navLinks.classList.add('open');
            if (navOverlay) navOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';

            const spans = hamburger.querySelectorAll('span');
            spans[0].style.transform = 'translateY(7px) rotate(45deg)';
            spans[1].style.opacity   = '0';
            spans[2].style.transform = 'translateY(-7px) rotate(-45deg)';
        }

        function closeNav() {
            navLinks.classList.remove('open');
            if (navOverlay) navOverlay.classList.remove('open');
            document.body.style.overflow = '';

            const spans = hamburger.querySelectorAll('span');
            spans[0].style.transform = '';
            spans[1].style.opacity   = '';
            spans[2].style.transform = '';
        }

        hamburger.addEventListener('click', openNav);
        if (navClose)   navClose.addEventListener('click', closeNav);
        if (navOverlay) navOverlay.addEventListener('click', closeNav);

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeNav();
        });
    }

    // Gallery horizontal scroll 
    const galleryScroll = document.getElementById('galleryScroll');
    const galleryNext   = document.getElementById('galleryNext');
    const galleryPrev   = document.getElementById('galleryPrev');
    if (galleryScroll && galleryNext && galleryPrev) {
        galleryNext.addEventListener('click', () => {
            galleryScroll.scrollBy({ left: 340, behavior: 'smooth' });
        });
        galleryPrev.addEventListener('click', () => {
            galleryScroll.scrollBy({ left: -340, behavior: 'smooth' });
        });
    }

    // Scroll reveal sederhana 
    const revealEls = document.querySelectorAll(
        '.feature-card, .bento-cell, .pkg-card, .testi-card, .jeep-card, .mgallery-cell, .photo-strip-cell'
    );

    if ('IntersectionObserver' in window && revealEls.length) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealEls.forEach((el, i) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(28px)';
            el.style.transition = `opacity 0.55s ease ${i * 0.05}s, transform 0.55s ease ${i * 0.05}s`;
            observer.observe(el);
        });
    }

});