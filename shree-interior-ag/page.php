<?php
/**
 * Main Template File
 *
 * @package Shree_Interior_AG
 */

get_header();
?>

<div class="container section-padding" style="min-height: 60vh; padding-top: 140px;">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h1 class="section-title"><?php the_title(); ?></h1>
            <div class="entry-content" style="font-size: 1.1rem; line-height: 1.8; margin-top: 2rem;">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; else : ?>
        <div class="text-center">
            <h1 class="section-title">Page Not Found</h1>
            <p>Sorry, the page you are looking for does not exist.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary" style="margin-top: 2rem; display: inline-block;">Return to Home</a>
        </div>
    <?php endif; ?>
</div>

<?php
get_footer();
