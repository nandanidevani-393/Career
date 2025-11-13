<?php
/**
 * Job listing in the loop (customized for careers-page).
 *
 * This template controls how each job listing appears in the job loop.
 * It has been customized to include:
 * - Job title, location, experience, education
 * - Job tags
 * - Featured image (responsive placement)
 * - "Read More" link
 *
 * Text domain `careers-page` has been added where translation is required.
 *
 * You can override this template by copying it to:
 * yourtheme/job_manager/content-job_listing.php
 *
 * @see         https://wpjobmanager.com/document/template-overrides/
 * @package     careers_page
 * @category    Template
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$job_id         = get_the_ID();
$job_title      = get_the_title( $job_id );
$location       = get_post_meta( $job_id, '_job_location', true );
$experience     = get_field( 'experience', $job_id );
$education      = get_field( 'educational', $job_id );
$job_image      = get_field( 'job_image', $job_id );
$onsite         = get_field( 'onsite', $job_id );
$read_more_text = get_field( 'read_more_text', $job_id );
$permalink      = get_permalink( $job_id );
?>

<li class="job_listing mb-[20px] sm:mb-[20px] md:mb-[28px] lg:mb-[32px] xl:mb-[36px] 2xl:mb-[36px] list-none sm:mb-6">
    <div class="bg-[#292929] rounded-[14px] flex flex-col xl:flex-row items-start lg:items-center shadow-2xl shadow-[0_8px_24px_rgba(255,255,255,0.05)] sm:py-[20px] sm:pl-[24px] sm:pr-[22px] md:py-[30px] md:pl-[32px] md:pr-[28px] lg:py-[40px] lg:pl-[44px] lg:pr-[40px] xl:py-[48px] xl:pl-[52px] xl:pr-[50px] 2xl:py-[54px] 2xl:pl-[60px] 2xl:pr-[58px] py-[20px] pl-[24px] pr-[22px] gap-[30px] w-full">

        <!-- Left Content -->
        <div class="flex flex-col flex-1 w-full">
            
            <!-- Title wrapped in link -->
            <a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $job_title ); ?>">
                <h3 class="text-[28px] font-denton sm:text-[28px] lg:text-[34px] font-bold leading-[35px] sm:leading-[35px] lg:leading-[40px] xl:leading-[100%] 2xl:leading-[100%] text-white">
                    <?php echo esc_html( $job_title ); ?>
                </h3>
            </a>

            <ul class="font-lato font-bold text-[17px] leading-7 sm:text-[17px] text-[#ffffff] flex flex-wrap gap-x-6 gap-y-2 list-none p-0 m-0 mt-[8px] sm:mt-[8px] md:mt-[12px] lg:mt-[15px] xl:mt-[18px] 2xl:mt-[20px]">
                <?php if ( is_array( $onsite ) && in_array( 'On site', $onsite, true ) ) : ?>
                    <li class="flex items-start gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] xl:gap-[9px] 2xl:gap-[10px]">
                        <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span>
                        <span class="text-[#ffffff]"><?php echo esc_html( implode( ', ', $onsite ) ); ?></span>
                    </li>
                <?php endif; ?>

                <?php if ( ! empty( $location ) ) : ?>
                    <li class="flex items-start gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] xl:gap-[9px] 2xl:gap-[10px]">
                        <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span>
                        <span class="text-[#ffffff]">
                            <?php esc_html_e( 'Location : ', 'careers-page' ); ?>
                            <span class="font-normal"><?php echo esc_html( $location ); ?></span>
                        </span>
                    </li>
                <?php endif; ?>

                <?php if ( ! empty( $experience ) ) : ?>
                    <li class="flex items-start gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] xl:gap-[9px] 2xl:gap-[10px]">
                        <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span>
                        <span class="text-[#ffffff]">
                            <?php esc_html_e( 'Experience : ', 'careers-page' ); ?>
                            <span class="font-normal"><?php echo esc_html( $experience ); ?></span>
                        </span>
                    </li>
                <?php endif; ?>

                <?php if ( ! empty( $education ) ) : ?>
                    <li class="flex items-start gap-[4px] sm:gap-[4px] md:gap-[6px] lg:gap-[8px] xl:gap-[9px] 2xl:gap-[10px]">
                        <span class="bg-gradient-to-r from-[#E72125] to-[#8A1D1D] bg-clip-text text-transparent">●</span>
                        <span class="text-[#ffffff]">
                            <?php esc_html_e( 'Educational : ', 'careers-page' ); ?>
                            <span class="font-normal"><?php echo esc_html( $education ); ?></span>
                        </span>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="h-[1px] bg-[#D9D9D980] mt-[16px] mb-[10px] w-[100%] px-4"></div>

            <!-- <?php
            $job_tags = get_the_terms( $job_id, 'tag' );

            if ( $job_tags && ! is_wp_error( $job_tags ) && ! empty( $job_tags ) && is_array( $job_tags ) ) {
                echo '<div class="flex flex-wrap gap-[10px]">';
                
                foreach ( $job_tags as $job_tag ) {
                    echo '<span class="text-[16px] font-light font-lato text-[#FFFFFF]">#' . esc_html( $job_tag->name ) . '</span>';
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

            <div class="w-full max-w-[275px] h-auto mx-auto overflow-hidden mt-4 xl:hidden">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="job-featured-img w-full h-auto max-w-[300px] sm:max-w-[350px] md:max-w-[400px] lg:max-w-[450px] xl:max-w-[500px] 2xl:max-w-[600px]">
                        <?php
                        $thumb_id = get_post_thumbnail_id( $job_id );
                        $alt_text = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                        if ( empty( $alt_text ) ) {
                            $alt_text = $job_title;
                        }
                        the_post_thumbnail(
                            'medium',
                            array(
                                'class' => 'w-full h-full',
                                'alt'   => esc_attr( $alt_text ),
                            )
                        );
                        ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Read More -->
            <div class="mt-[30px] sm:mt-[30px] md:mt-[30px] lg:mt-[30px] xl:mt-[40px] 2xl:mt-[40px]">
                <a href="<?php echo esc_url( $permalink ); ?>"
                    class="inline-flex items-center gap-2 text-white font-denton font-bold text-[18px] sm:text-[18px] no-underline group hover:text-[#E72125]"
                    aria-label="<?php echo esc_attr( $read_more_text ); ?>">
                    <?php echo esc_html( $read_more_text ); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="20" viewBox="0 0 15 20" fill="none">
                        <path d="M14.8489 10.4392L7.9075 19.617C7.72435 19.8563 7.40933 19.9991 7.06134 19.9991H0.999061C0.289536 20.0284 -0.293615 19.3092 0.160232 18.7314L6.96244 10.0106L0.365361 1.26134C-0.0800613 0.674958 0.507851 -0.025701 1.21152 0.000725499H7.06134C7.40933 0.000725499 7.72435 0.143571 7.9075 0.382838L14.8489 9.56068C15.0504 9.82852 15.0504 10.1713 14.8489 10.4392Z" fill="url(#paint0_linear_2155_4712)" />
                        <defs>
                            <linearGradient id="paint0_linear_2155_4712" x1="0.000158411" y1="9.99993" x2="14.9998" y2="9.99993" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#EA070B" />
                                <stop offset="0.158" stop-color="#DF1418" />
                                <stop offset="1" stop-color="#FF686B" />
                            </linearGradient>
                        </defs>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right Illustration wrapped in link -->
        <a href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $job_title ); ?>" class="hidden xl:block w-full max-w-[275px] h-auto lg:h-auto mx-auto lg:mx-0 overflow-hidden">
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="job-featured-img w-full h-full">
                    <?php
                    $thumb_id = get_post_thumbnail_id( $job_id );
                    $alt_text = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
                    if ( empty( $alt_text ) ) {
                        $alt_text = $job_title;
                    }
                    the_post_thumbnail(
                        'medium',
                        array(
                            'class' => 'w-full h-full',
                            'alt'   => esc_attr( $alt_text ),
                        )
                    );
                    ?>
                </div>
            <?php endif; ?>
        </a>
    </div>
</li>
