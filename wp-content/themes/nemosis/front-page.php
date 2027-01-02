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
<?php
/**
 * Frontend CRUD for "Student" records.
 * Usage: put [student_crud] on any page. Only logged-in users who can edit posts can manage records.
 * Data is stored as a custom post type, so no custom table is needed (safe for CI/CD deploys).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


	?>
	<div class="ds-crud">

		<?php if ( isset( $messages[ $msg_key ] ) ) : ?>
			<p class="ds-notice ds-notice--<?php echo esc_attr( $messages[ $msg_key ][0] ); ?>" role="status">
				<?php echo esc_html( $messages[ $msg_key ][1] ); ?>
			</p>
		<?php endif; ?>

		<!-- CREATE / UPDATE -->
		<section class="ds-card">
			<h2 class="ds-card__title"><?php echo $editing ? 'Edit student' : 'Add student'; ?></h2>

			<form class="ds-form" method="post" action="<?php echo esc_url( $post_url ); ?>">
				<input type="hidden" name="action" value="ds_student_save">
				<input type="hidden" name="student_id" value="<?php echo esc_attr( $editing ? $edit_id : 0 ); ?>">
				<?php wp_nonce_field( 'ds_student_save' ); ?>

				<div class="ds-field">
					<label for="ds-name">Name <span aria-hidden="true">*</span></label>
					<input type="text" id="ds-name" name="name" required value="<?php echo esc_attr( $values['name'] ); ?>">
				</div>

				<div class="ds-field">
					<label for="ds-class">Class</label>
					<input type="text" id="ds-class" name="class_name" value="<?php echo esc_attr( $values['class'] ); ?>">
				</div>

				<div class="ds-field">
					<label for="ds-phone">Phone</label>
					<input type="tel" id="ds-phone" name="phone" value="<?php echo esc_attr( $values['phone'] ); ?>">
				</div>

				<div class="ds-field">
					<label for="ds-email">Email</label>
					<input type="email" id="ds-email" name="email" value="<?php echo esc_attr( $values['email'] ); ?>">
				</div>

				<div class="ds-actions">
					<button type="submit" class="ds-btn ds-btn--primary"><?php echo $editing ? 'Update' : 'Add student'; ?></button>
					<?php if ( $editing ) : ?>
						<a class="ds-btn ds-btn--ghost" href="<?php echo esc_url( $page_url ); ?>">Cancel</a>
					<?php endif; ?>
				</div>
			</form>
		</section>

		<!-- READ -->
		<section class="ds-card">
			<h2 class="ds-card__title">All students (<?php echo (int) $students->post_count; ?>)</h2>

			<?php if ( $students->have_posts() ) : ?>
				<div class="ds-table-wrap">
					<table class="ds-table">
						<thead>
							<tr>
								<th>Name</th>
								<th>Class</th>
								<th>Phone</th>
								<th>Email</th>
								<th class="ds-table__actions">Actions</th>
							</tr>
						</thead>
						<tbody>
						<?php
						while ( $students->have_posts() ) :
							$students->the_post();
							$sid = get_the_ID();
							?>
							<tr>
								<td data-label="Name"><?php echo esc_html( get_the_title() ); ?></td>
								<td data-label="Class"><?php echo esc_html( get_post_meta( $sid, 'ds_class', true ) ); ?></td>
								<td data-label="Phone"><?php echo esc_html( get_post_meta( $sid, 'ds_phone', true ) ); ?></td>
								<td data-label="Email"><?php echo esc_html( get_post_meta( $sid, 'ds_email', true ) ); ?></td>
								<td data-label="Actions" class="ds-table__actions">
									<a class="ds-btn ds-btn--small" href="<?php echo esc_url( add_query_arg( 'edit', $sid, $page_url ) ); ?>">Edit</a>

									<form class="ds-inline" method="post" action="<?php echo esc_url( $post_url ); ?>"
										onsubmit="return confirm('Delete this student?');">
										<input type="hidden" name="action" value="ds_student_delete">
										<input type="hidden" name="student_id" value="<?php echo esc_attr( $sid ); ?>">
										<?php wp_nonce_field( 'ds_student_delete_' . $sid ); ?>
										<button type="submit" class="ds-btn ds-btn--small ds-btn--danger">Delete</button>
									</form>
								</td>
							</tr>
						<?php endwhile; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<p class="ds-empty">No students yet. Add the first one above.</p>
			<?php endif; ?>
		</section>
	</div>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'student_crud', 'ds_student_shortcode' );
<dialog id="confirm-delete" aria-labelledby="confirm-title">
  <h2 id="confirm-title">Delete this item?</h2>
  <p>This can't be undone.</p>

  <form method="post" action="">
    <button type="button" commandfor="confirm-delete" command="close" autofocus>
      Cancel
    </button>
    <button type="submit" class="danger">Yes, delete</button>
  </form>
</dialog>
</main>
<?php get_footer(); ?>
