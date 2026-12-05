<?php
/**
 * Template part for hero section
 * @package Shree_Interior_AG
 */
?>
<section id="hero" class="hero-cinematic">
    <!-- Dynamic Cinematic Background Image Wrapper with Art Direction -->
    <div class="hero-cinematic__bg-wrapper">
      <picture id="heroBgPicture">
        <source media="(max-width: 768px)" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Mobile_view.avif" ) ); ?>" type="image/avif" id="heroBgMobileAvif">
        <source media="(max-width: 768px)" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Mobile_view.webp" ) ); ?>" type="image/webp" id="heroBgMobileWebp">
        <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Desktop_view.avif" ) ); ?>" type="image/avif" id="heroBgDesktopAvif">
        <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Desktop_view.webp" ) ); ?>" type="image/webp" id="heroBgDesktopWebp">
        <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Desktop_view.webp" ) ); ?>" id="heroBgImg" alt="Premium Modular Kitchen &amp; Home Interiors" class="hero-cinematic__bg-img" width="1672" height="941" loading="eager" fetchpriority="high">
      </picture>
      <div class="hero-cinematic__overlay"></div>
    </div>

    <div class="hero-cinematic__container container">
      <!-- Left Side: Frosted Glass Content Card with Category Switcher -->
      <div class="hero-glass-card reveal-up">
        <!-- Godrej Authorised Dealer Badge -->
        <div class="hero-badge-godrej">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
          </svg>
          <span>Authorised Dealer of Godrej</span>
        </div>

        <!-- Interactive Category Switcher Pills -->
        <div class="hero-category-pills">
          <button class="hero-pill active"
            data-category="kitchen"
            data-desktop-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Desktop_view.avif" ) ); ?>"
            data-desktop-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Desktop_view.webp" ) ); ?>"
            data-mobile-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Mobile_view.avif" ) ); ?>"
            data-mobile-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Modular_Kitchen_Mobile_view.webp" ) ); ?>"
            data-before-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
            data-before-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
            data-after-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
            data-after-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          >Modular Kitchen</button>
          <button class="hero-pill"
            data-category="turnkey"
            data-desktop-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/villa_desktop_view.avif" ) ); ?>"
            data-desktop-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/villa_desktop_view.webp" ) ); ?>"
            data-mobile-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/villa_mobile_view.avif" ) ); ?>"
            data-mobile-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/villa_mobile_view.webp" ) ); ?>"
            data-before-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
            data-before-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
            data-after-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
            data-after-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          >Turnkey Interiors</button>
          <button class="hero-pill"
            data-category="living"
            data-desktop-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Living_Room_Desktop_view.avif" ) ); ?>"
            data-desktop-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Living_Room_Desktop_view.webp" ) ); ?>"
            data-mobile-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Living_Room_Mobile_view.avif" ) ); ?>"
            data-mobile-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Living_Room_Mobile_view.webp" ) ); ?>"
            data-before-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
            data-before-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
            data-after-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
            data-after-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          >Living Room</button>
          <button class="hero-pill"
            data-category="bedroom"
            data-desktop-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Bedroom_Desktop_view.avif" ) ); ?>"
            data-desktop-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Bedroom_Desktop_view.webp" ) ); ?>"
            data-mobile-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Bedroom_Mobile_view.avif" ) ); ?>"
            data-mobile-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Bedroom_Mobile_view.webp" ) ); ?>"
            data-before-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
            data-before-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
            data-after-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
            data-after-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          >Bedroom</button>
          <button class="hero-pill"
            data-category="office"
            data-desktop-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Office_Desktop_view.avif" ) ); ?>"
            data-desktop-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Office_Desktop_view.webp" ) ); ?>"
            data-mobile-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Office_Mobile_view.avif" ) ); ?>"
            data-mobile-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Office_Mobile_view.webp" ) ); ?>"
            data-before-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
            data-before-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
            data-after-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
            data-after-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          >Office</button>
        </div>

        <h1 class="hero-glass-title">Premium Home &amp; Turnkey Interiors</h1>
        <p class="hero-glass-subtitle">Transform your home with stunning designs, expert craftsmanship, and precision installation tailored to your lifestyle.</p>

        <div class="hero-glass-actions">
          <button class="btn btn-primary hero-btn-cta" data-modal-trigger>GET FREE ESTIMATE</button>
        </div>

        <div class="hero-glass-footer">
          <div class="hero-rating-box">
            <span class="hero-stars">★★★★★</span>
            <span class="hero-rating-text"><strong>4.9/5</strong> | 1200+ Happy Homeowners</span>
          </div>
          <div class="hero-avatar-stack">
            <div class="hero-avatar" style="background-color: #214099;">RS</div>
            <div class="hero-avatar" style="background-color: #F26522;">MK</div>
            <div class="hero-avatar" style="background-color: #ED1C24;">AR</div>
            <div class="hero-avatar" style="background-color: #2e7d32;">PV</div>
          </div>
        </div>
      </div>

      <!-- Bottom-Right Overlapping Before & After Drag Slider Card -->
      <div class="hero-before-after-card reveal-up">
        <div class="hero-ba-header">
          <span class="hero-ba-title">Real Transformation</span>
        </div>
        <div class="before-after-slider" id="heroBaSlider">
          <div class="ba-image ba-image--before">
            <picture id="heroBeforePicture">
              <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>" type="image/avif" id="heroBeforeAvif">
              <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>" type="image/webp" id="heroBeforeWebp">
              <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>" id="heroBeforeImg" alt="After Interior Transformation" width="1448" height="1086">
            </picture>
          </div>
          <div class="ba-image ba-image--after" id="heroAfterWrapper">
            <picture id="heroAfterPicture">
              <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>" type="image/avif" id="heroAfterAvif">
              <source srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>" type="image/webp" id="heroAfterWebp">
              <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>" id="heroAfterImg" alt="Before Interior Transformation" width="1448" height="1086">
            </picture>
          </div>
          <span class="ba-label ba-label--before">Before</span>
          <span class="ba-label ba-label--after">After</span>
          <div class="ba-handle" id="heroBaHandle">
            <div class="ba-handle-line"></div>
            <div class="ba-handle-circle">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
                <polyline points="9 18 15 12 9 6"/>
              </svg>
            </div>
            <div class="ba-handle-line"></div>
          </div>
        </div>
      </div>

    </div>
  </section>