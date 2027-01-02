<?php
if ( is_home() ) {
    get_template_part( 'index' );
    return;
}
get_header();
?>


<div class="container">
          <?php  get_field( 'field_zdeym9g'); ?>
</div>
<?php get_footer(); ?>
