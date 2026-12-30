<?php $email = sanitize_email( forma_classic_value( 'email' ) ); ?>
<section class="contact" id="contact">
    <h2>Tell us about your project.</h2>
    <p><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?> ↗</a></p>
</section>
