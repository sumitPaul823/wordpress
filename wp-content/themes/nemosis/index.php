<?php get_header(); ?>
<main class="wrap inner" id="main">
    <?php if ( is_archive() ) : the_archive_title( '<h1>', '</h1>' ); the_archive_description();
    elseif ( is_search() ) : ?>
        <h1>Results for “<?php echo esc_html( get_search_query( false ) ); ?>”</h1>
    <?php else : ?>
        <h1><?php echo esc_html( single_post_title( '', false ) ?: 'Blog' ); ?></h1>
    <?php endif; ?>
    <?php if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article <?php post_class( 'listing' ); ?>>
                <?php the_post_thumbnail( 'large' ); ?>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; the_posts_pagination();
    else : ?>
        <p>No posts found.</p>
        <?php get_search_form(); endif; ?>
</main>
<?php get_footer(); ?>
