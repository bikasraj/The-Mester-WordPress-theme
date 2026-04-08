// ===== NAV SCROLL =====
document.addEventListener('DOMContentLoaded', function () {
  const nav = document.querySelector('#site-nav');
  if (nav) {
    window.addEventListener('scroll', function () {
      nav.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  // ===== HAMBURGER =====
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.getElementById('nav-links');
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', function () {
      const isOpen = navLinks.classList.toggle('open');
      hamburger.setAttribute('aria-expanded', isOpen);
      const spans = hamburger.querySelectorAll('span');
      if (isOpen) {
        spans[0].style.transform = 'rotate(45deg) translate(5px,5px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px,-5px)';
      } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '';
        spans[2].style.transform = '';
      }
    });
  }

  // ===== REVEAL ON SCROLL =====
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          observer.unobserve(e.target);
        }
      });
    }, { threshold: 0.1 });
    revealEls.forEach(function (el) { observer.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('visible'); });
  }

  // ===== ACTIVE NAV =====
  const currentUrl = window.location.href;
  document.querySelectorAll('.nav-links a').forEach(function (a) {
    if (a.href === currentUrl || (currentUrl.endsWith('/') && a.href === window.location.origin + '/')) {
      a.classList.add('active');
    }
  });

  // ===== NEWSLETTER FORM =====
  const nf = document.getElementById('newsletter-form');
  if (nf) {
    nf.addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = nf.querySelector('button');
      const orig = btn.textContent;
      btn.textContent = '✓ Subscribed!';
      btn.style.background = '#2a6b3c';
      setTimeout(function () {
        btn.textContent = orig;
        btn.style.background = '';
        nf.reset();
      }, 3000);
    });
  }

  // ===== CONTACT FORM =====
  const cf = document.getElementById('contact-form');
  if (cf) {
    cf.addEventListener('submit', function (e) {
      e.preventDefault();
      const btn = cf.querySelector('[type="submit"]');
      const status = document.getElementById('form-status');
      const origHtml = btn.innerHTML;
      btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Sending...';
      btn.disabled = true;

      const formData = new FormData(cf);
      formData.append('action', 'mester_contact');
      formData.append('nonce', (typeof mesterData !== 'undefined') ? mesterData.nonce : '');

      fetch((typeof mesterData !== 'undefined') ? mesterData.ajaxurl : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body: formData,
      })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data.success) {
          status.style.display = 'block';
          status.style.background = '#dcfce7';
          status.style.color = '#166534';
          status.textContent = '✓ Message sent! We\'ll get back to you within 1 business day.';
          cf.reset();
        } else {
          throw new Error('Failed');
        }
      })
      .catch(function () {
        status.style.display = 'block';
        status.style.background = '#fee2e2';
        status.style.color = '#991b1b';
        status.textContent = 'Something went wrong. Please call us at ' + ((typeof mesterData !== 'undefined' && mesterData.phone) ? mesterData.phone : '+1 (437) 955-7770') + ' or email us directly.';
      })
      .finally(function () {
        btn.innerHTML = origHtml;
        btn.disabled = false;
        setTimeout(function () { status.style.display = 'none'; }, 8000);
      });
    });
  }

  // ===== PORTFOLIO FILTER =====
  const filterBtns = document.querySelectorAll('.filter-btn');
  const portfolioItems = document.querySelectorAll('#portfolio-grid .portfolio-full-item');
  if (filterBtns.length && portfolioItems.length) {
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        portfolioItems.forEach(function (item) {
          const cats = item.getAttribute('data-category') || '';
          if (filter === 'all' || cats.includes(filter)) {
            item.style.display = '';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  }
});
