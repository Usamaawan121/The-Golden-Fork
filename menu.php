<?php include("include/Header.php"); ?>

<main class="menu-page">

  <!-- ===== HERO SECTION ===== -->
  <section class="menu-hero parallax">
    <div class="overlay"></div>
    <div class="hero-content fade-up">
      <h1>Our <span>Menus</span></h1>
      <p>Authentic flavours, handcrafted with passion and artistry.</p>
    </div>
  </section>

  <!-- ===== CATEGORY FILTERS ===== -->
  <section class="menu-categories reveal">
    <div class="container">
      <button class="filter-btn active" data-category="all">All</button>
      <button class="filter-btn" data-category="tasting">Tasting</button>
      <button class="filter-btn" data-category="alacarte">A La Carte</button>
      <button class="filter-btn" data-category="drinks">Drinks</button>
    </div>
  </section>

  <!-- ===== MENU GRID ===== -->
  <section class="menu-grid reveal">
    <div class="container">

      <div class="menu-card" data-category="tasting">
        <img src="https://images.wsj.net/im-66654572?width=700&height=504" alt="Tasting Menu">
        <div class="card-overlay">
          <h3>Tasting Menu</h3>
          <p>7-course journey curated by our Head Chef.</p>
          <a href="#" class="view-btn">View Menu</a>
        </div>
      </div>

      <div class="menu-card" data-category="alacarte">
        <img src="https://quattrofamily.farkbilisim.com/sayfa/resim/141-74c8099e652a56bb4e22579a52f5d79d.webp" alt="A La Carte">
        <div class="card-overlay">
          <h3>A La Carte</h3>
          <p>Signature mains crafted from the finest ingredients.</p>
          <a href="#" class="view-btn">View Menu</a>
        </div>
      </div>

      <div class="menu-card" data-category="drinks">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80" alt="Drinks Menu">
        <div class="card-overlay">
          <h3>Drinks Menu</h3>
          <p>Exclusive cocktails, wines, and fresh brews.</p>
          <a href="#" class="view-btn">View Menu</a>
        </div>
      </div>

      
      
    </div>
  </section>

</main>



<!-- Dine With Us / Book A Table Section -->
<section class="dine-section reveal">
  <div class="dine-container">
    <div class="dine-left">
      <h2>Dine With Us<br>Book A Table</h2>
      <img src="https://www.prashad.co.uk/wp-content/themes/yootheme/cache/64/33196269_10155861714601137_4538725295846326272_o-64afdd44.webp" alt="Dine Table" />
    </div>

    <div class="dine-right">
      <div class="reserve">
        <h3>Reserve Online</h3>
        <p>Book a table online at Golden Fork.</p>
        <a href="reservation.php" class="btn">Book Now</a>
      </div>

      <div class="opening-times">
        <h3>Opening Times</h3>
        <ul>
          <li><strong>Tuesday – Thursday</strong><br>17:00 – 22:30</li>
          <li><strong>Friday</strong><br>17:00 – 23:00</li>
          <li><strong>Saturday</strong><br>12:00 – 23:00</li>
          <li><strong>Sunday</strong><br>12:00 – 22:00</li>
        </ul>
      </div>
    </div>
  </div>
</section>



<?php include("include/Footer.php"); ?>
