<?php
/**
 * Template Name: Portfolio Page
 */
$shree_active_cat = '';
if ( isset( $_GET['category'] ) ) {
    $shree_active_cat = sanitize_title( wp_unslash( $_GET['category'] ) );
} elseif ( get_query_var( 'portfolio_tab', '' ) ) {
    $shree_active_cat = sanitize_title( get_query_var( 'portfolio_tab', '' ) );
} elseif ( isset( $_GET['tab'] ) ) {
    $shree_active_cat = sanitize_title( wp_unslash( $_GET['tab'] ) );
} elseif ( isset( $_SERVER['REQUEST_URI'] ) && preg_match( '#/portfolio/([^/?]+)/?#', wp_unslash( $_SERVER['REQUEST_URI'] ), $m ) ) {
    $shree_active_cat = sanitize_title( $m[1] );
}
if ( empty( $shree_active_cat ) ) {
    $shree_active_cat = 'all';
}
get_header();
?>
<style>
    .portfolio-content {
      padding-top: 140px;
      padding-bottom: 80px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .portfolio-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      margin-top: 40px;
    }
    .portfolio-grid .gallery__card {
      width: 100% !important;
      max-width: 380px;
      height: 450px !important;
      margin: 0 auto;
      transition: transform 0.4s ease, opacity 0.4s ease;
    }
    .portfolio-filter {
      position: relative;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 15px;
      margin: 30px 0;
      z-index: 1;
    }
    .portfolio-filter__active-bg {
      position: absolute;
      background: var(--primary-orange);
      border-radius: 30px;
      box-shadow: 0 4px 15px rgba(242, 101, 34, 0.3);
      z-index: -1;
      will-change: left, right, top, height;
      pointer-events: none;
    }
    .filter-btn {
      background: transparent;
      border: 1px solid rgba(0, 0, 0, 0.1);
      color: var(--brand-blue);
      padding: 10px 24px;
      border-radius: 30px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      z-index: 2;
      transition: color 0.3s ease, border-color 0.3s ease;
    }
    .filter-btn:hover, .filter-btn.active {
      background: transparent !important;
      box-shadow: none !important;
      border-color: transparent !important;
    }
    .filter-btn:hover {
      color: var(--primary-orange) !important;
    }
    .filter-btn.active {
      color: var(--text-light) !important;
    }
    @media (max-width: 1024px) {
      .portfolio-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 767px) {
      .portfolio-grid {
        grid-template-columns: 1fr;
      }
      .portfolio-grid .gallery__card {
        height: 380px !important;
      }
    }
  </style>
