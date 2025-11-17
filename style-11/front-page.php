<?php get_header(); ?>

<main class="site-main">

  <!-- Announcement Bar -->
  <?php
    // Simple announcement bar: read from the static Front Page (recommended)
    $front_id = intval( get_option( 'page_on_front' ) );
    if ( $front_id && function_exists( 'get_field' ) ) {
      $announcement_text = get_field( 'announcement_text', $front_id );
      $announcement_link = get_field( 'announcement_link', $front_id );
    } elseif ( function_exists( 'get_field' ) ) {
      // fallback to current context
      $announcement_text = get_field( 'announcement_text' );
      $announcement_link = get_field( 'announcement_link' );
    } else {
      // no ACF: try raw post meta on front page
      $announcement_text = $front_id ? get_post_meta( $front_id, 'announcement_text', true ) : '';
      $announcement_link = $front_id ? get_post_meta( $front_id, 'announcement_link', true ) : '';
    }

    if ( $announcement_text ) :
  ?>
    <div class="announcement-bar">
      <p>
        <?php echo esc_html( $announcement_text ); ?>
        <?php if ( $announcement_link ) :
          if ( is_array( $announcement_link ) ) {
            $alink_url = $announcement_link['url'] ?? '';
            $alink_title = $announcement_link['title'] ?? 'Sign Up Now';
            $alink_target = $announcement_link['target'] ? $announcement_link['target'] : '';
          } else {
            $alink_url = $announcement_link;
            $alink_title = 'Sign Up Now';
            $alink_target = '';
          }
        ?>
          <a href="<?php echo esc_url( $alink_url ); ?>" <?php echo $alink_target ? 'target="'.esc_attr($alink_target).'"' : ''; ?>>
            <?php echo esc_html( $alink_title ); ?>
          </a>
        <?php endif; ?>
      </p>
    </div>
  <?php endif; ?>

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
      <!-- Decorative Vector Shapes -->
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Vector.png" alt="" class="vector-shape vector-shape-1">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Vector (1).png" alt="" class="vector-shape vector-shape-2">
      
      <div class="hero-content">
        <h1><?php the_field('hero_heading'); ?></h1>
        <p><?php the_field('hero_subheading'); ?></p>
        <a href="<?php the_field('hero_button_link'); ?>" class="shop-btn">
          <?php the_field('hero_button_text'); ?>
        </a>

        <div class="stats-container">
          <div class="stat-row">
            <div class="stat-item">
              <?php $stat1 = get_field('stat_1_number'); ?>
              <div class="stat-number"><?php echo $stat1 ? esc_html($stat1) : '200+'; ?></div>
              <?php $stat1_label = get_field('stat_1_label'); ?>
              <div class="stat-text"><?php echo $stat1_label ? esc_html($stat1_label) : 'International Brands'; ?></div>
            </div>
            <div class="stat-item">
              <?php $stat2 = get_field('stat_2_number'); ?>
              <div class="stat-number"><?php echo $stat2 ? esc_html($stat2) : '2,000+'; ?></div>
              <?php $stat2_label = get_field('stat_2_label'); ?>
              <div class="stat-text"><?php echo $stat2_label ? esc_html($stat2_label) : 'High-Quality Products'; ?></div>
            </div>
            <div class="stat-item">
              <?php $stat3 = get_field('stat_3_number'); ?>
              <div class="stat-number"><?php echo $stat3 ? esc_html($stat3) : '30,000+'; ?></div>
              <?php $stat3_label = get_field('stat_3_label'); ?>
              <div class="stat-text"><?php echo $stat3_label ? esc_html($stat3_label) : 'Happy Customers'; ?></div>
            </div>
          </div>
        </div>

        <div class="hero-image">
          <?php $hero_image = get_field('hero_image'); ?>
          <?php if( $hero_image ): ?>
            <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>">
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Brands Section -->
  <section class="brands-section">
    <div class="brands-container">
      <!-- Dynamic Brand Logos via ACF -->
      <?php 
      $brand_logos = array('brand_logo_1', 'brand_logo_2', 'brand_logo_3', 'brand_logo_4', 'brand_logo_5');
      foreach( $brand_logos as $brand_field ):
        $logo = get_field($brand_field);
        if( $logo ):
      ?>
        <div class="brand-item">
          <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>">
        </div>
      <?php 
        endif;
      endforeach; 
      ?>
    </div>
  </section>

  <!-- New Arrivals Section -->
  <section class="new-arrivals">
    <h2>NEW ARRIVALS</h2>
    <div class="products">
      <!-- Dynamic Products via ACF Fields (4 numbered products) -->
      <?php 
      for( $i = 1; $i <= 4; $i++ ):
        $image = get_field("product_{$i}_image");
        $title = get_field("product_{$i}_title");
        $rating = get_field("product_{$i}_rating");
        $price = get_field("product_{$i}_price");
        $original_price = get_field("product_{$i}_original_price");
        $discount_badge = get_field("product_{$i}_discount_badge");

        // Skip if no image (empty product slot)
        if( !$image ) continue;
      ?>
        <div class="product-card">
          <div class="product-image">
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ? $image['alt'] : $title); ?>">

            <?php if( $discount_badge ): ?>
              <span class="sale-badge"><?php echo esc_html($discount_badge); ?></span>
            <?php endif; ?>
          </div>

          <h3><?php echo esc_html($title); ?></h3>

          <div class="product-rating stars">
            <?php 
            $rating_int = intval($rating ? $rating : 0);
            for($j = 1; $j <= 5; $j++) {
              echo ($j <= $rating_int) ? '★' : '☆';
            }
            ?>
            <span class="rating-count">(<?php echo esc_html($rating ? $rating : '0'); ?>/5)</span>
          </div>

          <div class="price-container">
            <span class="price">$<?php echo esc_html($price ? $price : '0'); ?></span>
            <?php if( $original_price ): ?>
              <span class="original-price">$<?php echo esc_html($original_price); ?></span>
            <?php endif; ?>
          </div>
        </div>
      <?php 
      endfor;
      ?>
    </div>

    <button class="view-all-btn">View All</button>
  </section>

</main>

<?php get_footer(); ?>
