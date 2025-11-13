<?php

/**
 * Single Job Listing Template
 *
 * This template displays the single job listing including the title and full job description.
 * You can override this template by copying it to careers_child_page/job_manager/content-single-job-listing.php
 *
 * @package   careers_page
 * @category  Template
 * @author    CS
 * @since     1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $post;

/**
 * 🔹 Custom filter: Add classes to <ul>, <li>, and <h4> elements inside job content
 */
add_filter( 'the_job_description', function( $content ) {

	// Add class to <ul> if not already present
	$content = preg_replace( '/<ul(?![^>]*class=)/', '<ul class="job-list-f"', $content );

	// Add class to <li> if not already present
	$content = preg_replace( '/<li(?![^>]*class=)/', '<li class="desc"', $content );

	// Add class to <h4> if not already present
	$content = preg_replace( '/<h4(?![^>]*class=)/', '<h4 class="job-desc"', $content );

	return $content;
});

if ( job_manager_user_can_view_job_listing( $post->ID ) ) :
	?>
	<div class="job-single-container">

		<?php
		$hide_expired = get_option( 'job_manager_hide_expired_content', 1 );

		if ( $hide_expired && 'expired' === $post->post_status ) :
			?>
			<div class="expired-box">
				<?php esc_html_e( 'This listing has expired.', 'careers-page' ); ?>
			</div>
			<?php
		else :
			?>

			<!-- 🔹 Job Title -->
			<h1 class="job-title">
				<?php the_title(); ?>
			</h1>

			<!-- 🔹 Job Content Wrapper -->
			<div class="details-container">
				<div class="job-content job_description">
					<?php wpjm_the_job_description(); ?>
				</div>
			</div>

			<!-- 🔹 Join Our Team Section -->
			<div class="wpforms-title">
				<h2 class="wpforms-section-title">Join Our Team</h2>
			</div>

			<!-- 🔹 Application Form -->
			<?php
			$form_id = get_post_meta( get_the_ID(), '_job_form_id', true );

			if ( ! empty( $form_id ) ) :
				?>
				<div class="job-application-form">
					<?php echo do_shortcode( '[wpforms id="' . intval( $form_id ) . '"]' ); ?>
				</div>
				<?php
			endif;
			?>

			<?php do_action( 'single_job_listing_end' ); ?>

		<?php endif; ?>
	</div>

<?php else : ?>
	<?php get_job_manager_template_part( 'access-denied', 'single-job-listing' ); ?>
<?php endif; ?>
