<?php
/**
 * Template part for transformations section
 * @package Shree_Interior_AG
 */
?>
<section id="transformations" class="transf-showcase-section section-padding">
    <div class="container">
      <h2 class="section-title text-center reveal-up">Real Transformations</h2>
      <p class="section-subtitle text-center reveal-up">Witness how our precision craftsmanship and tailored turnkey execution turn raw spaces into stunning dream interiors.</p>

      <!-- Category Switcher Tabs -->
      <div class="transf-showcase__track reveal-up">
        <button class="transf-tab-btn active"
          data-bfr-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Living_Room_image.avif" ) ); ?>"
          data-bfr-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Living_Room_image.webp" ) ); ?>"
          data-aft-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Living_Room_image.avif" ) ); ?>"
          data-aft-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Living_Room_image.webp" ) ); ?>"
          data-room="Contemporary Living Room"
          data-location="3BHK Sky Villa, Bandra West"
          data-scope="Italian Marble Flooring, Floating TV Unit &amp; Acoustic Coves"
        >Living Room</button>

        <button class="transf-tab-btn"
          data-bfr-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.avif" ) ); ?>"
          data-bfr-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bedroom_image.webp" ) ); ?>"
          data-aft-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.avif" ) ); ?>"
          data-aft-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bedroom_image.webp" ) ); ?>"
          data-room="Luxury Master Bedroom"
          data-location="Oberoi Exquisite, Goregaon"
          data-scope="Custom Fluted Bed Headboard, Walk-in Wardrobe &amp; Warm Coves"
        >Bedroom</button>

        <button class="transf-tab-btn"
          data-bfr-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Office_image.avif" ) ); ?>"
          data-bfr-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Office_image.webp" ) ); ?>"
          data-aft-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Office_image.avif" ) ); ?>"
          data-aft-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Office_image.webp" ) ); ?>"
          data-room="Executive Director Office"
          data-location="BKC Commercial Complex"
          data-scope="Concealed Wire Management, Walnut Veneer Paneling &amp; Smart Desk"
        >Office</button>

        <button class="transf-tab-btn"
          data-bfr-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bathroom_image.avif" ) ); ?>"
          data-bfr-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Bathroom_image.webp" ) ); ?>"
          data-aft-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bathroom_image.avif" ) ); ?>"
          data-aft-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Bathroom_image.webp" ) ); ?>"
          data-room="Modern Ensuite Bathroom"
          data-location="Hiranandani Estate, Thane"
          data-scope="Full Waterproofing, Large Format Terrazzo Tiles &amp; Grohe Fixtures"
        >Bathroom</button>

        <button class="transf-tab-btn"
          data-bfr-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Kitchen_image.avif" ) ); ?>"
          data-bfr-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Kitchen_image.webp" ) ); ?>"
          data-bfr-jpg="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Kitchen_image.jpg" ) ); ?>"
          data-aft-avif="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Kitchen_image.avif" ) ); ?>"
          data-aft-webp="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Kitchen_image.webp" ) ); ?>"
          data-aft-jpg="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Kitchen_image.jpg" ) ); ?>"
          data-room="Modern Modular Kitchen"
          data-location="Greenwood Residency, Chennai"
          data-scope="Anti-Fingerprint Acrylic Cabinets, Quartz Countertop &amp; Soft-Close Hardware"
        >Kitchen</button>
      </div>

      <!-- Before & After Interactive Slider Container -->
      <div class="transf-slider-wrapper reveal-up">
        <div class="transf-slider" id="transfDedicatedSlider">
          <!-- Layer 1: Base After Image (Full width background, visible on the right half) -->
          <div class="transf-image transf-image--before">
            <picture id="transfBfrPic">
              <source id="transfBfrAvif" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Living_Room_image.avif" ) ); ?>" type="image/avif">
              <source id="transfBfrWebp" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Living_Room_image.webp" ) ); ?>" type="image/webp">
              <img id="transfBfrImg" src="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/After_Living_Room_image.webp" ) ); ?>" alt="After Interior Transformation" width="1672" height="940" loading="lazy">
            </picture>
          </div>

          <!-- Layer 2: Clip Before Image (Width-clipped overlay from left: 0, visible on the left half) -->
          <div class="transf-image transf-image--after" id="transfAfterWrapper">
            <picture id="transfAftPic">
              <source id="transfAftAvif" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Living_Room_image.avif" ) ); ?>" type="image/avif">
              <source id="transfAftWebp" srcset="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Living_Room_image.webp" ) ); ?>" type="image/webp">
              <img id="transfAftImg" src="<?php echo esc_url( get_theme_file_uri( "/assets/images/hero/Before_Living_Room_image.webp" ) ); ?>" alt="Before Interior Transformation" width="1672" height="940" loading="lazy">
            </picture>
          </div>

          <!-- Badges: Left is Before, Right is After -->
          <span class="transf-badge transf-badge--before">Before</span>
          <span class="transf-badge transf-badge--after">After</span>

          <!-- Draggable Split Handle matching Hero Slider style -->
          <div class="transf-handle" id="transfHandle">
            <div class="transf-handle-line"></div>
            <div class="transf-handle-circle">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
                <polyline points="9 18 15 12 9 6"/>
              </svg>
            </div>
            <div class="transf-handle-line"></div>
          </div>
        </div>
      </div>

      <!-- Project Metadata Card -->
      <div class="transf-meta-card reveal-up">
        <div>
          <h3 class="transf-meta-card__room" id="transfRoomTitle">Contemporary Living Room</h3>
          <span class="transf-meta-card__location" id="transfLocation">📍 3BHK Sky Villa, Bandra West</span>
        </div>
        <div class="transf-meta-card__scope">
          <strong>Key Scope:</strong> <span id="transfScope">Italian Marble Flooring, Floating TV Unit &amp; Acoustic Coves</span>
        </div>
      </div>
    </div>
  </section>