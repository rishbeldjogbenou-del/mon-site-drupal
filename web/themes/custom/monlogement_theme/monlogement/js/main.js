(function (Drupal) {
  'use strict';

  Drupal.behaviors.monlogement = {
    attach: function (context, settings) {

      // Menu mobile
      const menuToggle = context.querySelector('.menu-toggle');
      const navLinks = context.querySelector('.nav-links');
      if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function () {
          navLinks.classList.toggle('open');
        });
      }

      // Recherche de logements
      const searchBtn = context.querySelector('.btn-search');
      if (searchBtn) {
        searchBtn.addEventListener('click', function () {
          const ville = context.querySelector('input[name="ville"]')?.value || '';
          const type = context.querySelector('select[name="type"]')?.value || '';
          const budget = context.querySelector('input[name="budget"]')?.value || '';
          const params = new URLSearchParams({ ville, type, budget });
          window.location.href = '/logements?' + params.toString();
        });
      }

      // Animation au scroll
      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });

      context.querySelectorAll('.logement-card, .feature-card, .city-card').forEach(function (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        observer.observe(el);
      });

    }
  };

})(Drupal);
