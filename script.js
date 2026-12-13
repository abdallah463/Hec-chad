document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Menu Mobile
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if(hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('nav-active');
            // Animation de l'icône (Optionnel)
            hamburger.classList.toggle('toggle');
        });
    }

    // 2. Animation au défilement (Scroll Reveal)
    const revealElements = document.querySelectorAll('.reveal');

    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const elementVisible = 150;

        revealElements.forEach((reveal) => {
            const elementTop = reveal.getBoundingClientRect().top;
            if (elementTop < windowHeight - elementVisible) {
                reveal.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    // Déclencher une fois au chargement
    revealOnScroll();

    // 3. Animation des Compteurs (Statistiques)
    const counters = document.querySelectorAll('.counter');
    let hasAnimated = false; // Pour ne lancer qu'une fois

    const animateCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const speed = 250; // Plus c'est haut, plus c'est lent
            
            const updateCount = () => {
                const count = +counter.innerText;
                const inc = target / speed;

                if(count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    };

    // Observer pour déclencher les compteurs quand on les voit
    const statsSection = document.querySelector('.stats-section');
    if(statsSection) {
        const observer = new IntersectionObserver((entries) => {
            if(entries[0].isIntersecting && !hasAnimated) {
                animateCounters();
                hasAnimated = true;
            }
        });
        observer.observe(statsSection);
    }
});