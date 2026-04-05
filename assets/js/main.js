document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    
    if(mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            // Toggle icon between hamburger and close
            if(navLinks.classList.contains('active')) {
                mobileMenuBtn.innerHTML = '✕';
            } else {
                mobileMenuBtn.innerHTML = '☰';
            }
        });
    }

    // 2. Navbar Scroll Effect
    const navbar = document.querySelector('.navbar');
    if(navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 3. Scroll Reveal Animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const elementsToAnimate = document.querySelectorAll('.glass-card, .section-title, .hero-content > *');
    elementsToAnimate.forEach((el, index) => {
        // Add staggered delays for cards
        if(el.classList.contains('glass-card')) {
            el.style.animationDelay = `${(index % 3) * 0.15}s`;
        }
        // Only observe if not already in viewport on load or if we want to reveal it
        if (!el.classList.contains('animate-up')) {
             el.style.opacity = '0'; // hide elements initially before observer triggers
             observer.observe(el);
        }
    });

    // 4. Role Toggle for Signup Forms
    const tabBtns = document.querySelectorAll('.tab-btn');
    if(tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all
                tabBtns.forEach(b => b.classList.remove('active'));
                // Add to clicked
                btn.classList.add('active');
                
                // You can add logic here to toggle fields based on role
                const role = btn.getAttribute('data-role');
                const companyFields = document.querySelectorAll('.company-only');
                
                if (role === 'company') {
                    companyFields.forEach(f => f.style.display = 'block');
                } else {
                    companyFields.forEach(f => f.style.display = 'none');
                }
            });
        });
    }
});
