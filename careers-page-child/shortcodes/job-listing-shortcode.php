<?php
/**
 * Job Listing Shortcode Template
 *
 * This shortcode displays recent job listings with title, description, location, experience,
 * education, and tags. It also includes a banner and a "View More" button.
 *
 * @package   careers_page
 * @category  Shortcode
 * @author    CS
 */

function job_listing_shortcode() {
    ob_start();

    // ACF Fields
    $section_heading     = get_field( 'careers_page_heading' );
    $section_title       = get_field( 'careers_page_title' );
    $section_description = get_field( 'careers_page_descriptions');
    ?>

    <main>
        <?php 
        $home_bg = get_field( 'home_banner' ); 
        if ( $home_bg ) {
            $bg_url = esc_url( $home_bg['url'] );
        } else {
            $bg_url = '';
        }

        ?>
        <!-- Banner -->
        <section class=" mx-auto my-0 mt-[90px]">
            <div class="relative aspect-[16/9] 
                bg-no-repeat bg-center bg-cover 
                mt-[70px] max-[782px]:!mt-[45px] pt-0 overflow-hidden" 
                style="background-image: url( '<?php echo $bg_url; ?>' );">
                <div class="px-[20px] mx-auto max-[575px]:!pt-[36px] pt-[100px] flex text-center items-center justify-center">
                    <h1 class="text-white font-bold font-denton
                        text-[32px] leading-[40px] top-[80px] left-[20px] w-[90%] 
                        sm:text-[40px] sm:leading-[48px] sm:top-[100px] sm:left-[30px]
                        md:text-[50px] md:leading-[60px] md:top-[130px] md:left-[60px]
                        lg:text-[64px] lg:leading-[75px] lg:top-[180px] lg:left-[100px]
                        xl:text-[76px] xl:leading-[90px] xl:top-[240px] xl:left-[180px]
                        2xl:text-[100px] 2xl:leading-[122px] 2xl:top-[300px] 2xl:left-[260px]
                        max-w-[652.92px]">
                        <?php echo esc_html( $section_heading ); ?>
                    </h1>
                </div>
            </div>  
        </section>

        <!-- Job Listings Section -->
        <section class="mt-[40px] sm:mt-[40px] md:mt-[40px] lg:mt-[80px] xl:mt-[100px] 2xl:mt-[100px] mb-[60px] sm:mb-[60px] md:mb-[80px] lg:mb-[100px] xl:mb-[120px] 2xl:mb-[120px] text-white">
            <div class="max-w-[1400px] px-[20px] mx-auto">
                <?php if ( $section_title ) : ?>
                    <h2 class="text-[40px] max-w-[1200px] mx-auto sm:text-[56px] md:text-[72px] lg:text-[88px] xl:text-[100px] font-bold leading-[120%] lg:leading-[100px] xl:leading-[110px] 2xl:leading-[122px] mb-4 text-center font-denton">
                        <?php echo esc_html( $section_title ); ?>
                    </h2>
                <?php endif; ?>

                <?php if ( $section_description ) : ?>
                    <p class="text-[18px] sm:text-[22px] md:text-[26px] lg:text-[28px] xl:text-[30px] 2xl:text-[30px] lg:leading-[50px] xl:leading-[50px] 2xl:leading-[50px] text-[#FFFFFF] font-normal w-full mx-auto mb-[60px] text-center font-lato">
                        <?php echo nl2br( esc_html( $section_description ) ); ?>
                    </p>
                <?php endif; ?>
                    
                <!-- Job Listings -->
                <div id="job-listings-container" class="grid grid-cols-1 gap-[20px] sm:gap-[24px] md:gap-[32px] lg:gap-[36px] xl:gap-[40px] 2xl:gap-[40px]">
                    <?php
                    $paged         = 1;
                    $jobs_per_page = 4;
                    $args          = [
                        'post_type'      => 'job_listing',
                        'posts_per_page' => $jobs_per_page,
                        'paged'          => $paged,
                        'post_status'    => 'publish',
                    ];
                    $job_query = new WP_Query( $args );

                    if ( $job_query->have_posts() ) :
                        while ( $job_query->have_posts() ) : $job_query->the_post();
                            $job_id         = get_the_ID();
                            $title          = get_the_title( $job_id );
                            $location       = get_post_meta( $job_id, '_job_location', true );
                            $experience     = get_field( 'experience', $job_id );
                            $education      = get_field( 'educational', $job_id );
                            $onsite         = get_field( 'onsite', $job_id );
                            $read_more_text = get_field( 'read_more_text', $job_id );
                            $permalink      = get_permalink( $job_id );
                            ?>
                            <!-- Job Card -->
                            <div class="bg-[#292929] rounded-[14px] flex flex-col md:flex-row items-start lg:items-center shadow-lg !pl-[30px] !pr-[35px] !pt-[40px] !pb-[40px] sm:!pl-[30px] sm:!pr-[35px] sm:!pt-[40px] sm:!pb-[40px] md:!pl-[40px] md:!pr-[50px] md:!pt-[50px] md:!pb-[50px] lg:!pl-[55px] lg:!pr-[65px] lg:!pt-[65px] lg:!pb-[65px] xl:!pl-[70px] xl:!pr-[80px] xl:!pt-[75px] xl:!pb-[75px] 2xl:!pl-[80px] 2xl:!pr-[90px] 2xl:!pt-[80px] 2xl:!pb-[80px] gap-[96px] w-full">
                                <div class="flex flex-col flex-1 w-full">
                                    <div>
                                        <!-- Wrap Title in link -->
                                        <a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
                                            <h3 class="text-[28px] font-denton sm:text-[28px] lg:text-[34px] font-bold leading-[35px] lg:leading-[80%] xl:leading-[100%] 2xl:leading-[100%] text-white">
                                                <?php echo esc_html( $title ); ?>
                                            </h3>
                                        </a>

                                        <ul class=" font-lato font-bold text-[17px] leading-7  sm:text-[17px] text-[#ffffff] flex flex-wrap gap-x-[10px] sm:gap-x-[10px] md:gap-x-[15px] lg:gap-x-[20px] xl:gap-x-[25px] 2xl:gap-x-[30px] list-none p-0 m-0 mt-[10px] sm:mt-[10px] md:mt-[15px] lg:mt-[20px] xl:mt-[25px] 2xl:mt-[30px]">
                                            <!-- Existing list items here -->
                                            <?php if ( is_array( $onsite ) && in_array( 'On site', $onsite ) ) : ?>
                                                <li class="flex items-start text-red-500 gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] lg:gap-[9px] lg:gap-[10px]">
                                                    <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span> 
                                                    <span class="text-[#ffffff]"><?php echo esc_html( implode( ', ', $onsite ) ); ?></span>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ( $location ) : ?>
                                                <li class="flex items-start text-red-500 gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] lg:gap-[9px] lg:gap-[10px]">
                                                    <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span> 
                                                    <span class="text-[#ffffff]">
                                                        <?php echo esc_html__( 'Location : ', 'careers-page' ); ?>
                                                        <span class="font-normal"><?php echo esc_html( $location ); ?></span>
                                                    </span>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ( $experience ) : ?>
                                                <li class="flex items-start text-red-500 gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] lg:gap-[9px] lg:gap-[10px]">
                                                    <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span> 
                                                    <span class="text-[#ffffff]">
                                                        <?php echo esc_html__( 'Experience : ', 'careers-page' ); ?>
                                                        <span class="font-normal"><?php echo esc_html( $experience ); ?></span>
                                                    </span>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ( $education ) : ?>
                                                <li class="flex items-start text-red-500 gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] lg:gap-[9px] lg:gap-[10px]">
                                                    <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span> 
                                                    <span class="text-[#ffffff]">
                                                        <?php echo esc_html__( 'Educational : ', 'careers-page' ); ?>
                                                        <span class="font-normal"><?php echo esc_html( $education ); ?></span>
                                                    </span>
                                                </li>
                                            <?php endif; ?>
                                        </ul>

                                        <div class="h-[1px] bg-[#D9D9D980] mt-[16px] mb-[10px] w-full px-4"></div>

                                        <!-- <?php
                                        $tags = get_the_terms( $job_id, 'tag' );
                                        if ( $tags && ! is_wp_error( $tags ) ) {
                                            echo '<div class="flex flex-wrap gap-[10px]">';
                                            foreach ( $tags as $tag ) {
                                                echo '<span class="text-[16px] font-light font-lato text-[#FFFFFF]">#' . esc_html( $tag->name ) . '</span>';
                                            }
                                            echo '</div>';
                                        }
                                        ?> -->

                                        <?php 
                                        $short_description = get_field('short_description', $job_id); 
                                        if ( $short_description ) {
                                            echo '<div class="mt-[10px] text-[16px] font-light font-lato text-[#FFFFFF]">';
                                            echo wpautop( $short_description );
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>

                                    <!-- Mobile-only image wrapped in link -->
                                    <a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" class="w-full max-w-[275px] h-auto mx-auto overflow-hidden mt-4 md:hidden">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <div class="job-featured-img mt-[15px] w-full h-auto max-w-[300px] sm:max-w-[350px] md:max-w-[400px] lg:max-w-[450px] xl:max-w-[500px] 2xl:max-w-[600px]">
                                                <?php
                                                $thumb_id = get_post_thumbnail_id( $job_id );
                                                $alt_text = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                                                if ( ! $alt_text ) {
                                                    $alt_text = $title;
                                                }
                                                the_post_thumbnail( 'medium', [
                                                    'class' => 'w-full h-full',
                                                    'alt'   => esc_attr( $alt_text ),
                                                ] );
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                    </a>

                                    <div class="mt-[40px] sm:mt-[40px] md:mt-[40px] lg:mt-[40px] xl:mt-[60px] 2xl:mt-[60px]">
                                        <a href="<?php echo esc_url( $permalink ); ?>"
                                        class="inline-flex items-center gap-2 text-white font-denton font-bold text-[18px] sm:text-[18px] no-underline group hover:text-[#E72125]"
                                        aria-label="<?php echo esc_attr( $read_more_text ); ?>">
                                            <?php echo esc_html( $read_more_text ); ?>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="15" height="20" viewBox="0 0 15 20" fill="none">
                                                <path d="M14.8489 10.4392L7.9075 19.617C7.72435 19.8563 7.40933 19.9991 7.06134 19.9991H0.999061C0.289536 20.0284 -0.293615 19.3092 0.160232 18.7314L6.96244 10.0106L0.365361 1.26134C-0.0800613 0.674958 0.507851 -0.025701 1.21152 0.000725499H7.06134C7.40933 0.000725499 7.72435 0.143571 7.9075 0.382838L14.8489 9.56068C15.0504 9.82852 15.0504 10.1713 14.8489 10.4392Z"
                                                    fill="url(#paint0_linear_2155_4712)" />
                                                <defs>
                                                    <linearGradient id="paint0_linear_2155_4712" x1="0.000158411" y1="9.99993" x2="14.9998"
                                                                    y2="9.99993" gradientUnits="userSpaceOnUse">
                                                        <stop stop-color="#EA070B"/>
                                                        <stop offset="0.158" stop-color="#DF1418"/>
                                                        <stop offset="1" stop-color="#FF686B"/>
                                                    </linearGradient>
                                                </defs>
                                            </svg>
                                        </a>
                                    </div>

                                </div>

                                <!-- Desktop-only image wrapped in link -->
                                <a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" class="hidden md:block w-full max-w-[275px] h-auto lg:h-auto mx-auto lg:mx-0 overflow-hidden">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <div class="job-featured-img w-full max-w-[290px] h-full">
                                            <?php
                                            $thumb_id = get_post_thumbnail_id( $job_id );
                                            $alt_text = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                                            if ( ! $alt_text ) {
                                                $alt_text = $title;
                                            }
                                            the_post_thumbnail( 'medium', [
                                                'class' => 'w-full h-full',
                                                'alt'   => esc_attr( $alt_text ),
                                            ] );
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            </div>
                        <?php endwhile; wp_reset_postdata(); ?>
                    <?php else : ?>
                        <div class="bg-[#1f1f1f] text-white text-center py-10 px-6 mb-[50px] rounded-xl shadow-md w-full">
                            <p class="text-center text-xl font-lato text-gray-300 ">
                                <?php echo nl2br( esc_html__( "No Openings Today, But the Door’s Always Open!\nWe don’t have any job openings right now, but we’re always excited to meet talented people. Keep an eye out—your perfect role might be coming soon!", 'careers-page' ) ); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php 
                // Show button only if more than 4 jobs exist
                $total_jobs = wp_count_posts('job_listing')->publish ?? 0;
                if ( $total_jobs > 2 ) : ?>
                <div class="flex justify-center">
                    <a href="/jobs" class="inline-block group button inline-block group button text-center font-denton text-[18px] font-bold  mt-[40px] sm:mt-[40px] md:mt-[40px] lg:mt-[60px] xl:mt-[60px] 2xl:mt-[60px] flex justify-center gap-4">
                        <div class="btn-primary-outline">
                            <div class="btn-primary">
                                <?php echo esc_html( get_field( 'careers_button_text' ) ); ?>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php
    return ob_get_clean();
}
add_shortcode( 'job_listing', 'job_listing_shortcode' );

