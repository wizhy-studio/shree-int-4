<?php
/**
 * Template part for portfolio section
 * @package Shree_Interior_AG
 */
?>
<section id="portfolio" class="gallery">
    <div class="gallery__header container">
      <h2 class="section-title text-center reveal-up">Our Premium Projects</h2>
      <p class="section-subtitle reveal-up">A curated selection of our residential and commercial design completions in Chennai & Vellore.</p>
    </div>
    
    <div class="gallery__container-relative" id="galleryContainer">
      <div class="gallery__drag-badge" id="galleryDragBadge">Drag</div>
      
      <div class="gallery__track" id="galleryTrack">
        <!-- Project 1 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_12.jpg" ) ); ?>" alt="Modern Living Room" width="800" height="422" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Modern Living Room</h3>
            <span class="gallery__category">Residential</span>
          </div>
        </div>
        
        <!-- Project 2 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_26.jpg" ) ); ?>" alt="Luxury Kitchen Design" width="800" height="530" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Luxury Kitchen Design</h3>
            <span class="gallery__category">Modular Kitchen</span>
          </div>
        </div>
        
        <!-- Project 3 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/corporate_office.jpg" ) ); ?>" alt="Corporate Office" width="800" height="533" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Corporate Office</h3>
            <span class="gallery__category">Commercial</span>
          </div>
        </div>
        
        <!-- Project 4 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_25.jpg" ) ); ?>" alt="Premium Villa" width="800" height="533" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Premium Villa</h3>
            <span class="gallery__category">Residential</span>
          </div>
        </div>
        
        <!-- Project 5 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/designer_bathroom.jpg" ) ); ?>" alt="Designer Bathroom" width="800" height="534" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Designer Bathroom</h3>
            <span class="gallery__category">Renovation</span>
          </div>
        </div>
        
        <!-- Project 6 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_1.jpg" ) ); ?>" alt="Minimalist Bedroom" width="800" height="800" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Minimalist Bedroom</h3>
            <span class="gallery__category">Residential</span>
          </div>
        </div>
        
        <!-- Project 7 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_16.jpg" ) ); ?>" alt="Elegant Dining Space" width="800" height="890" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Elegant Dining Space</h3>
            <span class="gallery__category">Furniture</span>
          </div>
        </div>
        
        <!-- Project 8 -->
        <div class="gallery__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_2.jpg" ) ); ?>" alt="Cozy Kids Room" width="800" height="586" loading="lazy">
          <div class="gallery__overlay">
            <h3 class="gallery__name">Cozy Kids Room</h3>
            <span class="gallery__category">Residential</span>
          </div>
        </div>
      </div>
    </div>
  </section>