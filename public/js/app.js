// Custom JS for PortoIndah

document.addEventListener('DOMContentLoaded', function() {
  // Navbar active state
  document.querySelectorAll('.nav-menu ul li').forEach(function(li) {
    li.addEventListener('click', function() {
      document.querySelectorAll('.nav-menu ul li').forEach(function(item) {
        item.classList.remove('active');
      });
      li.classList.add('active');
    });
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({
        behavior: 'smooth'
      });
    });
  });

  // Simple animation for project cards
  var cards = document.querySelectorAll('.project-card');
  cards.forEach(function(card, i) {
    card.style.opacity = 0;
    setTimeout(function() {
      card.style.transition = 'opacity 0.7s';
      card.style.opacity = 1;
    }, 200 * i);
  });
});
