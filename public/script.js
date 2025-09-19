document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('section');

    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            // Ketika elemen masuk ke dalam viewport
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                // Berhenti mengamati elemen ini setelah animasi berjalan
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Mulai amati setiap section
    sections.forEach(section => {
        observer.observe(section);
    });
});