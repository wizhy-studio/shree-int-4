<?php
/**
 * Template part for blog-preview section
 * @package Shree_Interior_AG
 */
?>
<section id="blog" class="blog-preview section-padding">
    <div class="blog-preview__container container">
      <h2 class="section-title text-center reveal-up">Latest Insights</h2>
      <p class="section-subtitle text-center reveal-up">Expert interior design advice, material comparison guides, and architectural styling trends.</p>
      
      <div class="blog-preview__grid">
        <!-- Blog 1 -->
        <div class="blog-preview__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_11.jpg" ) ); ?>" alt="Modular Kitchen Trends" class="blog-preview__img" width="800" height="533" loading="lazy">
          <div class="blog-preview__body">
            <span class="blog-preview__date">June 15, 2026</span>
            <h3 class="blog-preview__title">10 Modular Kitchen Trends Transforming Indian Homes in 2026</h3>
            <a href="#" class="blog-preview__link">Read More →</a>
          </div>
        </div>
        
        <!-- Blog 2 -->
        <div class="blog-preview__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_8.jpg" ) ); ?>" alt="False Ceiling Guide" class="blog-preview__img" width="800" height="1422" loading="lazy">
          <div class="blog-preview__body">
            <span class="blog-preview__date">June 8, 2026</span>
            <h3 class="blog-preview__title">How to Choose the Perfect False Ceiling for Every Room</h3>
            <a href="#" class="blog-preview__link">Read More →</a>
          </div>
        </div>
        
        <!-- Blog 3 -->
        <div class="blog-preview__card reveal-up">
          <img src="<?php echo esc_url( get_theme_file_uri( "/assets/images/portfolio/img_9.jpg" ) ); ?>" alt="Small Space Design" class="blog-preview__img" width="800" height="533" loading="lazy">
          <div class="blog-preview__body">
            <span class="blog-preview__date">May 28, 2026</span>
            <h3 class="blog-preview__title">Small Space, Big Impact: Interior Design Tips for Compact Apartments</h3>
            <a href="#" class="blog-preview__link">Read More →</a>
          </div>
        </div>
      </div>
      <div class="text-center" style="margin-top: 40px;">
        <a href="#" class="blog__view-all">View All Blogs →</a>
      </div>
    </div>
  </section>