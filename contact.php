<?php include("include/Header.php"); ?>

<!-- ===== HERO SECTION ===== -->
<section class="contact-hero parallax">
  <div class="overlay"></div>
  <div class="hero-content fade-up">
    <h1>Contact <span>The Golden Fork</span></h1>
    <p>Let’s create something extraordinary together — your table awaits.</p>
  </div>
</section>

<!-- ===== CONTACT FORM SECTION ===== -->
<section class="contact-form-section">
  <div class="form-container fade-in">
    <form action="contact_handler.php" method="POST" class="contact-form" id="contactForm">
      <h2>Send Us a Message</h2>

      <div class="form-group">
        <input type="text" name="name" required placeholder=" " />
        <label>Your Name</label>
      </div>

      <div class="form-group">
        <input type="email" name="email" required placeholder=" " />
        <label>Email Address</label>
      </div>

      <div class="form-group">
        <textarea name="message" rows="5" required placeholder=" "></textarea>
        <label>Your Message</label>
      </div>

      <button type="submit" name="send" class="submit-btn">Send Message</button>
    </form>
  </div>
</section>





<!-- ===== CONTACT INFO & MAP SECTION ===== -->
<section class="contact-info-map fade-in">
  <div class="info-container">
    <div class="contact-details">
      <h2>Get in Touch</h2>
      <p><i class="fas fa-phone-alt"></i> +92 333 1234567</p>
      <p><i class="fas fa-envelope"></i> info@thegoldenfork.com</p>
      <p><i class="fas fa-map-marker-alt"></i> F-7 Markaz, Islamabad, Pakistan</p>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
      </div>
    </div>

    <div class="map-container">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3313.294948768519!2d73.0479!3d33.7172!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38df951b6c4bcbf1%3A0xb6b0cb9dca6c4cfb!2sF-7%20Markaz%2C%20Islamabad!5e0!3m2!1sen!2s!4v1694010487211!5m2!1sen!2s"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>
  </div>
</section>

<!-- ===== SUCCESS POPUP ===== -->
<div class="success-popup" id="successPopup">
  <div class="popup-content">
    <i class="fas fa-check-circle"></i>
    <h3>Thank You!</h3>
    <p>Your message has been sent successfully. We’ll get back to you soon.</p>
    <button id="closePopup">Close</button>
  </div>
</div>

<?php include("include/Footer.php"); ?>

<!-- ===== JS ANIMATIONS & POPUP ===== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  // Fade-in on scroll
  const revealElements = document.querySelectorAll(".fade-in, .fade-up");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible");
      }
    });
  }, { threshold: 0.2 });
  revealElements.forEach(el => observer.observe(el));

  // Parallax effect for hero
  const hero = document.querySelector(".parallax");
  window.addEventListener("scroll", () => {
    const offset = window.scrollY * 0.4;
    hero.style.backgroundPositionY = offset + "px";
  });

  // Success popup — triggered after PHP redirect
  const popup = document.getElementById("successPopup");
  const closePopup = document.getElementById("closePopup");

  // Show popup when redirected with ?success=1
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('success') === '1') {
    popup.classList.add('show');
  }

  closePopup.addEventListener("click", () => {
    popup.classList.remove("show");
  });
});
</script>
