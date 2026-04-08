// Blackwood Timber theme script. Kept minimal on purpose - the FAQ uses
// native <details>, testimonials scroll with CSS, and no other component
// needs JavaScript.

(function () {
    // Smooth scroll for in-page #quote anchor on hero CTA.
    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[href^="#"]');
        if (!link) return;
        const targetId = link.getAttribute('href');
        if (targetId.length < 2) return;
        const target = document.querySelector(targetId);
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        target.focus({ preventScroll: true });
    });
})();
