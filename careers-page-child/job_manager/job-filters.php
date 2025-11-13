<?php
/**
 * Job Filters Template
 *
 * Displays job filters with search, taxonomy filters, accordion (mobile), and static layout (desktop).
 *
 * @package Careers_Page
 * @category Template
 * @author  Automattic
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

wp_enqueue_script( 'wp-job-manager-ajax-filters' );

// Ensure $atts is defined.
if ( ! isset( $atts ) || ! is_array( $atts ) ) {
	$atts = array();
}

do_action( 'job_manager_job_filters_before', $atts );

$filters  = array(
	'Technology'       => 'technology',
	'Experience Level' => 'experience_level',
	'Job Type'         => 'job_type',
	'Location'         => 'location',
);
$keywords = isset( $_GET['search_keywords'] ) ? sanitize_text_field( wp_unslash( $_GET['search_keywords'] ) ) : '';
?>

<div class="job-filters-container">
	<form id="job-filter-form" method="get"
		action="<?php echo esc_url( get_permalink( get_option( 'job_manager_jobs_page_id' ) ) ); ?>"
		class="job-filters-form w-full bg-[#292929] text-white p-4 pt-[30px] rounded-[14px] shadow-xl space-y-6">

		<?php wp_nonce_field( 'job_filters_action', 'job_filters_nonce' ); ?>
		<?php do_action( 'job_manager_job_filters_start', $atts ); ?>

		<!-- Search Field -->
		<div class="relative mb-[40px] flex items-center rounded-full border border-transparent bg-[#3b2a2a] [background-image:linear-gradient(#3b2a2a,#3b2a2a),linear-gradient(180deg,#fff,#54a3da)] [background-origin:border-box] [background-clip:padding-box,border-box]">
			<input type="text" name="search_keywords" id="search_keywords"
				placeholder="<?php esc_attr_e( 'Search by job title...', 'careers-page' ); ?>"
				value="<?php echo esc_attr( $keywords ); ?>"
				class="w-full border border-[#54A3DA] bg-[#E721251A] text-white placeholder:text-[#E9E9E9] p-3 pl-4 font-lato pr-10 font-normal rounded-[82px] text-[17px]" />
			<button type="submit" id="search_trigger_btn"
				class="absolute top-1/2 right-3 transform -translate-y-1/2 mr-[11px]">
				<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 30 30" fill="none">
					<path fill-rule="evenodd" clip-rule="evenodd"
						d="M21.4607 8.5393L11.5606 15.4129L1.20562 11.9607C0.482822 11.7193 -0.0041323 11.0412 2.64314e-05 10.2793C0.00423988 9.51742 0.496775 8.84344 1.22236 8.61044L27.6966 0.0847745C28.3259 -0.117526 29.0166 0.048495 29.4841 0.515969C29.9515 0.983442 30.1176 1.67412 29.9152 2.30346L21.3896 28.7776C21.1566 29.5032 20.4826 29.9958 19.7207 30C18.9588 30.0041 18.2807 29.5172 18.0393 28.7944L14.5704 18.3892L21.4607 8.5393Z"
						fill="white" />
				</svg>
			</button>
		</div>

		<!-- Accordion Filters (mobile) -->
		<div id="accordion-content" class="space-y-4 block lg:hidden">
		<?php if ( ! empty( $filters ) ) : ?>
			<?php foreach ( $filters as $label => $taxonomy ) : ?>
				<?php
				$terms = get_terms(
					array(
						'taxonomy'   => $taxonomy,
						'hide_empty' => false,
						'orderby'    => 'count',
						'order'      => 'DESC',
					)
				);

				if ( ! is_wp_error( $terms ) ) {
					$terms = array_filter(
						$terms,
						static function ( $term ) {
							return ( $term->count > 0 );
						}
					);
				}

				if ( 'experience_level' === $taxonomy && ! is_wp_error( $terms ) ) {
					$custom_order = array( 'fresher', '1-2-years', '2-4-years', '4-6-years' );
					usort(
						$terms,
						function ( $a, $b ) use ( $custom_order ) {
							$pos_a = array_search( $a->slug, $custom_order, true );
							$pos_b = array_search( $b->slug, $custom_order, true );

							if ( false !== $pos_a && false !== $pos_b ) {
								return $pos_a - $pos_b;
							}
							if ( false === $pos_a && false !== $pos_b ) {
								return 1;
							}
							if ( false !== $pos_a && false === $pos_b ) {
								return -1;
							}

							return strcmp( $a->name, $b->name );
						}
					);
				}

				if ( empty( $terms ) || is_wp_error( $terms ) ) {
					continue;
				}
				?>
				<div class="accordion-section">
					<div class="accordion-item bg-[#1a1a1a] rounded-lg overflow-hidden">
						<button type="button"
							class="accordion-header w-full text-left px-4 py-3 bg-[#1a1a1a] text-white font-denton font-bold text-[24px] flex justify-between items-center leading-[100%]"
							aria-expanded="false">
							<span><?php echo esc_html( $label ); ?></span>
							<svg class="accordion-icon w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
							</svg>
						</button>
						<div class="accordion-body hidden px-4 pb-4 pt-2 bg-[#1a1a1a]">
							<ul class="space-y-[9px] text-white font-lato font-normal leading-[100%] text-[17px]">
							<?php foreach ( $terms as $index => $term ) : ?>
								<?php
								$slug    = $term->slug;
								$name    = $term->name;
								$param   = ( 'job_type' === $taxonomy ) ? 'job_type' : 'search_' . $taxonomy;
								$checked = isset( $_GET[ $param ] ) && in_array( $slug, (array) $_GET[ $param ], true );
								?>
								<li class="<?php echo $index >= 6 ? 'extra-term hidden' : ''; ?>">
									<label class="flex items-center gap-[8px]">
										<input type="checkbox"
											name="<?php echo esc_attr( $param ); ?>[]"
											value="<?php echo esc_attr( $slug ); ?>"
											<?php checked( $checked ); ?>
											class="custom-checkbox auto-submit-filter">
										<?php echo esc_html( $name ); ?>
									</label>
								</li>
							<?php endforeach; ?>
							</ul>
							<?php if ( count( $terms ) > 6 ) : ?>
								<button type="button" class="toggle-view-btn text-[17px] font-lato font-regular text-[#E72125] mt-2 hover:underline" data-expanded="false">
									<?php esc_html_e( '+ View More', 'careers-page' ); ?>
								</button>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
		</div>

		<!-- Static Filter Layout (desktop) -->
		<div id="static-filter-content" class="custom-scroll overflow-y-auto max-h-[calc(85vh-200px)] space-y-6 pr-2 hidden lg:block">
		<?php if ( ! empty( $filters ) ) : ?>
			<?php foreach ( $filters as $label => $taxonomy ) : ?>
				<?php
				$terms = get_terms(
					array(
						'taxonomy'   => $taxonomy,
						'hide_empty' => false,
						'orderby'    => 'count',
						'order'      => 'DESC',
					)
				);

				if ( ! is_wp_error( $terms ) ) {
					$terms = array_filter(
						$terms,
						static function ( $term ) {
							return ( $term->count > 0 );
						}
					);
				}

				if ( 'experience_level' === $taxonomy && ! is_wp_error( $terms ) ) {
					$custom_order = array( 'fresher', '1-2-years', '2-4-years', '4-6-years' );
					usort(
						$terms,
						function ( $a, $b ) use ( $custom_order ) {
							$pos_a = array_search( $a->slug, $custom_order, true );
							$pos_b = array_search( $b->slug, $custom_order, true );

							if ( false !== $pos_a && false !== $pos_b ) {
								return $pos_a - $pos_b;
							}
							if ( false === $pos_a && false !== $pos_b ) {
								return 1;
							}
							if ( false !== $pos_a && false === $pos_b ) {
								return -1;
							}

							return strcmp( $a->name, $b->name );
						}
					);
				}

				if ( empty( $terms ) || is_wp_error( $terms ) ) {
					continue;
				}
				?>
				<div class="text-white filter-section">
					<h3 class="text-[26px] font-bold leading-[100%] mb-[14px] font-denton"><?php echo esc_html( $label ); ?></h3>
					<ul class="space-y-[9px] text-white font-lato font-normal leading-[100%] text-[17px]">
					<?php foreach ( $terms as $index => $term ) : ?>
						<?php
						$slug    = $term->slug;
						$name    = $term->name;
						$param   = 'search_' . $taxonomy;
						$checked = isset( $_GET[ $param ] ) && in_array( $slug, (array) $_GET[ $param ], true );
						?>
						<li class="<?php echo $index >= 6 ? 'extra-term hidden' : ''; ?>">
							<label class="flex items-center gap-[8px]">
								<input type="checkbox"
									name="<?php echo esc_attr( $param ); ?>[]"
									value="<?php echo esc_attr( $slug ); ?>"
									<?php checked( $checked ); ?>
									class="custom-checkbox auto-submit-filter">
								<?php echo esc_html( $name ); ?>
							</label>
						</li>
					<?php endforeach; ?>
					</ul>
					<?php if ( count( $terms ) > 6 ) : ?>
						<button type="button" class="toggle-view-btn text-[17px] font-lato font-regular text-[#E72125] mt-2 hover:underline" data-expanded="false">
							<?php esc_html_e( '+ View More', 'careers-page' ); ?>
						</button>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
		</div>

		<!-- Reset Button -->
		<div id="reset-wrapper" style="display:none;">
			<hr class="border-t border-[#E9E9E9] opacity-30 my-4" />
			<button type="button" id="reset-filters-btn" class="flex group justify-start items-center mt-[24px] w-full max-w-[105px] font-denton font-bold text-white px-5 py-[6px] text-[18px]">
				<div class="btn-primary-outline">
					<div class="btn-primary">
						<?php esc_html_e( 'Reset', 'careers-page' ); ?>
					</div>
				</div>
			</button>
		</div>

	</form>
</div>

<?php do_action( 'job_manager_job_filters_after', $atts ); ?>

<noscript>
	<?php esc_html_e( 'Your browser does not support JavaScript, or it is disabled. JavaScript must be enabled in order to view listings.', 'careers-page' ); ?>
</noscript>
