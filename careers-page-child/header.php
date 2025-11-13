<?php
/**
 * The header for our theme
 *
 * Displays <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Careers_Page
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
		rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'preload-hidden bg-black overflow-x-hidden' ); ?>>
<?php wp_body_open(); ?>

<div id="preloader" class="fixed inset-0 flex items-center justify-center bg-black z-[999999]">
	<img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/images/concat.svg"
		class="animate-spin [animation-duration:2s] h-22 w-20"
		alt="<?php echo esc_attr__( 'Loading...', 'careers-page' ); ?>" />
</div>

<div id="page" class="site">
	<header class="header fixed pt-0 left-0 top-0 w-full z-[9999]">
		<nav class="bg-[#00182D]">
			<div class="max-w-[1432px] h-[114px] flex flex-wrap items-center justify-between mx-auto p-4 py-[22px]">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center space-x-3 rtl:space-x-reverse 2xl:w-[286px] sm:w-[200px] md:w-[250px] lg:w-[286px] xl:w-[286px] w-[200px]">
					<?php
					$site_logo = get_field( 'site_logo', 'option' );
					if ( $site_logo ) :
						?>
						<img src="<?php echo esc_url( $site_logo['url'] ); ?>"
							alt="<?php echo esc_attr( $site_logo['alt'] ); ?>"
							class="h-auto w-full" />
					<?php endif; ?>
				</a>

				<!-- Mobile toggle button -->
				<button data-collapse-toggle="navbar-default" type="button"
					class="inline-flex items-center p-2 2xl:w-16 xl:w-16 lg:w-16 md:w-16 sm:w-12 w-12 2xl:h-16 xl:h-16 lg:h-16 md:h-16 sm:h-12 h-12 bg-white/10 border border-white/30 backdrop-blur-sm rounded-full justify-center hover:bg-white/20 hover:border-white/50 hover:scale-105 transition-all duration-300 ease-in-out"
					aria-controls="navbar-default" aria-expanded="false">
					<svg width="32" height="20" viewBox="0 0 32 20" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0.169922 2C0.169922 0.895431 0.920147 0 1.8456 0H17.7645C18.69 0 19.4402 0.895431 19.4402 2C19.4402 3.10457 18.69 4 17.7645 4H1.8456C0.920147 4 0.169922 3.10457 0.169922 2Z"
							fill="url(#paint0_linear_612_463)" />
						<path d="M0.169922 10C0.169922 8.89543 0.920147 8 1.8456 8H29.4942C30.4197 8 31.1699 8.89543 31.1699 10C31.1699 11.1046 30.4197 12 29.4942 12H1.8456C0.920148 12 0.169922 11.1046 0.169922 10Z"
							fill="url(#paint1_linear_612_463)" />
						<path d="M12.7375 18C12.7375 16.8954 13.4877 16 14.4132 16H29.4942C30.4197 16 31.1699 16.8954 31.1699 18C31.1699 19.1046 30.4197 20 29.4942 20H14.4132C13.4877 20 12.7375 19.1046 12.7375 18Z"
							fill="url(#paint2_linear_612_463)" />
						<defs>
							<linearGradient id="paint0_linear_612_463" x1="7.95092" y1="7.35998" x2="33.7824" y2="26.4643" gradientUnits="userSpaceOnUse">
								<stop offset="0.037" stop-color="#E72125" />
								<stop offset="1" stop-color="#8E1D1D" />
							</linearGradient>
							<linearGradient id="paint1_linear_612_463" x1="7.95092" y1="7.35998" x2="33.7824" y2="26.4643" gradientUnits="userSpaceOnUse">
								<stop offset="0.037" stop-color="#E72125" />
								<stop offset="1" stop-color="#8E1D1D" />
							</linearGradient>
							<linearGradient id="paint2_linear_612_463" x1="7.95092" y1="7.35998" x2="33.7824" y2="26.4643" gradientUnits="userSpaceOnUse">
								<stop offset="0.037" stop-color="#E72125" />
								<stop offset="1" stop-color="#8E1D1D" />
							</linearGradient>
						</defs>
					</svg>
				</button>

				<!-- Mobile Menu -->
				<div class="test-menu pt-0 w-full fixed right-0 bottom-0 z-[999999] hidden bg-[#00182D]" id="navbar-default">
					<div class="navbar-header py-[18px] border-b border-b-[#FFFFFF33]">
						<div class="container max-w-[1432px] px-[20px] mx-auto w-full">
							<div class="flex flex-wrap justify-between items-center gap-[20px]">
								<div class="site-logo-wrapper scale-75 opacity-0 transition-all duration-700 ease-in-out">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
										<div class="site-logo 2xl:w-[285px] xl:w-[285px] lg:w-[260px] md:w-[200px] sm:w-[200px] w-[200px]">
											<?php
											$site_logo = get_field( 'site_logo', 'option' );
											if ( $site_logo ) :
												?>
												<img src="<?php echo esc_url( $site_logo['url'] ); ?>"
													alt="<?php echo esc_attr( $site_logo['alt'] ); ?>"
													class="h-auto w-full" />
											<?php endif; ?>
										</div>
									</a>
								</div>

								<!-- Close button -->
								<div class="close-btn-wrapper transition-all duration-700 ease-[cubic-bezier(0.68,-0.55,0.27,1.55)] opacity-100 translate-x-0">
									<button type="button" aria-controls="navbar-default" aria-expanded="true"
										aria-label="<?php esc_attr_e( 'Close main navigation', 'careers-page' ); ?>"
										class="close-btn flex items-start gap-[20px] group inline-flex items-center p-2 2xl:w-16 xl:w-16 lg:w-16 md:w-16 sm:w-12 w-12 2xl:h-16 xl:h-16 lg:h-16 md:h-16 sm:h-12 h-12 backdrop-blur-sm rounded-full justify-center transition-all duration-300 ease-in-out bg-white/10 border border-white/30 hover:bg-white/20 hover:border-white/50 hover:scale-105">
										<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
											<path d="M1.7507 1.43189C2.38188 0.800725 3.32225 0.717753 3.85108 1.24657L19.6503 17.0454C20.1791 17.5742 20.0962 18.5146 19.465 19.1458C18.8338 19.7769 17.8934 19.8599 17.3646 19.3311L1.56537 3.53223C1.03654 3.00341 1.11952 2.06306 1.7507 1.43189Z" fill="#E72125"></path>
											<path d="M19.4665 1.43139C20.0977 2.06256 20.1807 3.00291 19.6518 3.53172L3.85262 19.3306C3.3238 19.8594 2.38342 19.7764 1.75224 19.1452C1.12106 18.5141 1.03808 17.5737 1.56691 17.0449L17.3661 1.24607C17.895 0.71725 18.8353 0.800221 19.4665 1.43139Z" fill="#E72125"></path>
										</svg>
									</button>
								</div>
							</div>
						</div>
					</div>

					<!-- Nav menu -->
					<div class="navbar-menu 2xl:pt-[60px] xl:pt-[60px] lg:pt-[50px] md:pt-[40px] sm:pt-[30px] pt-[20px] 2xl:pb-[180px] xl:pb-[180px] lg:pb-[160px] md:pb-[100px] sm:pb-[80px] pb-[50px] border-b border-b-[#FFFFFF33] overflow-y-auto h-[calc(100vh-101px)] max-md:h-[calc(100vh-85px)]">
						<div class="container max-w-[1432px] px-[20px] mx-auto w-full">
							<div class="navbar-menu-wrap flex items-center justify-between 2xl:flex-row xl:flex-row lg:flex-row md:flex-row sm:flex-col flex-col gap-[30px]">
								<?php
								wp_nav_menu(
									array(
										'theme_location' => 'primary_menu',
										'container'      => false,
										'menu_class'     => 'flex flex-col gap-10px 2xl:w-[600px] xl:w-[600px] lg:w-[400px] md:w-[400px] sm:w-full w-full',
										'link_before'    => '<span class="menu-link 2xl:px-[50px] xl:px-[50px] lg:px-[40px] md:px-[30px] sm:px-[20px] px-[20px] py-[10px] 
											2xl:rounded-[20px] xl:rounded-[20px] lg:rounded-[15px] md:rounded-[15px] sm:rounded-[10px] rounded-[10px] 
											border-b border-b-[#E7212580] font-denton font-normal leading-[100%] text-white 
											2xl:text-[60px] xl:text-[60px] lg:text-[50px] md:text-[40px] sm:text-[30px] text-[20px] 
											w-full flex hover:bg-gradient-to-b hover:from-[rgba(142,29,29,0)] hover:to-[#E72125] whitespace-nowrap">',
										'link_after'     => '</span>',
										'fallback_cb'    => false,
										'walker'         => new Careers_Walker_Nav_Menu(),
									)
								);
								?>

								<!-- Right side images -->
								<div class="right-img 2xl:w-[calc(100%-600px)] xl:w-[calc(100%-600px)] lg:w-[calc(100%-400px)] md:w-[calc(100%-400px)] sm:w-full w-full flex items-center justify-center relative">
									<div class="default-img opacity-100 transition-opacity duration-300">
										<img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/images/default.png" width="402" height="440" alt="<?php echo esc_attr__( 'Default image', 'careers-page' ); ?>" />
									</div>

									<?php $home_gif = get_field( 'home_gif', 'option' ); ?>
									<?php if ( ! empty( $home_gif ) ) : ?>
										<div class="home-img opacity-0 transition-opacity duration-300 absolute pointer-events-none">
											<div class="absolute w-full h-full rounded-full blur-[250px] -z-10 safari-blur"></div>
											<img src="<?php echo esc_url( $home_gif['url'] ); ?>"
												alt="<?php echo esc_attr( $home_gif['alt'] ); ?>"
												width="298" height="298" />
										</div>
									<?php endif; ?>

									<?php $jobs_gif = get_field( 'jobs_hover_gif', 'option' ); ?>
									<?php if ( ! empty( $jobs_gif ) ) : ?>
										<div class="jobs-img opacity-0 transition-opacity duration-300 absolute pointer-events-none">
											<div class="absolute w-full h-full rounded-full blur-[250px] -z-10 safari-blur"></div>
											<img src="<?php echo esc_url( $jobs_gif['url'] ); ?>"
												alt="<?php echo esc_attr( $jobs_gif['alt'] ); ?>"
												width="298" height="298" />
										</div>
									<?php endif; ?>

									<?php $lac_gif = get_field( 'lac_hover_gif', 'option' ); ?>
									<?php if ( ! empty( $lac_gif ) ) : ?>
										<div class="LAC-img opacity-0 transition-opacity duration-300 absolute pointer-events-none">
											<div class="absolute w-full h-full rounded-full blur-[250px] -z-10 safari-blur"></div>
											<img src="<?php echo esc_url( $lac_gif['url'] ); ?>"
												alt="<?php echo esc_attr( $lac_gif['alt'] ); ?>"
												width="298" height="298" />
										</div>
									<?php endif; ?>

									<?php $contact_gif = get_field( 'contact_hover_gif', 'option' ); ?>
									<?php if ( ! empty( $contact_gif ) ) : ?>
										<div class="contact-img opacity-0 transition-opacity duration-300 absolute pointer-events-none">
											<div class="absolute w-full h-full rounded-full blur-[250px] -z-10 safari-blur"></div>
											<img src="<?php echo esc_url( $contact_gif['url'] ); ?>"
												alt="<?php echo esc_attr( $contact_gif['alt'] ); ?>"
												width="298" height="298" />
										</div>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div><!-- .navbar-menu -->
				</div><!-- #navbar-default -->
			</div>
		</nav>
	</header>
