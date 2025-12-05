// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();

    const targetId = this.getAttribute('href');
    const targetElement = document.querySelector(targetId);

    if (targetElement) {
      window.scrollTo({
        top: targetElement.offsetTop - 80, // Adjust for sticky header
        behavior: 'smooth'
      });
    }
  });
});

// Update active nav link on scroll
window.addEventListener('scroll', () => {
  let current = '';
  document.querySelectorAll('section[id]').forEach(section => {
    const sectionTop = section.offsetTop;
    const sectionHeight = section.offsetHeight;
    if (window.pageYOffset >= (sectionTop - 100)) {
      current = section.getAttribute('id');
    }
  });

  document.querySelectorAll('nav a').forEach(link => {
    link.classList.remove('active');
    if (link.getAttribute('href') === `#${current}`) {
      link.classList.add('active');
    }
  });
});

// Toggle Mobile Menu
document.getElementById('menuToggle').addEventListener('click', function() {
  this.classList.toggle('active');
  document.querySelector('nav ul').classList.toggle('show');
});

// Fermer le menu mobile au clic sur un lien
document.querySelectorAll('nav a').forEach(link => {
  link.addEventListener('click', () => {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.querySelector('nav ul');
    if (window.innerWidth <= 768) {
      menuToggle.classList.remove('active');
      navMenu.classList.remove('show');
    }
  });
});