<main class="portfolio-content container">
    <h1 style="text-align: center; margin-bottom: 12px; color: var(--brand-blue); font-size: 2.8rem; font-weight: 700;">Our Portfolio</h1>
    <p style="text-align: center; margin-bottom: 40px; color: var(--text-muted); max-width: 650px; margin-left: auto; margin-right: auto; font-size: 1.05rem; line-height: 1.7;">
      Explore a curated collection of our premium residential and commercial design completions across Chennai & Vellore.
    </p>

    <!-- Filter Bar with active indicator block -->
    <div class="portfolio-filter">
      <div class="portfolio-filter__active-bg"></div>
      <button class="filter-btn active" data-filter="all">All Projects</button>
      <button class="filter-btn" data-filter="kitchen">Kitchen</button>
      <button class="filter-btn" data-filter="bedroom">Bedroom</button>
      <button class="filter-btn" data-filter="living-room">Living Room</button>
        <button class="filter-btn" data-filter="dining-room">Dining Room</button>
        <button class="filter-btn" data-filter="kids-room">Kids Room</button>
      <button class="filter-btn" data-filter="commercial">Commercial</button>
      <button class="filter-btn" data-filter="others">Others</button>
    </div>

    <!-- Portfolio Grid (12 Items) -->
    <?php ob_start(); ?>
    <div class="portfolio-grid">
      <!-- Item 1 -->
      <div class="gallery__card reveal-up" data-category="kitchen">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_9.jpg' ) ); ?>" alt="Elegant Island Kitchen" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Elegant Island Kitchen</h3>
          <span class="gallery__category">Kitchen</span>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="gallery__card reveal-up" data-category="bedroom">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_1.jpg' ) ); ?>" alt="Modern Royal Bedroom" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Modern Royal Bedroom</h3>
          <span class="gallery__category">Bedroom</span>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="gallery__card reveal-up" data-category="living-room">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_12.jpg' ) ); ?>" alt="Luxury Open Living Room" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Luxury Open Living Room</h3>
          <span class="gallery__category">Living Room</span>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="gallery__card reveal-up" data-category="commercial">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_27.jpg' ) ); ?>" alt="Premium Executive Office" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Premium Executive Office</h3>
          <span class="gallery__category">Commercial</span>
        </div>
      </div>

      <!-- Item 5 -->
      <div class="gallery__card reveal-up" data-category="others">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_11.jpg' ) ); ?>" alt="Chic Dining Space" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Chic Dining Space</h3>
          <span class="gallery__category">Others</span>
        </div>
      </div>

      <!-- Item 6 -->
      <div class="gallery__card reveal-up" data-category="kitchen">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_23.jpg' ) ); ?>" alt="Minimalist Modular Kitchen" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Minimalist Modular Kitchen</h3>
          <span class="gallery__category">Kitchen</span>
        </div>
      </div>

      <!-- Item 7 -->
      <div class="gallery__card reveal-up" data-category="bedroom">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_2.jpg' ) ); ?>" alt="Cozy Kids Bedroom" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Cozy Kids Bedroom</h3>
          <span class="gallery__category">Bedroom</span>
        </div>
      </div>

      <!-- Item 8 -->
      <div class="gallery__card reveal-up" data-category="living-room">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_19.jpg' ) ); ?>" alt="Contemporary Lounge Area" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Contemporary Lounge Area</h3>
          <span class="gallery__category">Living Room</span>
        </div>
      </div>

      <!-- Item 9 -->
      <div class="gallery__card reveal-up" data-category="commercial">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_28.jpg' ) ); ?>" alt="Sleek Conference Room" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Sleek Conference Room</h3>
          <span class="gallery__category">Commercial</span>
        </div>
      </div>

      <!-- Item 10 -->
      <div class="gallery__card reveal-up" data-category="living-room">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_20.jpg' ) ); ?>" alt="Modern Gypsum Ceiling Design" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Modern Gypsum Ceiling Design</h3>
          <span class="gallery__category">Living Room</span>
        </div>
      </div>

      <!-- Item 11 -->
      <div class="gallery__card reveal-up" data-category="kitchen">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_24.jpg' ) ); ?>" alt="Premium Parallel Kitchen" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Premium Parallel Kitchen</h3>
          <span class="gallery__category">Kitchen</span>
        </div>
      </div>

      <!-- Item 12 -->
      <div class="gallery__card reveal-up" data-category="bedroom">
        <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_3.jpg' ) ); ?>" alt="Designer Walk-in Closet" loading="lazy">
        <div class="gallery__overlay">
          <h3 class="gallery__name">Designer Walk-in Closet</h3>
          <span class="gallery__category">Bedroom</span>
        </div>
      </div>
    </div>

    <!-- Partner With Us Section (Interactive Image Trail) -->
    <section class="partner-section" id="partner-with-us">
      <div class="container">
        <div class="partner-card reveal-up" id="partnerCard">
          <div class="partner-trail-container" id="partnerTrail"></div>
          <div class="partner-content">
            <span class="partner-tag">Collaborate & Transform</span>
            <h2 class="partner-title text-center">Let's Design Your Creative Space</h2>
            <p class="partner-description">Join hands with Shree Interior to craft bespoke luxury spaces. Whether you're an architect, homeowner, or developer, let's bring extraordinary design concepts to life.</p>
            <button class="partner-cta-btn" data-modal-trigger>
              <div class="partner-avatar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
              </div>
              <span>Book Free Consultation</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="partner-btn-arrow">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </button>
          </div>
        
      </div>
      <!-- Dining Room -->
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_11.jpg' ) ); ?>" alt="Luxury Dining Room" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Elegant Family Dining</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_12.jpg' ) ); ?>" alt="Modern Dining Space" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Contemporary Crockery &amp; Dining</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_13.jpg' ) ); ?>" alt="Designer Dining Unit" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Minimalist Marble Dining</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_14.jpg' ) ); ?>" alt="Warm Wood Dining" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Warm Teakwood Dining Suite</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_15.jpg' ) ); ?>" alt="Open Plan Dining" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Open-Plan Living &amp; Dining</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="dining-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_16.jpg' ) ); ?>" alt="Compact Dining Nook" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Dining Room</span>
          <h3>Bespoke Crockery &amp; Bar Unit</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>

      <!-- Kids Room -->
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_2.jpg' ) ); ?>" alt="Kids Bedroom Design" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Playful Study &amp; Kids Suite</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_17.jpg' ) ); ?>" alt="Modern Kids Room" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Compact Bunk &amp; Storage Room</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_18.jpg' ) ); ?>" alt="Kids Study Corner" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Ergonomic Study &amp; Wardrobe</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_1.jpg' ) ); ?>" alt="Twin Kids Bedroom" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Pastel Twin Bedroom</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_9.jpg' ) ); ?>" alt="Teenager Bedroom" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Contemporary Teenager Suite</h3>
          <p>Chennai, Tamil Nadu</p>
        </div>
      </div>
      <div class="gallery__card" data-category="kids-room" style="opacity:1;transform:none;">
        <div class="gallery__image">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/portfolio/img_6.jpg' ) ); ?>" alt="Kids Storage Bedroom" loading="lazy">
        </div>
        <div class="gallery__overlay">
          <span class="gallery__tag">Kids Room</span>
          <h3>Smart Modular Kids Room</h3>
          <p>Vellore, Tamil Nadu</p>
        </div>
      </div>

      </div>
    <?php
    $shree_grid_html = ob_get_clean();
    if ( 'all' !== $shree_active_cat ) {
        $shree_grid_html = preg_replace_callback(
            '/(<div\b[^>]*\bdata-category="([^"]+)"[^>]*)(>)/i',
            function ( $matches ) use ( $shree_active_cat ) {
                if ( $matches[2] === $shree_active_cat ) {
                    return $matches[0];
                }
                if ( stripos( $matches[1], 'style="' ) !== false ) {
                    return preg_replace( '/style="([^"]*)"/i', 'style="$1;display:none;"', $matches[1], 1 ) . $matches[3];
                }
                return $matches[1] . ' style="display:none;"' . $matches[3];
            },
            $shree_grid_html
        );
    }
    echo $shree_grid_html;
    ?>
    </section>
  </main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var buttons = document.querySelectorAll('.filter-btn');
  var cards = document.querySelectorAll('[data-category]');

  function applyFilter(filter, updateUrl) {
    if (updateUrl && window.history && window.history.replaceState) {
      var newUrl = filter === 'all' ? '/portfolio/' : '/portfolio/' + encodeURIComponent(filter) + '/';
      window.history.replaceState(null, '', newUrl);
    }
    buttons.forEach(function(b) {
      b.classList.toggle('active', b.getAttribute('data-filter') === filter);
    });
    cards.forEach(function(card) {
      var cat = card.getAttribute('data-category');
      if (filter === 'all' || cat === filter) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }

  buttons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      applyFilter(btn.getAttribute('data-filter'), true);
    });
  });

  var phpTab = <?php echo wp_json_encode( sanitize_title( $shree_active_cat === 'all' ? '' : $shree_active_cat ) ); ?>;
  var params = new URLSearchParams(window.location.search);
  var tab = phpTab || params.get('category') || params.get('tab');
  if (!tab) {
    var m = window.location.pathname.match(/\/portfolio\/([^\/]+)\/?$/);
    if (m && m[1]) tab = m[1];
  }
  if (tab) {
    applyFilter(tab, false);
  }
});
</script>

<style>
.portfolio-filter .filter-btn.active {
  background: var(--brand-blue) !important;
  background-color: var(--brand-blue) !important;
  color: #ffffff !important;
  border-color: var(--brand-blue) !important;
}
</style>
<?php
get_footer();
