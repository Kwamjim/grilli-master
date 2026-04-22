'use strict';

const navToggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('[data-navbar]');
const navLinks = document.querySelectorAll('.nav-link');
const header = document.querySelector('[data-header]');

if (navToggle) {
  navToggle.addEventListener('click', () => {
    nav.classList.toggle('active');
  });
}

navLinks.forEach(link => {
  link.addEventListener('click', () => {
    if (window.innerWidth <= 768) {
      nav.classList.remove('active');
    }
  });
});

document.addEventListener('click', (e) => {
  if (window.innerWidth <= 768) {
    if (!nav.contains(e.target) && !navToggle.contains(e.target)) {
      nav.classList.remove('active');
    }
  }
});

let lastScrollPos = 0;

window.addEventListener('scroll', () => {
  const currentScroll = window.pageYOffset;

  if (currentScroll > 50) {
    header.classList.add('active');
  } else {
    header.classList.remove('active');
  }
  
  lastScrollPos = currentScroll;
});


function setActiveNavLink() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  const navLinks = document.querySelectorAll('.nav-link');
  
  navLinks.forEach(link => {
    link.classList.remove('active', 'current-page');
    
    const linkPage = link.getAttribute('href');
    if (linkPage === currentPage || 
        (currentPage === '' && linkPage === 'index.html') ||
        (currentPage === 'index.html' && linkPage === 'index.html')) {
      link.classList.add('current-page', 'active');
    }
  });
}


document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const href = this.getAttribute('href');

    if (href.startsWith('#')) {
      e.preventDefault();
      const target = document.querySelector(href);
      
      if (target) {
        const headerOffset = 80;
        const elementPosition = target.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    }
  });
});

document.querySelectorAll('form[data-endpoint]').forEach(form => {
  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const submitButton = this.querySelector('button[type="submit"]');
    const endpoint = this.dataset.endpoint;
    const formData = new FormData(this);

    if (!endpoint) return;

    if (submitButton) {
      submitButton.disabled = true;
      submitButton.style.opacity = '0.7';
    }

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      const data = await response.json();

      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Unable to submit form right now.');
      }

      alert(data.message || 'Thanks! Your request has been submitted.');
      this.reset();
    } catch (error) {
      alert(error.message || 'Something went wrong. Please try again.');
    } finally {
      if (submitButton) {
        submitButton.disabled = false;
        submitButton.style.opacity = '1';
      }
    }
  });
});

const observerOptions = {
  root: null,
  rootMargin: '0px',
  threshold: 0.1
};

const menuObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
    }
  });
}, observerOptions);

const menuItems = document.querySelectorAll('.menu-item');
menuItems.forEach(item => {
  menuObserver.observe(item);
});

const dateInput = document.querySelector('input[type="date"]');
if (dateInput) {
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);
}

window.addEventListener('load', () => {
  setActiveNavLink();

  console.log('BOAT Restaurant website loaded successfully! 🚤');
});