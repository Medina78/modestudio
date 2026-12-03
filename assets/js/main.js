(() => {
  const toggle = document.querySelector('.ms-menu-toggle');
  const nav = document.querySelector('.ms-navigation');

  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const isOpen = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!isOpen));
      nav.classList.toggle('is-open', !isOpen);
      document.body.classList.toggle('ms-menu-open', !isOpen);
    });

    nav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        document.body.classList.remove('ms-menu-open');
      });
    });
  }

  const revealItems = document.querySelectorAll(
    '.ms-post-card, .ms-category-tile, .ms-intro-grid, .ms-newsletter-inner, .ms-lookbook-item, .ms-notes-tile, .ms-contact-card, .ms-faq-list details'
  );

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    revealItems.forEach((item) => {
      item.classList.add('ms-reveal');
      observer.observe(item);
    });
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }

  /* =========================================
   MODESTUDIO — LOOKBOOK ANIMATIONS
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.ms-lookbook-page');

    if (!page) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    /* FLOAT IN */

    const elements = page.querySelectorAll(`
        .ms-lookbook-intro-top,
        .ms-lookbook-title-wrap,
        .ms-lookbook-hero-image-wrap,
        .ms-lookbook-hero-bottom,
        .ms-lookbook-editorial,
        .ms-lookbook-section-heading,
        .ms-lookbook-card,
        .ms-lookbook-empty,
        .ms-lookbook-closing
    `);

    elements.forEach(function (element) {
        element.classList.add('ms-lookbook-reveal');
    });

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -35px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });


    /* PARALLAX HERO IMAGE */

    const hero = page.querySelector('.ms-lookbook-intro');
    const image = page.querySelector('.ms-lookbook-hero-image img');

    if (!hero || !image) return;

    let ticking = false;

    function updateParallax() {

        const rect = hero.getBoundingClientRect();

        if (rect.bottom > 0 && rect.top < window.innerHeight) {

            const movement = Math.min(
                Math.max(-rect.top * 0.16, -40),
                100
            );

            image.style.transform =
                `translate3d(0, ${movement}px, 0)`;
        }

        ticking = false;
    }

    window.addEventListener('scroll', function () {

        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }

    }, { passive: true });

    updateParallax();

});

})();

/* =========================================
   STYLE NOTES — SCROLL FLOAT IN + PARALLAX
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.ms-notes-page');

    if (!page) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    /* FLOAT IN */

    const elements = page.querySelectorAll(`
        .notes-intro,
        .notes-section-heading,
        .notes-rule-card,
        .notes-formula-image,
        .notes-formula-content,
        .notes-fact-card,
        .notes-detail-heading,
        .notes-detail-card,
        .notes-checklist-paper,
        .notes-moodboard-heading,
        .notes-mood-image,
        .notes-mood-quote,
        .notes-category-card,
        .notes-closing
    `);

    elements.forEach(function (element) {
        element.classList.add('notes-reveal');
    });

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }

        });

    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -35px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });


    /* PARALLAX */

    const hero = page.querySelector('.notes-hero');
    const image = page.querySelector('.notes-hero-background img');

    if (!hero || !image) return;

    let ticking = false;

    function updateParallax() {

        const rect = hero.getBoundingClientRect();

        if (rect.bottom > 0 && rect.top < window.innerHeight) {

            const movement = Math.min(
                Math.max(-rect.top * 0.15, -40),
                90
            );

            image.style.transform =
                `translate3d(0, ${movement}px, 0)`;
        }

        ticking = false;
    }

    window.addEventListener('scroll', function () {

        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }

    }, { passive: true });

    updateParallax();

});