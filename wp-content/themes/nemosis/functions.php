<?php
defined( 'ABSPATH' ) || exit;

function forma_classic_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => 'Header Menu', 'footer' => 'Footer Menu' ) );
}
add_action( 'after_setup_theme', 'forma_classic_setup' );

function forma_classic_assets() {
    wp_enqueue_style( 'forma-classic', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'forma_classic_assets' );

function forma_classic_defaults() {
    return array(
        'label' => 'Independent digital studio',
        'headline' => 'Design that feels human.',
        'intro' => 'We build brands and websites that make it easy for people to understand what you do and why it matters.',
        'email' => 'hello@example.com',
    );
}

function forma_classic_customize( $manager ) {
    $manager->add_section( 'forma_home', array( 'title' => 'Forma Homepage' ) );
    foreach ( forma_classic_defaults() as $key => $default ) {
        $id = 'forma_' . $key;
        $manager->add_setting( $id, array(
            'default' => $default,
            'sanitize_callback' => 'email' === $key ? 'sanitize_email' : 'sanitize_text_field',
        ) );
        $manager->add_control( $id, array(
            'label' => ucfirst( $key ),
            'section' => 'forma_home',
            'type' => 'email' === $key ? 'email' : 'text',
        ) );
    }
}
add_action( 'customize_register', 'forma_classic_customize' );

function forma_classic_value( $key ) {
    return get_theme_mod( 'forma_' . $key, forma_classic_defaults()[ $key ] );
}
/* ---------- 1. Post type ---------- */
function ds_student_register_cpt() {
	register_post_type( 'student', array(
		'labels'    => array(
			'name'          => 'Students',
			'singular_name' => 'Student',
			'add_new_item'  => 'Add New Student',
			'edit_item'     => 'Edit Student',
		),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-groups',
		'supports'  => array( 'title' ),
	) );
}
add_action( 'init', 'ds_student_register_cpt' );

/* ---------- 2. Create / Update ---------- */
function ds_student_handle_save() {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		wp_die( 'You are not allowed to do this.', 403 );
	}
	check_admin_referer( 'ds_student_save' );

	$id    = isset( $_POST['student_id'] ) ? absint( $_POST['student_id'] ) : 0;
	$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$class = sanitize_text_field( wp_unslash( $_POST['class_name'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

	$back = wp_get_referer() ? remove_query_arg( array( 'edit', 'msg' ), wp_get_referer() ) : home_url( '/' );

	if ( '' === $name ) {
		wp_safe_redirect( add_query_arg( 'msg', 'empty', $back ) );
		exit;
	}

	$args = array(
		'post_type'   => 'student',
		'post_title'  => $name,
		'post_status' => 'publish',
	);

	if ( $id ) {
		if ( 'student' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( 'You are not allowed to edit this record.', 403 );
		}
		$args['ID'] = $id;
		$result     = wp_update_post( $args, true );
		$msg        = 'updated';
	} else {
		$result = wp_insert_post( $args, true );
		$msg    = 'created';
	}

	if ( is_wp_error( $result ) || ! $result ) {
		wp_safe_redirect( add_query_arg( 'msg', 'error', $back ) );
		exit;
	}

	update_post_meta( $result, 'ds_class', $class );
	update_post_meta( $result, 'ds_phone', $phone );
	update_post_meta( $result, 'ds_email', $email );

	wp_safe_redirect( add_query_arg( 'msg', $msg, $back ) );
	exit;
}
add_action( 'admin_post_ds_student_save', 'ds_student_handle_save' );

/* ---------- 3. Delete ---------- */
function ds_student_handle_delete() {
	$id = isset( $_POST['student_id'] ) ? absint( $_POST['student_id'] ) : 0;

	if ( ! is_user_logged_in() || ! $id || 'student' !== get_post_type( $id ) || ! current_user_can( 'delete_post', $id ) ) {
		wp_die( 'You are not allowed to do this.', 403 );
	}
	check_admin_referer( 'ds_student_delete_' . $id );

	wp_delete_post( $id, true );

	$back = wp_get_referer() ? remove_query_arg( array( 'edit', 'msg' ), wp_get_referer() ) : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'msg', 'deleted', $back ) );
	exit;
}
add_action( 'admin_post_ds_student_delete', 'ds_student_handle_delete' );

/* ---------- 4. Frontend HTML (shortcode) ---------- */
function ds_student_shortcode() {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		return '<div class="ds-crud"><p class="ds-notice ds-notice--info">Please <a href="'
			. esc_url( wp_login_url( get_permalink() ) ) . '">log in</a> to manage students.</p></div>';
	}

	$css = get_stylesheet_directory() . '/assets/css/student-crud.css';
	if ( file_exists( $css ) ) {
		wp_enqueue_style( 'ds-student-crud', get_stylesheet_directory_uri() . '/assets/css/student-crud.css', array(), filemtime( $css ) );
	}

	$messages = array(
		'created' => array( 'success', 'Student added.' ),
		'updated' => array( 'success', 'Student updated.' ),
		'deleted' => array( 'success', 'Student deleted.' ),
		'empty'   => array( 'error', 'Name is required.' ),
		'error'   => array( 'error', 'Something went wrong. Please try again.' ),
	);
	$msg_key = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

	// Edit mode.
	$edit_id = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0;
	$editing = $edit_id && 'student' === get_post_type( $edit_id ) && current_user_can( 'edit_post', $edit_id );

	$values = array( 'name' => '', 'class' => '', 'phone' => '', 'email' => '' );
	if ( $editing ) {
		$values = array(
			'name'  => get_the_title( $edit_id ),
			'class' => get_post_meta( $edit_id, 'ds_class', true ),
			'phone' => get_post_meta( $edit_id, 'ds_phone', true ),
			'email' => get_post_meta( $edit_id, 'ds_email', true ),
		);
	}

	$page_url = remove_query_arg( array( 'edit', 'msg' ) );
	$post_url = admin_url( 'admin-post.php' );

	$students = new WP_Query( array(
		'post_type'      => 'student',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	) );

	ob_start();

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
