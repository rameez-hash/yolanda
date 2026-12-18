document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.getElementById('menuToggle');
  const mainNav = document.getElementById('mainNav');
  const navLinks = document.querySelectorAll('.nav-link');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
      const isOpen = mainNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  navLinks.forEach((link) => {
    link.addEventListener('click', () => {
      navLinks.forEach((item) => item.classList.remove('active'));
      link.classList.add('active');

      if (mainNav && mainNav.classList.contains('open')) {
        mainNav.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
      }
    });
  });

  const contactForm = document.getElementById('contactForm');
  const formStatus = document.getElementById('formStatus');

  if (contactForm && formStatus) {
    contactForm.addEventListener('submit', (event) => {
      const name = document.getElementById('contactName')?.value.trim();
      const email = document.getElementById('contactEmail')?.value.trim();
      const message = document.getElementById('contactMessage')?.value.trim();

      if (!name || !email || !message) {
        event.preventDefault();
        formStatus.textContent = 'Please fill in your name, email, and message.';
        return;
      }

      // Let PHP handle submission when form action is set
      if (contactForm.getAttribute('action')) {
        return;
      }

      event.preventDefault();
      formStatus.textContent = 'Thank you for reaching out! Your message has been sent.';
      contactForm.reset();
    });
  }

  // Auto-tag common homepage blocks for scroll reveal
  const autoRevealSelectors = [
    '.hero-content',
    '.hero-media',
    '.author-content',
    '.author-media',
    '.book-content',
    '.book-media',
    '.blogs-header',
    '.blog-card',
    '.contact-content',
    '.contact-form',
    '.blog-listing-hero',
    '.blog-article',
    '.blog-book-cta',
  ];

  autoRevealSelectors.forEach((selector) => {
    document.querySelectorAll(selector).forEach((el) => {
      el.classList.add('reveal');
    });
  });

  document.querySelectorAll('.blogs-grid .blog-card').forEach((card, index) => {
    card.classList.add(`reveal-delay-${(index % 3) + 1}`);
  });

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const revealItems = document.querySelectorAll('.reveal');

  if (prefersReducedMotion) {
    revealItems.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    revealItems.forEach((el) => observer.observe(el));
  } else {
    revealItems.forEach((el) => el.classList.add('is-visible'));
  }
});
