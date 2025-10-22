<?php include("include/Header.php"); ?>

<!-- ===== RESERVATION SECTION ===== -->
<section class="reservation">
  <div class="overlay"></div>
  <div class="reservation-content fade-in">
    <h2 class="section-title">Reserve Your Table</h2>
    <p class="subtitle">Experience the taste of luxury — book your golden moment now.</p>

    <form id="reservationForm" action="reservation_handler.php" method="POST" class="reservation-form">
      <div class="form-group">
        <input type="text" name="name" required placeholder=" " />
        <label>Your Name</label>
      </div>

      <div class="form-group">
        <input type="email" name="email" required placeholder=" " />
        <label>Your Email</label>
      </div>

      <div class="form-group">
        <input type="date" name="date" required placeholder=" " />
        <label>Date</label>
      </div>

      <div class="form-group">
        <input type="time" name="time" required placeholder=" " />
        <label>Time</label>
      </div>

      <div class="form-group">
        <input type="number" name="guests" required placeholder=" " min="1" />
        <label>Guests</label>
      </div>

      <button type="submit" name="reserve" class="reserve-btn">Reserve Now</button>
    </form>
  </div>
</section>

<!-- ===== SUCCESS POPUP ===== -->
<div id="successPopup" class="popup">
  <div class="popup-content">
    <h2>🎉 Reservation Confirmed!</h2>
    <p>Thank you for choosing <strong>The Golden Fork</strong>.</p>
    <p>Your table has been reserved successfully.<br>We look forward to serving you a luxurious dining experience.</p>
    <button onclick="closePopup()" class="close-btn">Close</button>
  </div>
</div>

<?php include("include/Footer.php"); ?>

<!-- ===== RESERVATION SCRIPT ===== -->
<script>
  const popup = document.getElementById('successPopup');

  // Show popup only when redirected with ?success=1
  document.addEventListener("DOMContentLoaded", () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === '1') {
      popup.classList.add('show');
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  });

  function closePopup() {
    popup.classList.remove('show');
  }
</script>

