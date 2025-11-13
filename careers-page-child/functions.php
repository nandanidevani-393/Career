<?php
/**
 * Add custom logo to WordPress login page.
 *
 * @since 1.0.0
 *
 * @return void
 */
function careers_custom_login_logo() {
	?>
	<style type="text/css">
		#login h1 a {
			background-image: url('<?php echo esc_url( get_stylesheet_directory_uri() . '/images/cs-logo.png' ); ?>');
			background-size: contain;
			width: 100%;
			height: 100px;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'careers_custom_login_logo' );

/**
 * Change login logo link to homepage.
 *
 * @since 1.0.0
 *
 * @return string Homepage URL.
 */
function careers_custom_login_logo_url() {
	return home_url();
}
add_filter( 'login_headerurl', 'careers_custom_login_logo_url' );

/**
 * Change login logo tooltip/title to site name.
 *
 * @since 1.0.0
 *
 * @return string Site name.
 */
function careers_custom_login_logo_url_title() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'careers_custom_login_logo_url_title' );



// Load custom job shortcode
require_once get_stylesheet_directory() . '/shortcodes/job-listing-shortcode.php';


/**
 * Enqueue styles and scripts for the Careers child theme.
 *
 * This function enqueues:
 * - WordPress core jQuery
 * - Custom child theme styles (main, font, responsive)
 * - Slick Slider CSS/JS from CDN
 * - Custom JavaScript files
 * - Localizes AJAX URL for job-dashboard interactions
 *
 * @since 1.0.0
 *
 * @return void
 */
if ( ! function_exists( 'careers_child_theme_scripts' ) ) {
	function careers_child_theme_scripts() {
		// Core jQuery.
		wp_enqueue_script( 'jquery' );

		// Styles.
		wp_enqueue_style(
			'child-style',
			get_stylesheet_directory_uri() . '/css/style.css'
		);
		wp_enqueue_style(
			'child-font',
			get_stylesheet_directory_uri() . '/css/font.css'
		);
		wp_enqueue_style(
			'job-listing-responsive',
			get_stylesheet_directory_uri() . '/css/job-listing-responsive.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'slick-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css'
		);
		wp_enqueue_style(
			'slick-theme-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css'
		);
		wp_enqueue_style(
			'custom-wpforms-css',
			get_stylesheet_directory_uri() . '/css/custom-wpforms.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'custom-jobdetails-page-css',
			get_stylesheet_directory_uri() . '/css/custom-jobdetails-page.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'custom-job-dashboard-css',
			get_stylesheet_directory_uri() . '/css/custom-footer-subscribe.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'custom-applicant-profile',
			get_stylesheet_directory_uri() . '/css/custom-applicant-profile.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'custom-toast',
			get_stylesheet_directory_uri() . '/css/custom-toast.css',
			array(),
			'1.0.0'
		);

		// Scripts.
		wp_enqueue_script(
			'slick-js',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
			array( 'jquery' ),
			null,
			true
		);
		wp_enqueue_script(
			'child-script',
			get_stylesheet_directory_uri() . '/js/script.js',
			array(),
			null,
			true
		);
		wp_enqueue_script(
			'job-overlay-js',
			get_stylesheet_directory_uri() . '/js/career-listing-forms.js',
			array( 'jquery' ),
			'1.0',
			true
		);
		wp_enqueue_script(
			'applicant-profile-js',
			get_stylesheet_directory_uri() . '/js/applicant-profile.js',
			array( 'jquery' ),
			'1.0',
			true
		);
		wp_enqueue_script(
			'service-js',
			get_stylesheet_directory_uri() . '/js/service.js',
			array( 'jquery', 'slick-js' ),
			null,
			true
		);
		wp_enqueue_script(
			'custom-toast-js',
			get_stylesheet_directory_uri() . '/js/custom-toast.js',
			array( 'jquery' ),
			'1.0',
			true
		);
		wp_enqueue_script(
			'job-dashboard-js',
			get_stylesheet_directory_uri() . '/js/job-dashboard.js',
			array( 'jquery' ),
			'1.0',
			true
		);

		// Pass ajax_url and nonce to job-dashboard.js.
		wp_localize_script(
			'job-dashboard-js',
			'job_ajax_obj',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'job_ajax_obj' ),
			)
		);

		wp_enqueue_script(
			'tailwind-js',
			get_stylesheet_directory_uri() . '/js/tailwindjs.js',
			array(),
			null,
			false
		);
		wp_enqueue_script(
			'footer-js',
			get_stylesheet_directory_uri() . '/js/footer.js',
			array( 'jquery' ),
			'1.0',
			true
		);
		wp_enqueue_script(
			'wpforms-confirmation-scroll-js',
			get_stylesheet_directory_uri() . '/js/wpforms-confirmation-scroll.js',
			array( 'jquery' ),
			'1.0',
			true
		);
		wp_enqueue_script(
			'cookie-consent',
			get_stylesheet_directory_uri() . '/js/cookie-consent.js',
			array(),
			'1.0',
			true
		);
        wp_enqueue_script(
            'alpinejs',
            'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js',
            [],
            null,
            true
        );
        
	}
}
add_action( 'wp_enqueue_scripts', 'careers_child_theme_scripts' );

/**
 * Enqueue admin scripts for user profile pages.
 *
 * @param string $hook Current admin page hook.
 *
 * @since 1.0.0
 *
 * @return void
 */
function careers_enqueue_admin_scripts( $hook ) {
	if ( 'profile.php' === $hook || 'user-edit.php' === $hook ) {
		wp_enqueue_script(
			'careers-job-dashboard',
			get_stylesheet_directory_uri() . '/js/careers-admin.js',
			array( 'jquery' ),
			'1.0',
			true
		);
	}
}
add_action( 'admin_enqueue_scripts', 'careers_enqueue_admin_scripts' );

/**
 * Add Header and Footer Settings pages to WP Admin menu.
 *
 * @since 1.0.0
 *
 * @return void
 */
if ( ! function_exists( 'careers_header_footer_settings_menu' ) ) {
	function careers_header_footer_settings_menu() {
		add_menu_page(
			__( 'Header Settings', 'careers-page' ),
			__( 'Header Settings', 'careers-page' ),
			'manage_options',
			'header-settings',
			'careers_header_settings_page_content',
			'dashicons-align-full-width',
			20
		);

		add_menu_page(
			__( 'Footer Settings', 'careers-page' ),
			__( 'Footer Settings', 'careers-page' ),
			'manage_options',
			'footer-settings',
			'careers_footer_settings_page_content',
			'dashicons-editor-kitchensink',
			21
		);
	}
}
add_action( 'admin_menu', 'careers_header_footer_settings_menu' );

/**
 * Output Header Settings page content.
 *
 * @since 1.0.0
 *
 * @return void
 */
