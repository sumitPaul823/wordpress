<?php
if ( is_home() ) {
    get_template_part( 'index' );
    return;
}
get_header();
?>


<div class="container">
          <?php  get_field( 'field_e3f3wub'); ?>
</div>
<?php get_footer(); ?>
