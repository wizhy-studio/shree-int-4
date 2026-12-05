<?php
/**
 * The template for displaying the front page
 *
 * @package Shree_Interior_AG
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/process' );
get_template_part( 'template-parts/transformations' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/capabilities' );
get_template_part( 'template-parts/portfolio' );
get_template_part( 'template-parts/success-stories' );
get_template_part( 'template-parts/why-us' );
get_template_part( 'template-parts/testimonials' );
get_template_part( 'template-parts/blog-preview' );
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/contact' );
get_template_part( 'template-parts/partner' );

get_footer();
