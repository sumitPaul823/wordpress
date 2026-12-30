<?php get_header(); ?>
<main class="wrap inner" id="main">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class( 'entry' ); ?>>
            <?php the_title( '<h1>', '</h1>' ); ?>
            <p><?php echo esc_html( get_the_date() ); ?></p>
            <?php the_post_thumbnail( 'large' ); ?>
            <?php the_content(); wp_link_pages(); ?>
        </article>
        <?php the_post_navigation(); ?>
        <?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
