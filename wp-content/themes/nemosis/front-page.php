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
            <?php get_template_part( 'template-parts/contact' ); ?>
        <?php endif; ?>
    <?php endwhile; ?>
    <button type="button" commandfor="confirm-delete" command="show-modal">
  Delete
</button>

<dialog id="confirm-delete" aria-labelledby="confirm-title">
  <h2 id="confirm-title">Delete this item?</h2>
  <p>This can't be undone.</p>

  <form method="post" action="/items/123/delete">
    <button type="button" commandfor="confirm-delete" command="close" autofocus>
      Cancel
    </button>
    <button type="submit" class="danger">Yes, delete</button>
  </form>
</dialog>
</main>
<?php get_footer(); ?>
