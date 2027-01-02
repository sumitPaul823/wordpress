<?php
if ( is_home() ) {
    get_template_part( 'index' );
    return;
}
get_header();
?>
<main class="wrap" id="main">
    <?php while ( have_posts() ) : the_post(); ?>
        <?php if ( post_password_required() ) : the_content(); else : ?>
            <?php get_template_part( 'template-parts/hero' ); ?>
            <?php get_template_part( 'template-parts/services' ); ?>
            <?php if ( get_the_content() ) : ?>
                <div class="entry"><?php the_content(); wp_link_pages(); ?></div>
            <?php endif; ?>
            <?php get_template_part( 'template-parts/contact' );?>
      
            ?>
        <?php endif; ?>
    <?php endwhile; ?>
</main>

<div class="container">
          <?php  get_field( 'field_e3f3wub'); ?>
</div>
<?php get_footer(); ?>
