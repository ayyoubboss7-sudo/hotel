// Grand Hôtel Lumière — Main JS

document.addEventListener('DOMContentLoaded', () => {

  // ── Navbar scroll effect ─────────────────────────────
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar?.classList.toggle('scrolled', window.scrollY > 50);
  });

  // ── Mobile menu toggle ───────────────────────────────
  const toggle = document.getElementById('navToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  toggle?.addEventListener('click', () => {
    mobileMenu.classList.toggle('open');
    const spans = toggle.querySelectorAll('span');
    if (mobileMenu.classList.contains('open')) {
      spans[0].style.transform = 'rotate(45deg) translate(4px, 4px)';
      spans[1].style.opacity = '0';
      spans[2].style.transform = 'rotate(-45deg) translate(4px, -4px)';
    } else {
      spans.forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
    }
  });
  mobileMenu?.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => mobileMenu.classList.remove('open'));
  });

  // ── Scroll reveal ────────────────────────────────────
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

  document.querySelectorAll(
    '.room-card, .exp-card, .testimonial-card, .room-list-item, .menu-item, .cafe-card, .stat-item'
  ).forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
  });

  // ── Floating particles on hero ───────────────────────
  const particlesEl = document.getElementById('particles');
  if (particlesEl) {
    for (let i = 0; i < 20; i++) {
      const dot = document.createElement('div');
      dot.style.cssText = `
        position: absolute;
        width: 1px; height: 1px;
        background: rgba(201,168,76,${0.2 + Math.random() * 0.5});
        border-radius: 50%;
        left: ${Math.random() * 100}%;
        top: ${Math.random() * 100}%;
        animation: floatDot ${4 + Math.random() * 6}s ease-in-out ${Math.random() * 4}s infinite alternate;
        box-shadow: 0 0 ${2 + Math.random() * 4}px rgba(201,168,76,0.4);
      `;
      particlesEl.appendChild(dot);
    }
    const style = document.createElement('style');
    style.textContent = `
      @keyframes floatDot {
        0% { transform: translate(0,0); opacity: 0.3; }
        100% { transform: translate(${Math.random() > 0.5 ? '' : '-'}${10 + Math.random() * 20}px, ${Math.random() > 0.5 ? '' : '-'}${10 + Math.random() * 30}px); opacity: 1; }
      }
    `;
    document.head.appendChild(style);
  }

  // ── Set min date for reservation dates ───────────────
  const dateDebut = document.getElementById('date_debut');
  const dateFin = document.getElementById('date_fin');
  if (dateDebut) {
    dateDebut.addEventListener('change', () => {
      if (dateFin) dateFin.min = dateDebut.value;
    });
  }

});
