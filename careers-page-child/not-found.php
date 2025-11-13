<?php
/**
 * Custom 404 Template
 *
 * This template is used to display the custom 404 "Page Not Found" screen.
 *
 * Features:
 * - Astronaut / 404 image
 * - Countdown timer (redirects to home page after 7 seconds)
 * - "Go Back Home" button
 *
 * @package Careers_Page
 * @subpackage Templates
 * @since 1.0.0
 */

get_header();
?>

<div class="min-h-screen bg-black flex flex-col items-center justify-center text-center">

	<!-- Background section -->
	<section
		style="
			background: url('<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/images/careers-not-found/404-bg.png') no-repeat center/cover;
			padding-top: 120px;
			padding-bottom: 120px;
			width: 100%;
		"
	>
		<div class="container max-w-[1280px] mx-auto px-[20px] flex flex-col items-center gap-[40px]">

			<!-- Astronaut / 404 Image -->
			<div class="max-w-[850px] w-full">
				<img
					src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/images/careers-not-found/404.png"
					alt="<?php echo esc_attr__( '404 Not Found', 'careers-page' ); ?>"
					style="width:100%; height:auto;"
				/>
			</div>

			<!-- Text + Countdown -->
			<div class="flex flex-col items-center gap-[20px] text-white">
				<h1 style="font-size:48px;"><?php esc_html_e( 'Lost in Space?', 'careers-page' ); ?></h1>
				<p style="font-size:20px; max-width:800px;">
					<?php
					echo esc_html__( "Looks like you've ventured into uncharted territory! Don't worry, we're redirecting you back to ", 'careers-page' );
					?>
					<span style="color:#E72125; font-weight:600;"><?php esc_html_e( 'Home Base', 'careers-page' ); ?></span>
					<?php echo esc_html__( ' in ', 'careers-page' ); ?>
					<span
						id="countdown"
						data-redirect="<?php echo esc_url( home_url() ); ?>"
						style="
							display:inline-block;
							width:38px; height:38px;
							line-height:38px;
							border-radius:9999px;
							background: rgba(231,33,37,0.5);
							color:#fff; font-weight:bold;
							margin:0 8px;
						"
					>
						<?php esc_html_e( '7', 'careers-page' ); ?>
					</span>
					<?php esc_html_e( 'seconds...', 'careers-page' ); ?>
				</p>

				<!-- Button -->
				<a href="<?php echo esc_url( home_url() ); ?>" style="
					background:#e63946; color:#fff; padding:12px 24px; border-radius:8px;
					text-decoration:none; font-size:18px; font-weight:bold;
				">
					<?php esc_html_e( 'Go Back Home', 'careers-page' ); ?>
				</a>
			</div>

		</div>
	</section>

</div>

<?php
get_footer();
