<?php get_header(); ?>

<main class="site-main">

  <!-- Announcement Bar -->
  <div class="announcement-bar">
    <p>Sign up and get 25% off on your first order. <a href="#">Sign Up Now</a></p>
  </div>

  <!-- Header -->
  <header class="header">
    <div class="header-content">
      <button class="icon-btn">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu.png" alt="menu" class="nav-icon">
      </button>
      <div class="logo">SHOP.CO</div>
      <div class="header-actions">
        <button class="icon-btn">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/search.png" alt="search" class="nav-icon">
        </button>
        <button class="icon-btn">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/shop.png" alt="cart" class="nav-icon">
        </button>
        <button class="icon-btn">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/admin.png" alt="account" class="nav-icon">
        </button>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-background">
      <div class="hero-content">
        <h1>FIND CLOTHES THAT MATCHES YOUR STYLE</h1>
        <p>Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and
          cater to your sense of style.</p>
        <button class="shop-btn">Shop Now</button>

        <div class="stats-container">
          <div class="stat-row">
            <div class="stat-item">
              <div class="stat-number">200+</div>
              <div class="stat-text">International Brands</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">2,000+</div>
              <div class="stat-text">High-Quality Products</div>
            </div>
            <div class="stat-item">
              <div class="stat-number stat-numbers">30,000+</div>
              <div class="stat-text stat-texts">Happy Customers</div>
            </div>
          </div>
        </div>

        <div class="hero-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image1.jpg" alt="Fashion Model">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Vector (1).png" alt="" class="floating-vector vector1">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Vector (1).png" alt="" class="floating-vector vector2">
        </div>
      </div>
    </div>
  </section>

  <!-- Brands Section -->
  <section class="brands-section">
    <div class="brands-container">
      <div class="brand-row">
        <div class="brand-item brand-itemv">VERSACE</div>
        <div class="brand-item brand-itemz">ZARA</div>
        <div class="brand-item brand-itemg">GUCCI</div>
      </div>
      <div class="brand-roww">
        <div class="brand-item brand-itemp">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/prada-logo-1 1.png" alt="PRADA">
        </div>
        <div class="brand-item brand-itemc">Calvin Klein</div>
      </div>
    </div>
  </section>

  <!-- New Arrivals Section -->
  <section class="new-arrivals">
    <h2>NEW ARRIVALS</h2>
    <div class="products">
      <div class="product-card">
        <div class="product-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Tshirt.png" alt="T-shirt">
        </div>
        <h3>T-shirt with Tape Details</h3>
        <div class="product-rating stars">
          ★★★★☆ <span class="rating-count">(4.5/5)</span>
        </div>
        <div class="price">$120</div>
      </div>

      <div class="product-card">
        <div class="product-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/jeans.png" alt="Skinny Fit Jeans">
          <span class="sale-badge">-30%</span>
        </div>
        <h3>Skinny Fit Jeans</h3>
        <div class="product-rating stars">
          ★★★☆☆ <span class="rating-count">(3.5/5)</span>
        </div>
        <div class="price-container">
          <span class="price">$240</span>
          <span class="original-price">$260</span>
        </div>
      </div>
    </div>
    <button class="view-all-btn">View All</button>
  </section>

</main>

<?php get_footer(); ?>