if ( ! function_exists( 'careers_header_settings_page_content' ) ) {
	function careers_header_settings_page_content() {
		ob_start();
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Header Settings', 'careers-page' ); ?></h1>
			<p><?php echo esc_html__( 'Edit your header info below (ACF fields will show here).', 'careers-page' ); ?></p>

			<?php
			if ( function_exists( 'acf_form' ) ) {
				acf_form(
					array(
						'post_id'      => 'options',
						'field_groups' => array( 'group_68807db917908' ),
						'submit_value' => __( 'Save Header Settings', 'careers-page' ),
					)
				);
			}
			?>
		</div>
		<?php
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Output Footer Settings page content.
 *
 * @since 1.0.0
 *
 * @return void
 */
if ( ! function_exists( 'careers_footer_settings_page_content' ) ) {
	function careers_footer_settings_page_content() {
		ob_start();
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Footer Settings', 'careers-page' ); ?></h1>
			<p><?php echo esc_html__( 'Edit your footer info below (ACF fields will show here).', 'careers-page' ); ?></p>

			<?php
			if ( function_exists( 'acf_form' ) ) {
				acf_form(
					array(
						'post_id'      => 'options',
						'field_groups' => array( 'group_687e4fb6c0f8d' ),
						'submit_value' => __( 'Save Footer Settings', 'careers-page' ),
					)
				);
			}
			?>
		</div>
		<?php
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}


// Required for ACF forms in admin.
add_action(
	'admin_init',
	function () {
		if ( function_exists( 'acf_form_head' ) ) {
			acf_form_head();
		}
	}
);

// Enqueue required scripts for link modal.
add_action(
	'admin_enqueue_scripts',
	function () {
		wp_enqueue_editor();

		if ( function_exists( 'acf_enqueue_uploader' ) ) {
			acf_enqueue_uploader();
		}
	}
);




/**
 * Footer copyright shortcode.
 */
if ( ! function_exists( 'careers_footer_copyright_shortcode' ) ) {
	/**
	 * Outputs the copyright information for the footer.
	 *
	 * @since 1.0.0
	 *
	 * @return string HTML for copyright text.
	 */
	function careers_footer_copyright_shortcode() {
		ob_start();
		?>
		<p>© <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html__( 'Concatstring. All Rights Reserved.', 'careers-page' ); ?></p>
		<?php
		return ob_get_clean();
	}
}
add_shortcode( 'footer_copyright', 'careers_footer_copyright_shortcode' );

/**
 * Register footer navigation menu.
 */
if ( ! function_exists( 'careers_register_footer_menu' ) ) {
	/**
	 * Register footer navigation menu for the child theme.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function careers_register_footer_menu() {
		register_nav_menus([
            'footer-menu'     => __( 'Footer Menu', 'careers-page' ),
            'footer-services' => __( 'Footer Services Menu', 'careers-page' ),
        ]);
	}
}
add_action( 'after_setup_theme', 'careers_register_footer_menu' );

/**
 * Custom walker class for nav menu to add animation and styling.
 */
if ( ! class_exists( 'Careers_Walker_Nav_Menu' ) ) {
	/**
	 * Custom Walker class to customize nav menu output.
	 *
	 * Adds transition animation classes and custom structure for <li> elements.
	 *
	 * @since 1.0.0
	 */
	class Careers_Walker_Nav_Menu extends Walker_Nav_Menu {
		/**
		 * Starts the element output.
		 *
		 * @param string  $output Passed by reference. Used to append additional content.
		 * @param WP_Post $item   Menu item data object.
		 * @param int     $depth  Depth of menu item.
		 * @param object  $args   Additional arguments.
		 * @param int     $id     Menu item ID.
		 *
		 * @return void
		 */
		public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
			$classes = empty( $item->classes ) ? array() : (array) $item->classes;

			// Default <li> class.
			$li_classes = array( 'py-[10px]' );

			// Only add animation classes if it's the HEADER menu.
			if ( isset( $args->theme_location ) && 'primary_menu' === $args->theme_location ) {
				$animation_class = 'menu-item opacity-0 transform transition-all duration-500 ease-out ml-[' . ( 60 - ( $depth * 10 ) ) . 'px] translate-x-[' . ( 32 - ( $depth * 4 ) ) . 'px]';
				$li_classes[]    = $animation_class;
			}

			ob_start();
			?>
			<li class="<?php echo esc_attr( implode( ' ', $li_classes ) ); ?>">
				<a <?php if ( ! empty( $item->url ) ) : ?> href="<?php echo esc_url( $item->url ); ?>"<?php endif; ?> target="<?php echo esc_attr( $item->target ); ?>" rel="<?php echo esc_attr( $item->xfn ); ?>">
					<?php
					echo $args->link_before;
					echo esc_html( apply_filters( 'the_title', $item->title, $item->ID ) );
					echo $args->link_after;
					?>
				</a>
			</li>
			<?php
			$output .= ob_get_clean();
		}
	}
}

/**
 * Add custom class to nav menu <a> tags using args.
 */
if ( ! function_exists( 'careers_add_additional_class_on_a' ) ) {
	/**
	 * Add custom class to <a> tags in WordPress nav menus.
	 *
	 * This allows passing `link_class` in `wp_nav_menu()` arguments.
	 *
	 * @param array  $atts Existing attributes.
	 * @param object $item Menu item.
	 * @param object $args Arguments passed to wp_nav_menu.
	 *
	 * @return array Modified attributes with link class if defined.
	 *
	 * @since 1.0.0
	 */
	function careers_add_additional_class_on_a( $atts, $item, $args ) {
		if ( isset( $args->link_class ) ) {
			$atts['class'] = $args->link_class;
		}
		return $atts;
	}
}
add_filter( 'nav_menu_link_attributes', 'careers_add_additional_class_on_a', 1, 3 );

/**
 * AJAX handler for loading more job listings.
 */
if ( ! function_exists( 'careers_handle_ajax_filter_and_load_jobs' ) ) {
	/**
	 * AJAX handler to load more job listings on button click.
	 *
	 * Fetches a specific number of 'job_listing' posts with pagination.
	 *
	 * @since 1.0.0
	 */
	function careers_handle_ajax_filter_and_load_jobs() {
		$paged           = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		$jobs_per_page   = 4;

		$args = array(
			'post_type'      => 'job_listing',
			'posts_per_page' => $jobs_per_page,
			'paged'          => $paged,
			'post_status'    => 'publish',
		);

		// Sanitize inputs.
		$keywords   = isset( $_POST['search_keywords'] ) ? sanitize_text_field( wp_unslash( $_POST['search_keywords'] ) ) : '';
		$location   = isset( $_POST['search_location'] ) ? ( is_array( $_POST['search_location'] ) ? array_map( 'sanitize_text_field', $_POST['search_location'] ) : sanitize_text_field( wp_unslash( $_POST['search_location'] ) ) ) : '';
		$experience = isset( $_POST['search_experience_level'] ) ? ( is_array( $_POST['search_experience_level'] ) ? array_map( 'sanitize_text_field', $_POST['search_experience_level'] ) : sanitize_text_field( wp_unslash( $_POST['search_experience_level'] ) ) ) : '';
		$technology = isset( $_POST['search_technology'] ) ? ( is_array( $_POST['search_technology'] ) ? array_map( 'sanitize_text_field', $_POST['search_technology'] ) : sanitize_text_field( wp_unslash( $_POST['search_technology'] ) ) ) : '';
		$job_type   = isset( $_POST['search_job_type'] ) ? ( is_array( $_POST['search_job_type'] ) ? array_map( 'sanitize_text_field', $_POST['search_job_type'] ) : sanitize_text_field( wp_unslash( $_POST['search_job_type'] ) ) ) : '';

		if ( ! empty( $keywords ) ) {
			add_filter(
				'posts_where',
				function ( $where, \WP_Query $query ) use ( $keywords ) {
					global $wpdb;
					if ( 'job_listing' === $query->get( 'post_type' ) ) {
						$where .= $wpdb->prepare(
							" AND {$wpdb->posts}.post_title LIKE %s",
							'%' . $wpdb->esc_like( $keywords ) . '%'
						);
					}
					return $where;
				},
				10,
				2
			);
		}

		$tax_query = array();

		if ( $location ) {
			$tax_query[] = array(
				'taxonomy' => 'location',
				'field'    => 'slug',
				'terms'    => is_array( $location ) ? $location : array( $location ),
			);
		}

		if ( $experience ) {
			$tax_query[] = array(
				'taxonomy' => 'experience_level',
				'field'    => 'slug',
				'terms'    => is_array( $experience ) ? $experience : array( $experience ),
			);
		}

		if ( $technology ) {
			$tax_query[] = array(
				'taxonomy' => 'technology',
				'field'    => 'slug',
				'terms'    => is_array( $technology ) ? $technology : array( $technology ),
			);
		}

		if ( $job_type ) {
			$tax_query[] = array(
				'taxonomy' => 'job_type',
				'field'    => 'slug',
				'terms'    => is_array( $job_type ) ? $job_type : array( $job_type ),
			);
		}

		if ( ! empty( $tax_query ) ) {
			$args['tax_query'] = $tax_query;
		}

		$job_query = new WP_Query( $args );

		// Buffer HTML output.
		ob_start();

		if ( $job_query->have_posts() ) {
			while ( $job_query->have_posts() ) {
				$job_query->the_post();
				get_template_part( 'job_manager/content', 'job_listing' );
			}
			wp_reset_postdata();
		} else {
			?>
			<div class="bg-[#1f1f1f] text-white text-center py-10 px-6 rounded-xl shadow-md w-full">
				<p class="text-2xl font-denton font-semibold mb-2"><?php echo esc_html__( 'No jobs match your filters.', 'careers-page' ); ?></p>
				<p class="text-gray-400 font-lato"><?php echo esc_html__( 'Try adjusting your filters or resetting them.', 'careers-page' ); ?></p>
			</div>
			<?php
		}

		$response = array(
			'success'      => true,
			'content'      => ob_get_clean(),
			'total_pages'  => $job_query->max_num_pages,
			'current_page' => $paged,
		);

		wp_send_json( $response );
	}
}
add_action( 'wp_ajax_filter_and_load_jobs', 'careers_handle_ajax_filter_and_load_jobs' );
add_action( 'wp_ajax_nopriv_filter_and_load_jobs', 'careers_handle_ajax_filter_and_load_jobs' );

/**
 * Add custom user role "Candidate".
 */
if ( ! function_exists( 'careers_add_custom_candidate_role' ) ) {
	/**
	 * Add custom user role "Candidate" with limited capabilities.
	 *
	 * This role can read content but cannot edit or delete posts.
	 *
	 * @since 1.0.0
	 */
	function careers_add_custom_candidate_role() {
		add_role(
			'candidate',
			__( 'Candidate', 'careers-page' ),
			array(
				'read'         => true,
				'edit_posts'   => false,
				'delete_posts' => false,
			)
		);
	}
}
add_action( 'init', 'careers_add_custom_candidate_role' );

/**
 * Automatically create user from WPForms entry.
 */
if ( ! function_exists( 'careers_create_user_from_wpforms_entry_lite' ) ) {
	/**
	 * Create a new user when a WPForms entry is submitted.
	 *
	 * Extracts name and email from form fields to create a user with the "Candidate" role.
	 * Ensures no duplicate emails or usernames are created.
	 *
	 * @param array $fields Form fields submitted.
	 * @param array $entry Full entry data.
	 * @param array $form_data Form metadata.
	 *
	 * @since 1.0.0
	 */
	function careers_create_user_from_wpforms_entry_lite( $fields, $entry, $form_data ) {
		$name  = '';
		$email = '';

        if ( ! empty( $fields ) && is_array( $fields ) ) {
            foreach ( $fields as $field ) {
                $label = strtolower( trim( $field['name'] ) );

                if ( empty( $name ) && ( strpos( $label, 'name' ) !== false || strpos( $label, 'full name' ) !== false ) ) {
                    $name = sanitize_text_field( $field['value'] );
                }

                if ( empty( $email ) && strpos( $label, 'email' ) !== false ) {
                    $email = sanitize_email( $field['value'] );
                }
            }
        }



		if ( empty( $name ) || empty( $email ) ) {
			return;
		}

		if ( email_exists( $email ) ) {
			return;
		}

		$base_username = sanitize_user( strtolower( str_replace( ' ', '_', $name ) ) );
		$username      = $base_username;
		$count         = 1;

		while ( username_exists( $username ) ) {
			$username = $base_username . '_' . $count;
			$count++;
		}

		$password = wp_generate_password();

		$user_id = wp_create_user( $username, $password, $email );

		if ( ! is_wp_error( $user_id ) ) {
			wp_update_user(
				array(
					'ID'           => $user_id,
					'display_name' => $name,
					'first_name'   => $name,
					'role'         => 'candidate',
				)
			);
		}
	}
}
add_action( 'wpforms_process_complete', 'careers_create_user_from_wpforms_entry_lite', 10, 3 );


// Restore correct label for featured image meta box on job_listing
add_filter( 'admin_post_thumbnail_html', 'careers_admin_post_thumbnail_html', 10, 2 );
if ( ! function_exists( 'careers_admin_post_thumbnail_html' ) ) {
    /**             
     * Change "Company Logo" label to "Featured Image" for job_listing post type.
     *
     * @param string $content The HTML content for the post thumbnail meta box.
     * @param int    $post_id  The ID of the post being edited.
     *
     * @return string Modified HTML content.
     */
    function careers_admin_post_thumbnail_html( $content, $post_id ) {
        $post_type = get_post_type( $post_id );
        if ( $post_type === 'job_listing' ) {
            $content = str_replace(
                esc_html__( 'Set company logo', 'careers-page' ),
                esc_html__( 'Set featured image', 'careers-page' ),
                $content
            );
            $content = str_replace(
                esc_html__( 'Remove company logo', 'careers-page' ),
                esc_html__( 'Remove featured image', 'careers-page' ),
                $content
            );
        }
        return $content;
    }
}    

// Add featured image support for job listings
if ( ! function_exists( 'careers_job_listing_featured_image' ) ) {
    /**
     * Enable featured image support for the 'job_listing' post type.
     *
     * This allows setting a featured image for job listings in the admin.
     *
     * @since 1.0.0
     */
    function careers_job_listing_featured_image() {
        add_post_type_support( 'job_listing', 'thumbnail' );
    }
}

add_action( 'init', 'careers_job_listing_featured_image', 100 );

// Theme support for thumbnails
add_theme_support( 'post-thumbnails' );

// Add featured image support for job listings meta box
if ( ! function_exists( 'careers_job_image_box' ) ) {
    /**
     * Add the featured image meta box to the 'job_listing' post type.
     *
     * This ensures the featured image box appears in the job listing edit screen.
     *
     * @since 1.0.0
     */
    function careers_job_image_box() {
        // Buffer the HTML output for translation
        ob_start();
        add_meta_box(
            'postimagediv',                     // ID
            esc_html__( 'Featured Image', 'careers-page' ), // Title with text-domain
            'post_thumbnail_meta_box',          // Callback
            'job_listing',                      // Post type
            'side',                             // Context
            'low'                               // Priority
        );
        ob_get_clean();
    }
}

add_action( 'add_meta_boxes', 'careers_job_image_box' );

// Optional: Automatically set featured image if attachment title matches job title
add_action( 'save_post_job_listing', 'careers_job_listing_set_featured_image' );
if ( ! function_exists( 'careers_job_listing_set_featured_image' ) ) {
    /**
     * Automatically set the featured image for a job listing if an attachment with a matching title exists.
     * This runs when a job listing is saved and only sets the image if none is already set.
     * @param int $post_id The ID of the job listing post being saved.
     * @since 1.0.0
     */
    function careers_job_listing_set_featured_image( $post_id ) {
        // Avoid recursion
        remove_action( 'save_post_job_listing', __FUNCTION__ );

            // Only set if no featured image yet
            if ( ! has_post_thumbnail( $post_id ) ) {
                $job_title = get_the_title( $post_id );
                $slug      = sanitize_title( $job_title );
                // Try to find attachment with matching title
                $image = get_page_by_title( $slug, OBJECT, 'attachment' );

                if ( $image ) {
                    set_post_thumbnail( $post_id, $image->ID );
                }
            }

        // Re-add action
        add_action( 'save_post_job_listing', __FUNCTION__ );
    }
}


// Register Technology Taxonomy
if ( ! function_exists( 'careers_register_tag_taxonomy' ) ) {
    /**
     * Register the 'tag' taxonomy for the 'job_listing' post type.
     *
     * This taxonomy is hierarchical (like categories) and used to assign tags to job listings.
     * Appears in the admin UI and is available via the REST API.
     *
     * @since 1.0.0
     */
    function careers_register_tag_taxonomy() {
        $args = array(
            'hierarchical'  => true,  // Enables parent-child relationship
            'labels'        => array(
                'name'                       => __( 'Tags', 'careers-page' ),
                'singular_name'              => __( 'Tag', 'careers-page' ),
                'menu_name'                  => __( 'Tags', 'careers-page' ),
                'all_items'                  => __( 'All Tags', 'careers-page' ),
                'edit_item'                  => __( 'Edit Tag', 'careers-page' ),
                'view_item'                  => __( 'View Tag', 'careers-page' ),
                'update_item'                => __( 'Update Tag', 'careers-page' ),
                'add_new_item'               => __( 'Add New Tag', 'careers-page' ),
                'new_item_name'              => __( 'New Tag Name', 'careers-page' ),
                'search_items'               => __( 'Search Tags', 'careers-page' ),
                'popular_items'              => __( 'Popular Tags', 'careers-page' ),
                'separate_items_with_commas' => __( 'Separate Tags with commas', 'careers-page' )
            ),
            'show_ui'       => true,
            'show_tagcloud' => false,
            'show_in_rest'  => true,
            'rewrite'       => array( 'slug' => 'tag' )
        );

        register_taxonomy( 'tag', 'job_listing', $args );
    }
}

add_action( 'init', 'careers_register_tag_taxonomy' );

// Register Technology Taxonomy
if ( ! function_exists( 'careers_register_technology_taxonomy' ) ) {
    /**
     * Register Technology taxonomy for job listings.
     *
     * Used to categorize job listings by required technologies (e.g., JavaScript, React).
     * Hierarchical and REST API-compatible.
     *
     * @since 1.0.0
     */
    function careers_register_technology_taxonomy() {
        $args = array(
            'hierarchical'  => true,  // Allow subcategories
            'labels'        => array(
                'name'                       => 'Technologies', 'careers-page',
                'singular_name'              => 'Technology', 'careers-page',
                'menu_name'                  => 'Technologies', 'careers-page',
                'all_items'                  => 'All Technologies', 'careers-page',
                'edit_item'                  => 'Edit Technology', 'careers-page',
                'view_item'                  => 'View Technology', 'careers-page',
                'update_item'                => 'Update Technology', 'careers-page',
                'add_new_item'               => 'Add New Technology', 'careers-page',
                'new_item_name'              => 'New Technology Name', 'careers-page',
                'search_items'               => 'Search Technologies', 'careers-page',
                'popular_items'              => 'Popular Technologies', 'careers-page',
                'separate_items_with_commas' => 'Separate technologies with commas', 'careers-page'
            ),
            'show_ui'       => true,
            'show_tagcloud' => false,
            'show_in_rest'  => true, // Enable for Gutenberg support
            'rewrite'       => array( 'slug' => 'technology' )
        );
        register_taxonomy( 'technology', 'job_listing', $args );
    }
}

add_action( 'init', 'careers_register_technology_taxonomy' );

// Register Experience Level Taxonomy
if ( ! function_exists( 'careers_register_experience_level_taxonomy' ) ) {
    /**
     * Register the 'experience_level' taxonomy for the 'job_listing' post type.
     *
     * Used to classify job listings based on experience levels (e.g., Entry, Mid, Senior).
     * Appears in the backend and supports REST API use.
     *
     * @since 1.0.0
     */
    function careers_register_experience_level_taxonomy() {
        $args = array(
            'hierarchical'  => true,
            'labels'        => array(
                'name'                       => __( 'Experience Levels', 'careers-page' ),
                'singular_name'              => __( 'Experience Level', 'careers-page' ),
                'menu_name'                  => __( 'Experience Levels', 'careers-page' ),
                'all_items'                  => __( 'All Experience Levels', 'careers-page' ),
                'edit_item'                  => __( 'Edit Experience Level', 'careers-page' ),
                'view_item'                  => __( 'View Experience Level', 'careers-page' ),
                'update_item'                => __( 'Update Experience Level', 'careers-page' ),
                'add_new_item'               => __( 'Add New Experience Level', 'careers-page' ),
                'new_item_name'              => __( 'New Experience Level Name', 'careers-page' ),
                'search_items'               => __( 'Search Experience Levels', 'careers-page' ),
                'popular_items'              => __( 'Popular Experience Levels', 'careers-page' ),
                'separate_items_with_commas' => __( 'Separate experience levels with commas', 'careers-page' )
            ),
            'show_ui'       => true,
            'show_tagcloud' => false,
            'show_in_rest'  => true,
            'rewrite'       => array( 'slug' => 'experience-level' )
        );

        register_taxonomy( 'experience_level', 'job_listing', $args );
    }
}

add_action( 'init', 'careers_register_experience_level_taxonomy' );

// Register Job Type Taxonomy
if ( ! function_exists( 'careers_register_job_type_taxonomy' ) ) {
    /**
     * Register the 'job_type' taxonomy for the 'job_listing' post type.
     *
     * Used to classify job listings by type (Full-Time, Part-Time, Contract, etc.).
     * Useful for filtering and managing job categories.
     *
     * @since 1.0.0
     */
    function careers_register_job_type_taxonomy() {
        $args = array(
            'hierarchical'  => true,
            'labels'        => array(
                'name'                       => __( 'Job Types', 'careers-page' ),
                'singular_name'              => __( 'Job Type', 'careers-page' ),
                'menu_name'                  => __( 'Job Types', 'careers-page' ),
                'all_items'                  => __( 'All Job Types', 'careers-page' ),
                'edit_item'                  => __( 'Edit Job Type', 'careers-page' ),
                'view_item'                  => __( 'View Job Type', 'careers-page' ),
                'update_item'                => __( 'Update Job Type', 'careers-page' ),
                'add_new_item'               => __( 'Add New Job Type', 'careers-page' ),
                'new_item_name'              => __( 'New Job Type Name', 'careers-page' ),
                'search_items'               => __( 'Search Job Types', 'careers-page' ),
                'popular_items'              => __( 'Popular Job Types', 'careers-page' ),
                'separate_items_with_commas' => __( 'Separate job types with commas', 'careers-page' )
            ),
            'show_ui'       => true,
            'show_tagcloud' => false,
            'show_in_rest'  => true,
            'rewrite'       => array( 'slug' => 'job-type' )
        );

        register_taxonomy( 'job_type', 'job_listing', $args );
    }
}

add_action( 'init', 'careers_register_job_type_taxonomy' );

// Register Location Taxonomy
if ( ! function_exists( 'careers_register_location_taxonomy' ) ) {
    /**
     * Register the 'location' taxonomy for the 'job_listing' post type.
     *
     * Allows assigning locations (e.g., Remote, Mumbai) to job posts.
     * Supports hierarchy, admin UI, and REST API access.
     * 
     * @since 1.0.0
     */
    function careers_register_location_taxonomy() {
        $args = array(
            'hierarchical'  => true,
            'labels'        => array(
                'name'                       => __( 'Locations', 'careers-page' ),
                'singular_name'              => __( 'Location', 'careers-page' ),
                'menu_name'                  => __( 'Locations', 'careers-page' ),
                'all_items'                  => __( 'All Locations', 'careers-page' ),
                'edit_item'                  => __( 'Edit Location', 'careers-page' ),
                'view_item'                  => __( 'View Location', 'careers-page' ),
                'update_item'                => __( 'Update Location', 'careers-page' ),
                'add_new_item'               => __( 'Add New Location', 'careers-page' ),
                'new_item_name'              => __( 'New Location Name', 'careers-page' ),
                'search_items'               => __( 'Search Locations', 'careers-page' ),
                'popular_items'              => __( 'Popular Locations', 'careers-page' ),
                'separate_items_with_commas' => __( 'Separate locations with commas', 'careers-page' )
            ),
            'show_ui'       => true,
            'show_tagcloud' => false,
            'show_in_rest'  => true,
            'rewrite'       => array( 'slug' => 'location' )
        );

        register_taxonomy( 'location', 'job_listing', $args );
    }
}

add_action( 'init', 'careers_register_location_taxonomy' );


/**
 * Candidate profile URLs: /candidate/{username}/
 * Keep this file only; remove previous author/candidate rewrite code. 
 */
/* 1) Prepend rewrite rules for /candidate/{username}/ */

if ( ! function_exists( 'careers_candidate_author_rules' ) ) {
    /**
     * Add custom rewrite rules for candidate profiles.
     *
     * @param array $rules Existing rewrite rules.
     * @return array Modified rewrite rules.
     */
    function careers_candidate_author_rules( $rules ) {
        $new = array();

        $new['candidate/([^/]+)/feed/(feed|rdf|rss|rss2|atom)/?$'] = 'index.php?author_name=$matches[1]&feed=$matches[2]';
        $new['candidate/([^/]+)/feed/?$']                           = 'index.php?author_name=$matches[1]&feed=rss2';
        $new['candidate/([^/]+)/page/?([0-9]{1,})/?$']             = 'index.php?author_name=$matches[1]&paged=$matches[2]';
        $new['candidate/([^/]+)/?$']                                = 'index.php?author_name=$matches[1]';

        return $new + $rules;
    }
}    

add_filter( 'rewrite_rules_array', 'careers_candidate_author_rules' );

/* 2) One-time flush (no manual Permalinks save needed) */

if ( ! function_exists( 'careers_candidate_flush_rules_once' ) ) {
    /**
     * Flush rewrite rules for candidate profiles.
     */
    function careers_candidate_flush_rules_once() {
        if ( get_option( 'cs_candidate_rules_version' ) !== '1.0.0' ) {
            flush_rewrite_rules();
            update_option( 'cs_candidate_rules_version', '1.0.0' );
        }
    }
}

add_action( 'admin_init', 'careers_candidate_flush_rules_once' );

/* 3) Change the “View” link in Users -> /candidate/username/ */

if ( ! function_exists( 'careers_user_row_view_link' ) ) {
    /**
     * Modify the "View" link for user rows.
     *
     * @param array $actions Existing action links.
     * @param WP_User $user User object.
     * @return array Modified action links.
     */
    function careers_user_row_view_link( $actions, $user ) {
        if ( current_user_can( 'edit_user', $user->ID ) ) {
            // Start buffering for HTML output
            ob_start();
            ?>
            <a href="<?php echo esc_url( home_url( '/candidate/' . $user->user_nicename . '/' ) ); ?>" target="_blank">
                <?php echo esc_html__( 'View', 'careers-page' ); ?>
            </a>
            <?php
            $actions['view'] = ob_get_clean();
        }
        return $actions;
    }
} 

add_filter( 'user_row_actions', 'careers_user_row_view_link', 10, 2 );

/* 4) Optional: redirect /author/username/ -> /candidate/username/ (canonical) */

if ( ! function_exists( 'careers_redirect_author_to_candidate' ) ) {
    /**
     * Redirect author archive pages to candidate profiles.
     */
    function careers_redirect_author_to_candidate() {
        if ( is_author() ) {
            $author = get_query_var( 'author_name' );
            $target = home_url( '/candidate/' . $author . '/' );
            if ( strpos( $_SERVER['REQUEST_URI'], '/candidate/' ) === false ) {
                wp_safe_redirect( $target, 301 );
                exit;
            }
        }
    }
}

add_action( 'template_redirect', 'careers_redirect_author_to_candidate' );

add_filter('request', 'custom_author_request_filter');
if ( ! function_exists( 'custom_author_request_filter' ) ) {
    /**
     * Filter the request query variables to prevent conflicts with reserved slugs.
     *
     * @param array $query_vars The query variables.
     * @return array Modified query variables.
     */
    function custom_author_request_filter($query_vars) {
        // Prevent conflict with existing paths like 'jobs', 'category', etc.
        $reserved_slugs = ['jobs', 'category', 'tag', 'author', 'wp-admin', 'wp-content', 'wp-includes', 'feed', 'page', 'search'];

        if (isset($query_vars['author_name']) && in_array($query_vars['author_name'], $reserved_slugs)) {
            // Don't hijack reserved slugs
            unset($query_vars['author_name']);
        }

        return $query_vars;
    }    
}

/**
 * Block same email + job title re-application within X months.
 * Shows last application date & next eligible date in the error.
 */

if ( ! function_exists( 'careers_block_same_email_same_job' ) ) {
    /**
     * Prevent multiple applications for the same job by the same email within a set timeframe.
     *
     * Checks WPForms entries for previous applications with the same email and job title.
     * If found within the limit, adds an error message to the form.
     *
     * @param array $fields Form fields submitted.
     * @param array $entry Full entry data.
     * @param array $form_data Form metadata.
     *
     * @since 1.0.0
     */
    function careers_block_same_email_same_job( $fields, $entry, $form_data ) {
        global $wpdb;

        $email = '';
        $email_field_id = '';
        if ( ! empty( $fields ) && is_array( $fields ) ) {
            foreach ( $form_data['fields'] as $id => $field ) {
                if ( isset( $field['type'] ) && $field['type'] === 'email' ) {
                    $email_field_id = $id;
                    if ( isset( $fields[$id]['value'] ) ) {
                        $email = sanitize_email( $fields[$id]['value'] );
                    }
                    break;
                }
            }
        }

        $job_title = '';
        $job_field_id = '';
        if ( ! empty( $fields ) && is_array( $fields ) ) {
            foreach ( $form_data['fields'] as $id => $field ) {
                if ( isset( $field['type'] ) && $field['type'] === 'hidden' ) {
                    $job_field_id = $id;
                    if ( isset( $fields[$id]['value'] ) ) {
                        $job_title = sanitize_text_field( $fields[$id]['value'] );
                    }
                    break;
                }
            }
        }

        if ( empty( $email ) || empty( $job_title ) || empty( $email_field_id ) || empty( $job_field_id ) ) {
            return;
        }

        $months_limit = 2;

        $entries_table = $wpdb->prefix . 'wpforms_entries';
        $entry_fields_table = $wpdb->prefix . 'wpforms_entry_fields';

        $sql = "
            SELECT e.date
            FROM {$entries_table} e
            INNER JOIN {$entry_fields_table} ef_email
                ON e.entry_id = ef_email.entry_id
                AND ef_email.field_id = %d
                AND ef_email.value = %s
            INNER JOIN {$entry_fields_table} ef_job
                ON e.entry_id = ef_job.entry_id
                AND ef_job.field_id = %d
                AND ef_job.value = %s
            WHERE e.form_id = %d
            ORDER BY e.date DESC
            LIMIT 1
        ";

        $last_date = $wpdb->get_var(
            $wpdb->prepare(
                $sql,
                $email_field_id,
                $email,
                $job_field_id,
                $job_title,
                intval( $form_data['id'] )
            )
        );

        if ( $last_date ) {
            $last_applied_ts  = strtotime( $last_date );
            $next_eligible_ts = strtotime( "+{$months_limit} months", $last_applied_ts );
            $current_ts       = current_time( 'timestamp' );

            if ( $current_ts < $next_eligible_ts ) {
                $last_applied  = date( 'd-m-Y', $last_applied_ts );
                $next_eligible = date( 'd-m-Y', $next_eligible_ts );

                wpforms()->process->errors[ $form_data['id'] ]['header'] =
                    '<span class="custom-wpforms-warning"><p>' .
                    sprintf(
                        esc_html__( "⚠ You can't apply yet — you already applied on %s, try again after %s", 'careers-page' ),
                        esc_html( $last_applied ),
                        esc_html( $next_eligible )
                    ) .
                    '</p></span>';
            }
        }
    }
}

add_action( 'wpforms_process', 'careers_block_same_email_same_job', 10, 3 );


/**
 * Save WPForms submissions into user meta (append mode)
 * Skip Name, but save Email + all other fields
 */

if ( ! function_exists( 'careers_save_job_application_submission' ) ) {
    /**
     * Save WPForms job application submissions into user meta.
     * Extracts email and other fields, skipping name.
     * Creates a user if none exists with the email.
     * Appends application data to user meta 'job_applications'.
     * @param array $fields Form fields submitted.
     * @param array $entry Full entry data.
     * @param array $form_data Form metadata.
     * @since 1.0.0
     */
    function careers_save_job_application_submission( $fields, $entry, $form_data ) {

    // Skip Newsletter form (example: ID = 254)
    if ( intval( $form_data['id'] ) === 254 ) {
        return; // newsletter data save nahi karvu
    }
    $user_email = '';
    $application_data = [];

    if ( ! empty( $fields ) && is_array( $fields ) ) {
        foreach ( $fields as $field ) {
            $label = $field['name'];
            $label = str_replace( '_', ' ', $label );
            $label = sanitize_text_field( $label );

            $value = is_array( $field['value'] )
                ? implode(', ', $field['value'])
                : sanitize_text_field( $field['value'] );

            // Skip Name field only
            if ( strtolower(trim($label)) === 'name' ) {
                continue;
            }

            // Capture email
            if ( stripos( $label, 'email' ) !== false && empty( $user_email ) ) {
                $user_email = sanitize_email( $field['value'] );
            }

            $application_data[$label] = $value;
        }
    }
    
    if ( empty( $user_email ) || !is_email( $user_email ) ){ 
        return;
    }    

    // Find or create user
    $user = get_user_by( 'email', $user_email );
    if ( !$user ) {
        $user_id = wp_create_user( $user_email, wp_generate_password( 12, false ), $user_email );
        if ( is_wp_error( $user_id ) ){
            return;
        }   
        $user = get_user_by( 'id', $user_id );
    }
    $user_id = $user->ID;

    // Always add applied_at & status at submission time
    $application_data['applied_at'] = current_time( 'mysql' );
    $application_data['status']     = 'Pending';

    // Get existing applications
    $applications = get_user_meta( $user_id, 'job_applications', true );
    if ( !is_array( $applications ) ) $applications = [];

    // Append new application
    $applications[] = $application_data;

    update_user_meta( $user_id, 'job_applications', $applications );

    // Ensure WP user email is updated
    wp_update_user( [
        'ID' => $user_id,
        'user_email' => $user_email,
    ] );
}

}

add_action( 'wpforms_process_complete', 'careers_save_job_application_submission', 10, 3 );

/**
 * Display job applications in user profile
 */
if ( ! function_exists( 'careers_show_job_applications_profile' ) ) {
    /**
     * Display job application data in the user profile page.
     * Shows each application with fields except Name and Email.
     * @param WP_User $user The user object.
     * @since 1.0.0
     */
    function careers_show_job_applications_profile( $user ) {
    $applications = get_user_meta( $user->ID, 'job_applications', true );
    if ( ! is_array( $applications ) ) {
        $applications = [];
    }

    ob_start();
    ?>
    <h3><?php echo esc_html__( 'Job Application Data', 'careers-page' ); ?></h3>
    <?php
    if ( empty( $applications ) ) {
        ?>
        <p><?php echo esc_html__( 'No applications found for this user.', 'careers-page' ); ?></p>
        <?php
    } else {
        foreach ( $applications as $index => $app ) {
            if ( ! is_array( $app ) ) continue;

            echo '<h3>Application ' . ( $index + 1 ) . '</h3>';
            echo '<table class="form-table">';

            foreach ( $app as $field => $value ) {
                if ( strtolower(trim($field)) === 'name' ) {
                    continue;
                }

                // 🚫 Skip applied_at (Application Date) field from profile page
                // if ( strtolower(trim($field)) === 'applied_at' ) {
                //     continue;
                // }

                $row_class = ( stripos($field, 'notice period') !== false && stripos($field, 'serving') === false )
                    ? 'notice-period-row'
                    : '';

                $id_attr = ( stripos($field, 'currently serving notice period') !== false )
                    ? 'notice-status-field'
                    : '';
                ?>
                <tr class="<?php echo esc_attr($row_class); ?>">
                    <th><label><?php echo esc_html( $field ); ?></label></th>
                    <td>
                        <input type="text"
                            id="<?php echo esc_attr($id_attr); ?>"
                            name="job_applications[<?php echo $index; ?>][<?php echo esc_attr( $field ); ?>]"
                            value="<?php echo esc_attr( $value ); ?>"
                            class="regular-text" />
                    </td>
                </tr>
                <?php
            }

            echo '</table><hr>';
        }
    }

    echo ob_get_clean();
}

}

add_action( 'show_user_profile', 'careers_show_job_applications_profile' );
add_action( 'edit_user_profile', 'careers_show_job_applications_profile' );

/**
 * Save edits from user profile (overwrite mode)
 */
if ( ! function_exists( 'careers_save_job_applications_profile_edits' ) ) {
    /**
     * Save edits to job application data from user profile.
     * Overwrites existing application entries by index.
     * @param int $user_id The ID of the user being edited.
     * @since 1.0.0
     */
    function careers_save_job_applications_profile_edits( $user_id ) {
        if ( ! current_user_can( 'edit_user', $user_id ) ) return;

        if ( isset( $_POST['job_applications'] ) && is_array( $_POST['job_applications'] ) ) {
            $applications = get_user_meta( $user_id, 'job_applications', true );
            if ( ! is_array( $applications ) ) $applications = [];

            foreach ( $_POST['job_applications'] as $index => $app ) {
                $entry = [];

                // preserve old applied_at
                $old_app = isset($applications[$index]) ? $applications[$index] : [];

                foreach ( $app as $field => $value ) {
                    // Skip applied_at from POST (so it won’t create "Applied At" field)
                    if ( strtolower(trim($field)) === 'applied_at' ) {
                        continue;
                    }

                    $field = str_replace( '_', ' ', $field );
                    $clean_field = sanitize_text_field( $field );
                    $clean_value = sanitize_text_field( $value );
                    $entry[$clean_field] = $clean_value;

                    // Update WP user email if edited
                    if ( stripos( $clean_field, 'email' ) !== false && is_email( $clean_value ) ) {
                        wp_update_user([
                            'ID'         => $user_id,
                            'user_email' => $clean_value,
                        ]);
                    }
                }

                //  Preserve original applied_at value
                if ( ! empty( $old_app['applied_at'] ) ) {
                    $entry['applied_at'] = $old_app['applied_at'];
                }

                $applications[$index] = $entry;
            }
            update_user_meta( $user_id, 'job_applications', $applications );
        }
    }

}

add_action( 'personal_options_update', 'careers_save_job_applications_profile_edits' );
add_action( 'edit_user_profile_update', 'careers_save_job_applications_profile_edits'   );

// AJAX handler to update single application (Skip Name)

if ( ! function_exists( 'careers_update_single_application_callback' ) ) {
    /**
     * AJAX callback to update a single job application entry.
     * Expects user_id, index, and other fields in POST data.
     * Overwrites the application at the given index.
     * Also updates status history accordingly.
     * @since 1.0.0
     */
    function careers_update_single_application_callback() {
        $user_id = isset( $_POST['user_id'] ) ? intval( $_POST['user_id'] ) : 0;
        $index   = isset( $_POST['index'] ) ? intval( $_POST['index'] ) : 0;

        if ( ! $user_id || $index < 0 ) {
            wp_send_json_error( [ 'error' => 'Invalid request.' ] );
        }

        $applications = get_user_meta( $user_id, 'job_applications', true );
        if ( ! is_array( $applications ) || ! isset( $applications[$index] ) ) {
            wp_send_json_error( [ 'error' => 'Application not found.' ] );
        }

        // old entry preserve
        $old_entry = $applications[$index];

        // Build updated entry (skip applied_at)
        $updated_entry = [];

        if ( ! empty( $_POST ) && is_array( $_POST ) ) {
            foreach ( $_POST as $key => $val ) {
                if ( in_array( $key, [ 'action', 'user_id', 'index', 'applied_at' ] ) ){ 
                    continue;
                }    
                $clean_key = str_replace( '_', ' ', $key );
                $updated_entry[$clean_key] = sanitize_text_field( $val );
            }
        }

        // Ensure status is set
        if ( empty( $updated_entry['status'] ) ) {
            $updated_entry['status'] = 'Pending';
        }

        // Preserve applied_at value
        if ( ! empty( $old_entry['applied_at'] ) ) {
            $updated_entry['applied_at'] = $old_entry['applied_at'];
        } else {
            $updated_entry['applied_at'] = current_time( 'mysql' ); // fallback if missing
        }

        // overwrite the existing application at same index
        $applications[$index] = $updated_entry;
        update_user_meta( $user_id, 'job_applications', $applications );

        // ---- Status History Update ----
        $history = get_user_meta( $user_id, 'status_history', true );
        if ( ! is_array( $history ) ) $history = [];

        // Find resume field dynamically
        $resume_url = '';
        foreach ( $updated_entry as $field_key => $field_val ) {
            if ( stripos( $field_key, 'resume' ) !== false ) {
                $resume_url = $field_val;
                break;
            }
        }

        $new_record = [
            'changed_at' => current_time( 'mysql' ),
            'status'     => $updated_entry['status'],
            'position'   => ! empty( $updated_entry['Position'] ) ? $updated_entry['Position'] : '',
            'resume_url' => $resume_url,
        ];

        // overwrite same index in history
        $history[$index] = $new_record;

        update_user_meta( $user_id, 'status_history', $history );

        wp_send_json_success( [ 'message' => 'Application updated successfully' ] );
    }

}

add_action( 'wp_ajax_careers_update_single_application', 'careers_update_single_application_callback' );
add_action( 'wp_ajax_nopriv_careers_update_single_application', 'careers_update_single_application_callback' );

/**
 * AJAX callback to get applicant status history.
 */

if ( ! function_exists( 'careers_get_status_history_callback' ) ) {
    /**
     * AJAX callback to retrieve an applicant's status history.
     *
     * Fetches and displays the status change history for a given user ID.
     *
     * @since 1.0.0
     */
    function careers_get_status_history_callback() {
        $user_id = isset( $_POST['user_id'] ) ? intval( $_POST['user_id'] ) : 0;

        if ( ! $user_id ) {
            echo '<div class="text-white">' . esc_html__( 'Invalid request.', 'careers-page' ) . '</div>';
            wp_die();
        }

        $history = get_user_meta( $user_id, 'status_history', true );
        if ( ! is_array( $history ) ) {
            $history = [];
        }

        ob_start();

        if ( empty( $history ) ) {
            // No history available message
            echo '<div class="text-gray-400 text-center py-6">' . esc_html__( 'No history available', 'careers-page' ) . '</div>';
        } else {
            foreach ( $history as $record ) {
                $status     = isset( $record['status'] ) ? esc_html( $record['status'] ) : '';
                $position   = isset( $record['position'] ) ? esc_html( $record['position'] ) : '';
                $resume_url = isset( $record['resume_url'] ) ? esc_url( $record['resume_url'] ) : '';
                $changed_at = isset( $record['changed_at'] ) ? esc_html( date( 'd-m-Y h:i A', strtotime( $record['changed_at'] ) ) ) : '';

                ?>
                <div class="space-y-3">
                    <div class="text-[18px] mt-[33px] font-semibold text-white">
                        <?php echo esc_html__( 'Changed on:', 'careers-page' ); ?>
                        <span class="font-normal"><?php echo $changed_at; ?></span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="custom-label block mb-1"><?php echo esc_html__( 'Position', 'careers-page' ); ?></label>
                            <div class="static-field"><?php echo $position; ?></div>
                        </div>
                        <div>
                            <label class="custom-label block mb-1"><?php echo esc_html__( 'Resume', 'careers-page' ); ?></label>
                            <?php if ( ! empty( $resume_url ) ) : ?>
                                <div class="resume-field max-[425px]:flex max-[425px]:flex-col max-[425px]:gap-[10.5px]">
                                    <a href="<?php echo esc_url( $resume_url ); ?>" target="_blank" class="history-resume-link font-lato  flex items-center justify-between px-[20px] py-[11px] w-[100%] h-[40px] rounded-[6px] bg-[rgba(217,217,217,0.2)] text-[#E9E9E9]">
                                        <?php echo esc_html__( 'Resume', 'careers-page' ); ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="12" viewBox="0 0 20 12" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10 0C16.6009 0 19.8961 5.19737 19.8961 5.19737C19.964 5.30452 20 5.42875 20 5.5556C20 5.68244 19.964 5.80667 19.8961 5.91382C19.8961 5.91382 16.6009 11.1112 10 11.1112C3.39906 11.1112 0.103928 5.91382 0.103928 5.91382C0.0360423 5.80667 0 5.68244 0 5.5556C0 5.42875 0.0360423 5.30452 0.103928 5.19737C0.103928 5.19737 3.39906 0 10 0ZM10 1.33334C7.66932 1.33334 5.77775 3.22491 5.77775 5.5556C5.77775 7.88628 7.66932 9.77785 10 9.77785C12.3307 9.77785 14.2223 7.88628 14.2223 5.5556C14.2223 3.22491 12.3307 1.33334 10 1.33334Z" fill="white"/>
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8.74558 2.95292C9.13671 2.76386 9.56542 2.66542 9.99984 2.66492C10.4343 2.66441 10.8632 2.76186 11.2548 2.95001C11.6463 3.13815 11.9904 3.41216 12.2615 3.75164C12.5325 4.09112 12.7236 4.48735 12.8204 4.91085C12.9171 5.33434 12.9172 5.77422 12.8205 6.19774C12.7239 6.62127 12.533 7.01755 12.262 7.35712C11.9911 7.69668 11.647 7.97079 11.2555 8.15905C10.864 8.34732 10.4351 8.44489 10.0007 8.44451C9.33145 8.44423 8.68303 8.21173 8.16608 7.78669C7.64912 7.36165 7.29567 6.77041 7.16602 6.11383C7.5765 6.26469 8.02819 6.25896 8.43472 6.09772C8.84124 5.93648 9.17407 5.63106 9.36956 5.23986C9.56505 4.84865 9.60949 4.39912 9.49438 3.97721C9.37926 3.5553 9.11267 3.19063 8.74558 2.95292Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <a href="<?php echo esc_url( $resume_url ); ?>" download class="history-resume-link font-lato  flex justify-between items-center px-[20px] py-[11px] w-[100%] h-[40px] rounded-[6px] bg-[rgba(217,217,217,0.2)] text-[#E9E9E9]">
                                        <?php echo esc_html__( 'Download', 'careers-page' ); ?>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="20" viewBox="0 0 25 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.6593 17.1577L10.5759 16.0768C10.4989 15.9973 10.4069 15.934 10.3052 15.8905C10.2034 15.8469 10.0941 15.8241 9.98341 15.8233C9.87276 15.8225 9.76306 15.8437 9.66071 15.8858C9.55836 15.9278 9.4654 15.9898 9.38727 16.0682C9.30914 16.1465 9.2474 16.2397 9.20564 16.3421C9.16388 16.4446 9.14295 16.5544 9.14407 16.665C9.14518 16.7757 9.16832 16.885 9.21213 16.9866C9.25595 17.0882 9.31955 17.1801 9.39925 17.2568L11.9059 19.7568C12.0624 19.9128 12.2745 20.0003 12.4955 20C12.7164 19.9997 12.9282 19.9116 13.0843 19.7552L15.5776 17.2552C15.6571 17.1782 15.7205 17.0861 15.764 16.9844C15.8075 16.8827 15.8303 16.7733 15.8311 16.6626C15.8319 16.552 15.8107 16.4423 15.7687 16.3399C15.7266 16.2376 15.6646 16.1446 15.5863 16.0665C15.5079 15.9884 15.4148 15.9266 15.3123 15.8849C15.2098 15.8431 15.1001 15.8222 14.9894 15.8233C14.8788 15.8244 14.7695 15.8475 14.6679 15.8914C14.5663 15.9352 14.4744 15.9988 14.3976 16.0785L13.326 17.1527L13.3209 12.4993C13.3207 12.2783 13.2327 12.0664 13.0763 11.9103C12.9198 11.7541 12.7078 11.6665 12.4868 11.6668C12.2658 11.667 12.0539 11.755 11.8978 11.9114C11.7416 12.0679 11.654 12.2799 11.6543 12.5009L11.6593 17.1577ZM8.70174 18.3335L8.51257 18.1452C8.1207 17.7539 7.90022 17.223 7.8996 16.6692C7.89897 16.1154 8.11825 15.584 8.50924 15.1918C8.75288 14.9476 9.0533 14.7676 9.38358 14.668C9.71387 14.5683 10.0637 14.5522 10.4018 14.621L10.3993 12.5026C10.399 11.9489 10.6186 11.4177 11.0096 11.0257C11.4007 10.6337 11.9314 10.4129 12.4851 10.4118C13.0388 10.4115 13.57 10.6311 13.962 11.0221C14.3541 11.4132 14.5749 11.9439 14.576 12.4976L14.5785 14.6193C15.0177 14.5316 15.4734 14.5875 15.8785 14.7787C16.2835 14.9698 16.6164 15.2861 16.8279 15.6809C17.0394 16.0757 17.1185 16.528 17.0533 16.9711C16.9881 17.4142 16.7822 17.8247 16.466 18.1418L16.2743 18.3335H19.9877C22.7469 18.3335 24.9877 16.0926 24.9877 13.3335C24.9877 9.73342 22.2669 8.72174 20.7619 8.44257C20.801 8.13424 20.821 7.81924 20.821 7.50007C20.821 3.36086 17.4602 0 13.3209 0C9.74759 0 6.75506 2.50419 6.00339 5.85088C4.39049 5.91376 2.86453 6.59853 1.74537 7.76166C0.626203 8.92479 0.00071287 10.476 0 12.0901C0.000883391 13.7458 0.659065 15.3335 1.82992 16.5042C3.00077 17.6749 4.5885 18.3328 6.24422 18.3335H8.70174Z" fill="white"/>
                                        </svg>
                                    </a>
                                </div>
                            <?php else : ?>
                                <div class="text-gray-400"><?php echo esc_html__( 'No resume available', 'careers-page' ); ?></div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="custom-label block mb-1"><?php echo esc_html__( 'Status', 'careers-page' ); ?></label>
                            <div class="static-field"><?php echo $status; ?></div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }

        echo ob_get_clean();
        wp_die();
    }

}

add_action( 'wp_ajax_get_status_history', 'careers_get_status_history_callback' );
add_action( 'wp_ajax_nopriv_get_status_history', 'careers_get_status_history_callback' );

/**
 * Hide specific Job Manager submenu items
 */
if ( ! function_exists( 'careers_remove_job_manager_menus' ) ) {
    /**
     * Remove specific submenu items from the Job Manager menu.
     *
     * Hides "Applications", "Resumes", and "Marketplace" submenu items.
     *
     * @since 1.0.0
     */
    function careers_remove_job_manager_menus() {
        remove_submenu_page( 'edit.php?post_type=job_listing', 'job-manager-landing-application' );
        remove_submenu_page( 'edit.php?post_type=job_listing', 'job-manager-landing-resumes' );
        remove_submenu_page( 'edit.php?post_type=job_listing', 'job-manager-marketplace' );
    }
}

add_action( 'admin_menu', 'careers_remove_job_manager_menus', 999 );

/**
 * HR Email Settings + Notification
 */

// =============================
// 1. Add HR Email Settings Menu
// =============================
add_action( 'admin_menu', 'careers_add_hr_email_menu' );
if ( ! function_exists( 'careers_add_hr_email_menu' ) ) {
    /**
     * Add HR Email Settings Menu
     * Creates a new admin menu item for HR email settings.
     * Accessible only to users with 'manage_options' capability.
     * @since 1.0.0
     */
    function careers_add_hr_email_menu() {
        add_menu_page(
            'HR Email Settings',      // Page title
            'HR Email',               // Menu title
            'manage_options',         // Capability
            'hr-email-settings',      // Slug
            'careers_hr_email_settings_page', // Callback
            'dashicons-email',        // Icon
            30                        // Position
        );
    }
}

// Settings page callback
if ( ! function_exists( 'careers_hr_email_settings_page' ) ) {
    /**
     * HR Email Settings Page
     */
    function careers_hr_email_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( 'HR Email Settings', 'careers-page' ); ?></h1>
            <?php settings_errors(); ?>
            <form method="post" action="options.php">
                <?php
                    settings_fields( 'hr_email_settings_group' );
                    do_settings_sections( 'hr-email-settings' );
                    submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}    

// =============================
// 2. Register Settings
// =============================
add_action( 'admin_init', 'careers_register_hr_email_settings' );
if ( ! function_exists( 'careers_register_hr_email_settings' ) ) {
    /**
     * Register HR Email Settings
     * Registers settings, sections, and fields for HR email notifications.
     * @since 1.0.0
     */
    function careers_register_hr_email_settings() {
        register_setting( 'hr_email_settings_group', 'hr_email_to' );
        register_setting( 'hr_email_settings_group', 'hr_email_subject' );
        register_setting( 'hr_email_settings_group', 'hr_email_message' );

        add_settings_section( 'hr_email_main', 'Notification Settings', null, 'hr-email-settings' );

        add_settings_field(
            'hr_email_to',
            'HR Recipient Email',
            function() {
                $value = get_option( 'hr_email_to', '' );
                echo '<input type="text" name="hr_email_to" value="' . esc_attr( $value ) . '" class="regular-text" />';
            },
            'hr-email-settings',
            'hr_email_main'
        );

        add_settings_field(
            'hr_email_subject',
            'Email Subject',
            function() {
                $value = get_option( 'hr_email_subject', '' );
                echo '<input type="text" name="hr_email_subject" value="' . esc_attr( $value ) . '" class="regular-text" />';
            },
            'hr-email-settings',
            'hr_email_main'
        );

        add_settings_field(
            'hr_email_message',
            'Email Template',
            function() {
                $value = get_option( 'hr_email_message', '' );
                echo '<textarea name="hr_email_message" rows="10" class="large-text">' . htmlspecialchars( $value ) . '</textarea>';
                echo '<p><em>Available placeholders: {name}, {email}, {job_title}, {profile_url}</em></p>';
            },
            'hr-email-settings',
            'hr_email_main'
        );
    }
}

// =============================
// 3. Send HR Email on Submission
// =============================
if ( ! function_exists( 'careers_notify_hr_after_submission' ) ) {
    /**
     * Send HR Email Notification After Form Submission
     *
     * Sends an email to the HR recipient with candidate details after a WPForms submission.
     * Uses placeholders in the email template for dynamic content.
     *
     * @param array $fields Form fields submitted.
     * @param array $entry Full entry data.
     * @param array $form_data Form metadata.
     *
     * @since 1.0.0
     */
    function careers_notify_hr_after_submission( $fields, $entry, $form_data ) {
        $name      = '';
        $email     = '';
        $job_title = '';

        // Extract Name, Email & Job Title fields
        if ( ! empty( $fields ) && is_array( $fields ) ) {
            foreach ( $fields as $field ) {
                $label = strtolower( trim( $field['name'] ) );

                if ( empty( $name ) && ( strpos( $label, 'name' ) !== false || strpos( $label, 'full name' ) !== false ) ) {
                    $name = sanitize_text_field( $field['value'] );
                }

                if ( empty( $email ) && ( strpos( $label, 'email' ) !== false ) ) {
                    $email = sanitize_email( $field['value'] );
                }

                if ( empty( $job_title ) && ( strpos( $label, 'job title' ) !== false || strpos( $label, 'position' ) !== false ) ) {
                    $job_title = sanitize_text_field( $field['value'] );
                }
            }
        }

        if ( empty( $name ) || empty( $email ) ) {
            return;
        }

        // Get user by email first
        $user = get_user_by( 'email', $email );

        if ( $user ) {
            $username = $user->user_login;
        } else {
            // If no user found, fallback to username generation
            $base_username = sanitize_user( strtolower( str_replace( ' ', '_', $name ) ) );
            $username      = $base_username;
            $count = 1;
            while ( username_exists( $username ) ) {
                $username = $base_username . '_' . $count;
                $count++;
            }
        }

        // Always correct username (with _1 if needed)
        $profile_url = site_url( '/candidate/' . $username . '/' );

        // Get settings
        $to      = get_option( 'hr_email_to', '' );
        $subject = get_option( 'hr_email_subject', '' );
        $message = get_option( 'hr_email_message', '' );

        // Stop if HR emails not set
        if ( empty( $to ) ) {
            return;
        }

        // Split multiple emails by comma
        $recipients = explode( ',', $to );

        // Trim and validate emails
        $recipients = array_map( 'trim', $recipients );
        $recipients = array_filter( $recipients, 'is_email' );

        if ( empty( $recipients ) ) {
            return;
        }

        // Replace placeholders
        $replacements = array(
            '{name}'           => esc_html( $name ),
            '{email}'          => esc_html( $email ),
            '{job_title}'      => esc_html( $job_title ),
            '{profile_url}'    => esc_url( $profile_url ),
        );

        $message = str_replace( array_keys( $replacements ), array_values( $replacements ), $message );
        $subject = str_replace( array_keys( $replacements ), array_values( $replacements ), $subject );

        $headers = array( 'Content-Type: text/html; charset=UTF-8' );

        // Send email to all recipients
        wp_mail( $recipients, $subject, $message, $headers );
    }
}

add_action( 'wpforms_process_complete', 'careers_notify_hr_after_submission', 20, 3 );

/**
 * Attach PDF to candidate notification in all WPForms
 * Global Email Settings + Per Job Form/PDF Selection
 */

// 1. Add Meta Box in Job Listing Edit Screen
add_action( 'add_meta_boxes', function() {
    add_meta_box(
        'job_form_pdf',
        __( 'Job Form & PDF Settings', 'careers-page' ),
        'careers_render_job_form_pdf_meta_box',
        'job_listing',
        'normal',
        'default'
    );
});

// Render Meta Box (Only Form + PDF)
if ( ! function_exists( 'careers_render_job_form_pdf_meta_box' ) ) {
    /**
     * Render the Job Form & PDF Settings meta box.
     *
     * Allows selection of a WPForm and uploading a PDF file for job listings.
     *
     * @param WP_Post $post The current post object.
     *
     * @since 1.0.0
     */
    function careers_render_job_form_pdf_meta_box( $post ) {
        $form_id = get_post_meta( $post->ID, '_job_form_id', true );
        $pdf_id  = get_post_meta( $post->ID, '_job_pdf_id', true );

        // Get all WPForms
        $forms = wpforms()->form->get();
        ?>
        <p>
            <label><strong><?php esc_html_e( 'Select WPForm', 'careers-page' ); ?></strong></label><br>
            <select name="job_form_id">
                <option value=""><?php esc_html_e( '-- Select Form --', 'careers-page' ); ?></option>
                <?php foreach( $forms as $form ): ?>
                    <option value="<?php echo esc_attr( $form->ID ); ?>" <?php selected( $form_id, $form->ID ); ?>>
                        <?php echo esc_html( $form->post_title ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label><strong><?php esc_html_e( 'Upload PDF', 'careers-page' ); ?></strong></label><br>
            <input type="file" name="job_pdf_file"><br>
            <?php if ( $pdf_id ) : ?>
                <?php esc_html_e( 'Current:', 'careers-page' ); ?>
                <a href="<?php echo esc_url( wp_get_attachment_url( $pdf_id ) ); ?>" target="_blank">
                    <?php esc_html_e( 'View PDF', 'careers-page' ); ?>
                </a>
                <input type="hidden" name="current_pdf_id" value="<?php echo esc_attr( $pdf_id ); ?>">
            <?php endif; ?>
        </p>
        <?php
    }
}

// 2. Save Job Meta Data
add_action( 'save_post_job_listing', 'careers_save_job_meta_data' );
if ( ! function_exists( 'careers_save_job_meta_data' ) ) {
    /**     
     * Save Job Form & PDF Meta Data   
     * Saves the selected WPForm ID and uploaded PDF file for job listings.
     * @param int $post_id The ID of the post being saved.
     * @since 1.0.0
     */
    function careers_save_job_meta_data( $post_id ) {

        if ( isset( $_POST['job_form_id'] ) ) {
            update_post_meta( $post_id, '_job_form_id', intval( $_POST['job_form_id'] ) );
        }

        // Handle PDF upload
        if ( ! empty( $_FILES['job_pdf_file']['tmp_name'] ) ) {
            $upload = wp_handle_upload( $_FILES['job_pdf_file'], ['test_form' => false] );
            if ( empty( $upload['error'] ) ) {
                $attachment_id = wp_insert_attachment( [
                    'post_mime_type' => $upload['type'],
                    'post_title'     => basename( $upload['file'] ),
                    'post_status'    => 'inherit'
                ], $upload['file'] );
                require_once ABSPATH . 'wp-admin/includes/image.php';
                $attach_data = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
                wp_update_attachment_metadata( $attachment_id, $attach_data );
                update_post_meta( $post_id, '_job_pdf_id', $attachment_id );
            }
        } else if ( isset( $_POST['current_pdf_id'] ) ) {
            update_post_meta( $post_id, '_job_pdf_id', intval( $_POST['current_pdf_id'] ) );
        }
    }
}    

// 3. Add Global Settings Page (Top-level menu)
add_action( 'admin_menu', 'careers_add_job_notification_menu' );
if ( ! function_exists( 'careers_add_job_notification_menu' ) ) {
    /**
     * Add Job Notification Settings Menu
     * Creates a new admin menu item for job notification settings.     
     * Accessible only to users with 'manage_options' capability.
     * @since 1.0.0
     */
    function careers_add_job_notification_menu() {
        add_menu_page(
            __( 'Job Notifications', 'careers-page' ), // Page title
            __( 'Job Notifications', 'careers-page' ), // Menu title
            'manage_options',
            'job-notification-settings',
            'careers_render_job_notification_settings',
            'dashicons-email-alt2',
            26
        );
    }
}
// Render Settings Page
if ( ! function_exists( 'careers_render_job_notification_settings' ) ) {
    /**
     * Render the Job Notification Settings page.
     */
    function careers_render_job_notification_settings() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Job Notification Settings', 'careers-page' ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'job_notification_settings' );
                do_settings_sections( 'job-notification-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}    

// Register Settings
add_action( 'admin_init', 'careers_register_job_notification_settings' );
if ( ! function_exists( 'careers_register_job_notification_settings' ) ) {
    /**
     * Register Job Notification Settings
     * Registers settings, sections, and fields for job notification emails.
     * @since 1.0.0
     */
    function careers_register_job_notification_settings() {
    register_setting( 'job_notification_settings', 'job_email_subject', [
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field'
    ] );
    register_setting( 'job_notification_settings', 'job_email_body', [
        'type'              => 'string',
        'sanitize_callback' => 'wp_kses_post'
    ] );

    add_settings_section( 'job_email_section', __( 'Email Settings', 'careers-page' ), null, 'job-notification-settings' );

    add_settings_field(
        'job_email_subject',
        __( 'Email Subject', 'careers-page' ),
        function() {
            $subject = get_option( 'job_email_subject', __( 'Thank You for Applying to Concatstring.', 'careers-page' ) );
            echo '<input type="text" name="job_email_subject" value="' . esc_attr( $subject ) . '" style="width:100%;">';
        },
        'job-notification-settings',
        'job_email_section'
    );

    add_settings_field(
        'job_email_body',
        __( 'Email Body', 'careers-page' ),
        function() {
            $body = get_option( 'job_email_body', '
                <p>' . __( 'Dear {name},', 'careers-page' ) . '</p>
                <p>' . __( 'Thank you for applying to Concatstring...', 'careers-page' ) . '</p>
            ' );
            echo '<textarea name="job_email_body" rows="12" style="width:100%;">' . esc_textarea( $body ) . '</textarea>';
            echo '<p><small>' . __( 'Use {name} for candidate\'s name.', 'careers-page' ) . '</small></p>';
        },
        'job-notification-settings',
        'job_email_section'
    );
    }
}    

// --------------------
// Placeholder Parser
// --------------------
if ( ! function_exists( 'careers_parse_email_placeholders' ) ) {
    function careers_parse_email_placeholders( $content, $user_data = [] ) {
        $replacements = [
            '{name}'      => isset( $user_data['name'] ) ? $user_data['name'] : '',
            '{email}'     => isset( $user_data['email'] ) ? $user_data['email'] : '',
            '{year}'      => date( 'Y' ),
        ];
        return strtr( $content, $replacements );
    }
}

// --------------------
// Send Email
// --------------------
if ( ! function_exists( 'careers_send_application_email' ) ) {
    function careers_send_application_email( $candidate_email, $candidate_name ) {
        $user_data = [
            'name'  => $candidate_name,
            'email' => $candidate_email,
        ];

        $subject = get_option( 'job_email_subject', 'Thank You for Applying' );
        $body    = get_option( 'job_email_body', 'Dear {name}, Thank you for applying at {site_name}. © {year}' );

        // Replace placeholders
        $subject = careers_parse_email_placeholders( $subject, $user_data );
        $body    = careers_parse_email_placeholders( $body, $user_data );

        $headers = [ 'Content-Type: text/html; charset=UTF-8' ];
        wp_mail( $candidate_email, $subject, $body, $headers );
    }
}

// 4. Send Email + PDF on Form Submit
add_action( 'wpforms_process_complete', 'careers_send_pdf_on_form_submission', 10, 3 );
if ( ! function_exists( 'careers_send_pdf_on_form_submission' ) ) {
    /**
     * Send PDF Attachment on Form Submission
     * Sends an email with a PDF attachment to every candidate (personal or corporate email).
     *
     * @param array $fields Form fields submitted.
     * @param array $entry Full entry data.
     * @param array $form_data Form metadata.
     * @since 1.0.0
     */
    function careers_send_pdf_on_form_submission( $fields, $entry, $form_data ) {
        // Find job linked to this form
        $jobs = get_posts([
            'post_type'   => 'job_listing',
            'numberposts' => 1,
            'meta_key'    => '_job_form_id',
            'meta_value'  => $form_data['id'],
        ]);
        if ( empty( $jobs ) ) { 
            return;
        }

        $job    = $jobs[0];
        $pdf_id = get_post_meta( $job->ID, '_job_pdf_id', true );

        // Global Email Settings
        $subject = get_option( 'job_email_subject', __( 'Thank You for Applying to Concatstring.', 'careers-page' ) );
        $body    = get_option( 'job_email_body', '' );

        // Detect email + name field
        $email_field_id = array_key_first( wp_list_filter( $form_data['fields'], [ 'type' => 'email' ] ) );
        $name_field_id  = array_key_first( wp_list_filter( $form_data['fields'], [ 'type' => 'name' ] ) );

        $user_email = ! empty( $fields[ $email_field_id ]['value'] ) ? sanitize_email( $fields[ $email_field_id ]['value'] ) : '';
        $user_name  = ! empty( $fields[ $name_field_id ]['value'] ) ? sanitize_text_field( $fields[ $name_field_id ]['value'] ) : '';

        if ( ! $user_email ) { 
            return; 
        }

        // Always attach PDF if available
        $attachments = $pdf_id ? [ get_attached_file( $pdf_id ) ] : [];

        // Prepare replacements (supports {name}, {email}, {year})
        $user_data = [
            'name'  => $user_name,
            'email' => $user_email,
        ];

        // Replace placeholders in subject & body
        $subject = careers_parse_email_placeholders( $subject, $user_data );
        $message = careers_parse_email_placeholders( $body, $user_data );

        // Send as HTML
        $headers = [ 'Content-Type: text/html; charset=UTF-8' ];

        // Send email with PDF to candidate
        wp_mail( $user_email, $subject, $message, $headers, $attachments );
    }
}


// Auto-fill WPForms hidden field "Position" with current job title
add_filter( 'wpforms_field_data', 'careers_prefill_position_field', 10, 2 );

if ( ! function_exists( 'careers_prefill_position_field' ) ) {
    /**
     * Prefill "Position" field in WPForms with current job title.
     *
     * Automatically fills a hidden field labeled "Position" with the title of the current job listing.
     *
     * @param array $field The field data.
     * @param int   $field_id The ID of the field.
     * @return array Modified field data.
     * @since 1.0.0
     */
    function careers_prefill_position_field( $field, $field_id ) {

        if ( isset( $field['label'] ) && strtolower( trim( $field['label'] ) ) === 'position' ) {
            $field['default_value'] = get_the_title();
            }

        return $field;

    }
}

// Disable WPForms "Submit button is disabled" message
add_filter( 'wpforms_frontend_strings', function( $strings ) {
    if ( isset( $strings['submitBtnDisabled'] ) ) {
        $strings['submitBtnDisabled'] = ''; // Remove string completely
    }
    return $strings;
});

// Force 404 for non-published jobs
add_action( 'template_redirect', function() {
    if ( is_singular( 'job_listing' ) ) {
        global $post;
        if ( $post && $post->post_status !== 'publish' ) {
            global $wp_query;
            $wp_query->set_404();
            status_header( 404 );
            nocache_headers();

            // Manually load your custom not-found template
            $template = get_stylesheet_directory() . '/not-found.php';
            if ( file_exists( $template ) ) {
                include $template;
            } else {
                // fallback just in case file is missing
                wp_die( 'Not Found', '404 Not Found', [ 'response' => 404 ] );
            }
            exit;
        }
    }
});

// For any other 404 (invalid URL etc.), use not-found.php
add_filter( '404_template', function( $template ) {
    $custom = get_stylesheet_directory() . '/not-found.php';
    if ( file_exists( $custom ) ) {
        return $custom;
    }
    return $template; // fallback if not-found.php missing
});

add_filter( 'wpforms_frontend_form_atts', function( $attrs, $form_data ) {
    $attrs['autocomplete'] = 'off';
    return $attrs;
}, 10, 2 );


/**
 * Disable WordPress "Email Changed" Notification
 */
add_filter( 'send_email_change_email', '__return_false' );

