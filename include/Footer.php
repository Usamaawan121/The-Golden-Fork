<footer class="golden-footer">
  <div class="footer-container">

    <!-- BRAND INFO -->
    <div class="footer-brand">
      <h2>The Golden Fork</h2>
      <p>Luxury dining experience crafted with passion, precision & perfection.</p>
    </div>

    <!-- QUICK LINKS -->
    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>

    <!-- CONTACT INFO -->
    <div class="footer-contact">
      <h4>Contact Us</h4>
      <p><i class="fas fa-map-marker-alt"></i> Clifton Block 5, Karachi, Pakistan</p>
      <p><i class="fas fa-phone-alt"></i> +92 313 2179456</p>
      <p><i class="fas fa-envelope"></i> contact@goldenfork.com</p>
    </div>

    
<!-- SOCIAL LINKS -->
<div class="footer-social">
  <h4>Follow Us</h4>
  <div class="social-icons">
    <a href="https://wa.me/923001234567" target="_blank" class="social-icon whatsapp" data-label="WhatsApp">
      <i class="fab fa-whatsapp"></i>
    </a>
    <a href="https://www.facebook.com/" target="_blank" class="social-icon facebook" data-label="Facebook">
      <i class="fab fa-facebook-f"></i>
    </a>
    <a href="https://www.linkedin.com/" target="_blank" class="social-icon linkedin" data-label="LinkedIn">
      <i class="fab fa-linkedin-in"></i>
    </a>
  </div>
</div>


  <div class="footer-bottom">
    <p>© <?php echo date("Y"); ?> The Golden Fork | Crafted with passion and perfection.</p>
  </div>
</footer>

<!-- Font Awesome for social icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- ======= JS Animations & Effects ======= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

  /* ---------- Fade-Up Reveal on Scroll ---------- */
  const revealEls = document.querySelectorAll(".reveal");
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("active");
        revealObserver.unobserve(entry.target); // better performance
      }
    });
  }, { threshold: 0.18 });

  revealEls.forEach(el => revealObserver.observe(el));


  /* ---------- About Section Fade Transition ---------- */
  const aboutSection = document.querySelector(".about");
  if (aboutSection) {
    const aboutObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          aboutSection.classList.add("visible");
        } else {
          aboutSection.classList.remove("visible");
        }
      });
    }, { threshold: 0.3 });

    aboutObserver.observe(aboutSection);
  }


  /* ---------- Stagger Animation for Specials or Team ---------- */
  const staggerSection = document.querySelector(".specials, .team-grid");
  if (staggerSection) {
    const items = staggerSection.querySelectorAll(".special-item, .team-member");
    const staggerObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          items.forEach((item, i) => {
            setTimeout(() => item.classList.add("show"), i * 180);
          });
          staggerObserver.unobserve(staggerSection);
        }
      });
    }, { threshold: 0.2 });

    staggerObserver.observe(staggerSection);
  }


  /* ---------- Parallax Background Effect ---------- */
  const parallax = document.querySelector(".about-hero");
  if (parallax && !/Mobi|Android/i.test(navigator.userAgent)) {
    window.addEventListener("scroll", () => {
      const offset = window.scrollY;
      parallax.style.backgroundPosition = `center ${50 + offset * 0.05}%`;
    }, { passive: true });
  }


  /* ---------- Lightbox for Gallery (Optional) ---------- */
  const lightbox = document.getElementById("lightbox");
  const lightboxImg = lightbox ? lightbox.querySelector(".lightbox-img") : null;
  const closeBtn = lightbox ? lightbox.querySelector(".lightbox-close") : null;

  document.querySelectorAll(".gallery-item").forEach(item => {
    item.addEventListener("click", () => {
      if (!lightbox || !lightboxImg) return;
      const src = item.dataset.src || item.querySelector("img").src;
      const alt = item.querySelector("img").alt || "";
      lightboxImg.src = src;
      lightboxImg.alt = alt;
      lightbox.classList.add("open");
      document.body.style.overflow = "hidden";
    });
  });

  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      lightbox.classList.remove("open");
      document.body.style.overflow = "";
    });
  }

  if (lightbox) {
    lightbox.addEventListener("click", e => {
      if (e.target === lightbox) {
        lightbox.classList.remove("open");
        document.body.style.overflow = "";
      }
    });
  }

});
document.addEventListener("DOMContentLoaded", () => {
  const faders = document.querySelectorAll(".fade-in");

  const appearOptions = {
    threshold: 0.3,
    rootMargin: "0px 0px -50px 0px"
  };

  const appearOnScroll = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add("visible");
      observer.unobserve(entry.target);
    });
  }, appearOptions);

  faders.forEach(fader => {
    appearOnScroll.observe(fader);
  });
});

</script>
<script>
document.addEventListener("DOMContentLoaded", () => {

  // Scroll reveal animations
  const reveals = document.querySelectorAll(".reveal");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("active");
    });
  }, { threshold: 0.2 });
  reveals.forEach(el => observer.observe(el));

  // Category filtering
  const buttons = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".menu-card");

  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      buttons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      const category = btn.dataset.category;
      cards.forEach(card => {
        if (category === "all" || card.dataset.category === category) {
          card.style.display = "block";
          setTimeout(() => card.classList.add("active"), 100);
        } else {
          card.style.display = "none";
          card.classList.remove("active");
        }
      });
    });
  });

});


</script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const faders = document.querySelectorAll(".fade-in");

    const appearOptions = {
      threshold: 0.3,
      rootMargin: "0px 0px -50px 0px"
    };

    const appearOnScroll = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("visible");
        observer.unobserve(entry.target);
      });
    }, appearOptions);

    faders.forEach(fader => {
      appearOnScroll.observe(fader);
    });
  });
</script>


</body>
</html>
