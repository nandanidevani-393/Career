<?php
/**
 * Applicant Profile Template
 *
 * Custom template to display and manage job applicant details,
 * including personal information, experience, and application history.
 *
 * This template can be overridden by copying it to:
 * careers_child_page/job_manager/applicant-profile.php
 *
 * @see         https://developer.wordpress.org/themes/basics/template-hierarchy/
 * @package     careers_page
 * @version     1.0.0
 */
?>
<?php get_header(); ?>

<?php
$author = get_user_by( 'slug', get_query_var( 'author_name' ) );

if ( !$author || !in_array( 'candidate', (array) $author->roles ) ) {
    echo '<div class="error bg-[#121212] min-h-screen flex flex-col text-[#ffffff] text-[50px] items-center justify-center px-4 pt-[20px] pb-[23px]">Error: The user is not a candidate.</div>';
    get_footer();
    exit;
}

// Fetch all applications from job_applications meta
$applications = get_user_meta( $author->ID, 'job_applications', true );
if ( !is_array( $applications ) ) {
    $applications = [];
}
?>

<div id="applicant-profile" data-user-id="<?php echo esc_attr( $author->ID ); ?>"
    class="min-h-screen flex flex-col items-center justify-center px-4 pt-[160px] pb-[122px]"
    x-data="applicantProfile( <?php echo esc_attr( $author->ID ); ?> )">

  <h1 class="font-bold font-denton text-center text-white leading-[125%] !2xl:text-[100px] xl:text-[80px] lg:text-[60px] md:text-[40px] sm:text-[36px] text-[36px] font-serif mb-12">
    <?php echo esc_html( 'Applicant Profile', 'careers-page' ); ?>
  </h1>

  <div class="applicantdetails bg-[#292929] w-full max-w-[1270px] rounded-lg text-white pt-[40px] pb-[40px] px-[30px]">
    <div class="flex flex-col lg:flex-row gap-[50px] relative">
      <div class="relative w-fit mx-auto lg:mx-0">
        <?php
        $avatar = get_user_meta( $author->ID, 'linkedin_avatar', true );
        if ( $avatar ) {
            echo '<img src="' . esc_url( $avatar ) . '" alt="Profile Picture" class="w-[290px] h-[290px] rounded-[6px] object-cover" />';
        } else {
            echo get_avatar( $author->ID, 290, '', 'Profile Image', [
                'class' => 'w-[290px] h-[290px] rounded-[6px] object-cover'
            ] );
        }
        ?>
      </div>

      <div class="flex-1">
        <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
          <h2 class="text-[33px] sm:text-[33px] md:text-[33px] lg:text-[34px] xl:text-[34px] 2xl:text-[34px] font-denton font-bold"><?php echo esc_html( $author->display_name ); ?></h2>
          <div class="flex gap-[14px]">
            <button 
              @click="tab = 'ongoing'" 
              :class="tab === 'ongoing' 
                  ? 'bg-[#E72125] text-white border border-[#E72125]' 
                  : 'bg-[#232323] text-white border border-[#E72125]'"
              class="font-denton text-[18px] px-6 py-2 rounded-full transition-all duration-300">
              <?php echo esc_html( 'Ongoing', 'careers-page' ); ?>
            </button>
            <button 
              @click="tab = 'history'; loadHistory( 0 );" 
              :class="tab === 'history' 
                  ? 'bg-[#E72125] text-white border border-[#E72125]' 
                  : 'bg-[#232323] text-white border border-[#E72125]'"
              class="font-denton text-[18px] px-6 py-2 rounded-full transition-all duration-300">
              <?php echo esc_html( 'History', 'careers-page' ); ?>
            </button>
          </div>
        </div>

        <!-- Ongoing Applications -->
        <div x-show="tab === 'ongoing'" x-transition>
          <?php if ( empty( $applications ) ) : ?>
            <p class="text-gray-400"><?php echo esc_html( 'No applications found for this user.' , 'careers-page' ); ?></p>
          <?php else : ?>
            <?php foreach ( $applications as $index => $app ) : 
              if ( !is_array( $app ) ){
                continue;
              }
              if ( empty($app['status']) ) $app['status'] = 'Pending'; 
              $applied_date_raw     = '';
              $applied_date_display = '';

              if ( isset( $app['applied_at'] ) ) {
                  $applied_date_raw     = date( 'Y-m-d', strtotime( $app['applied_at'] ) );
                  $applied_date_display = date( 'd-m-Y', strtotime( $app['applied_at'] ) );
              }

              // Label mapping (custom replacements)
              $label_map = [
                  'Your Latest Resume' => 'Latest Resume',
                  'Are You Currently Serving your Notice Period?' => 'Serving Notice Period?'
              ];
            ?>
              <div class="border-b border-gray-600 pb-8 pt-8 applicant-below-line"
                  x-data="singleApplication( <?php echo esc_js( json_encode( $app ) ); ?>, <?php echo $index; ?> )">
                <div class="flex justify-between items-center mb-4">
                  <h3 class="text-xl font-bold text-white">
                    <?php echo esc_html( 'Application', 'careers-page' ); ?> <?php echo $index+1; ?> 
                  </h3>
                  <!-- Edit / Save Button -->
                  <button 
                    @click="toggleEdit()" 
                    class="px-4 py-2 rounded-full border transition-all duration-300"
                    :class="editMode 
                      ? 'bg-green-600 text-white font-denton border border-green-600' 
                      : 'bg-[#232323] text-white font-denton border border-[#E72125]'">
                    <span x-text="editMode ? 'Save' : 'Edit'"></span>
                  </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ( $app as $label => $value ) : 
                        if ( in_array( $label, ['status','applied_at'] ) ) continue; 

                        $value = maybe_unserialize( $value );

                        // Apply label mapping
                        $display_label = isset($label_map[$label]) ? $label_map[$label] : ucfirst($label);
                    ?>
                      <!-- Hide Notice Period dynamically if Serving Notice = No -->
                      <div class="<?php echo in_array($label, ['Current Salary (Annually)', 'Expected Salary (Annually)']) ? 'applicant-salary-icon' : ''; ?>"
                        x-show="!( '<?php echo esc_js($label); ?>' === 'Notice Period' 
                          && form['Are You Currently Serving your Notice Period?']?.toLowerCase() === 'no' )">
                          <label class="custom-label">
                            <?php echo esc_html( $display_label ); ?>
                          </label>

                          <?php 
                            if ( $label === 'Your Latest Resume' && !empty( $value ) ) : 

                                // Normalize resume URL
                                if ( is_array( $value ) && !empty( $value[0] ) ) {
                                    $resume_url = $value[0];
                                } elseif ( is_numeric( $value ) ) {
                                    $resume_url = wp_get_attachment_url( $value );
                                } else {
                                    $resume_url = $value;
                                }
                          ?>
                            <div class="resume-field max-[425px]:flex max-[425px]:flex-col max-[425px]:gap-[5.5px]">
                              <a href="<?php echo esc_url( $resume_url ); ?>" target="_blank" class="resume-link"><?php echo esc_html( 'Resume', 'careers-page' ); ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="12" viewBox="0 0 20 12" fill="none">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M10 0C16.6009 0 19.8961 5.19737 19.8961 5.19737C19.964 5.30452 20 5.42875 20 5.5556C20 5.68244 19.964 5.80667 19.8961 5.91382C19.8961 5.91382 16.6009 11.1112 10 11.1112C3.39906 11.1112 0.103928 5.91382 0.103928 5.91382C0.0360423 5.80667 0 5.68244 0 5.5556C0 5.42875 0.0360423 5.30452 0.103928 5.19737C0.103928 5.19737 3.39906 0 10 0ZM10 1.33334C7.66932 1.33334 5.77775 3.22491 5.77775 5.5556C5.77775 7.88628 7.66932 9.77785 10 9.77785C12.3307 9.77785 14.2223 7.88628 14.2223 5.5556C14.2223 3.22491 12.3307 1.33334 10 1.33334Z" fill="white"/>
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M8.74558 2.95292C9.13671 2.76386 9.56542 2.66542 9.99984 2.66492C10.4343 2.66441 10.8632 2.76186 11.2548 2.95001C11.6463 3.13815 11.9904 3.41216 12.2615 3.75164C12.5325 4.09112 12.7236 4.48735 12.8204 4.91085C12.9171 5.33434 12.9172 5.77422 12.8205 6.19774C12.7239 6.62127 12.533 7.01755 12.262 7.35712C11.9911 7.69668 11.647 7.97079 11.2555 8.15905C10.864 8.34732 10.4351 8.44489 10.0007 8.44451C9.33145 8.44423 8.68303 8.21173 8.16608 7.78669C7.64912 7.36165 7.29567 6.77041 7.16602 6.11383C7.5765 6.26469 8.02819 6.25896 8.43472 6.09772C8.84124 5.93648 9.17407 5.63106 9.36956 5.23986C9.56505 4.84865 9.60949 4.39912 9.49438 3.97721C9.37926 3.5553 9.11267 3.19063 8.74558 2.95292Z" fill="white"/>
                                </svg>
                              </a>
                              <a href="<?php echo esc_url( $resume_url ); ?>" download class="resume-link"><?php echo esc_html( 'Download', 'careers-page' ); ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="20" viewBox="0 0 25 20" fill="none">
                                  <path fill-rule="evenodd" clip-rule="evenodd" d="M11.6593 17.1577L10.5759 16.0768C10.4989 15.9973 10.4069 15.934 10.3052 15.8905C10.2034 15.8469 10.0941 15.8241 9.98341 15.8233C9.87276 15.8225 9.76306 15.8437 9.66071 15.8858C9.55836 15.9278 9.4654 15.9898 9.38727 16.0682C9.30914 16.1465 9.2474 16.2397 9.20564 16.3421C9.16388 16.4446 9.14295 16.5544 9.14407 16.665C9.14518 16.7757 9.16832 16.885 9.21213 16.9866C9.25595 17.0882 9.31955 17.1801 9.39925 17.2568L11.9059 19.7568C12.0624 19.9128 12.2745 20.0003 12.4955 20C12.7164 19.9997 12.9282 19.9116 13.0843 19.7552L15.5776 17.2552C15.6571 17.1782 15.7205 17.0861 15.764 16.9844C15.8075 16.8827 15.8303 16.7733 15.8311 16.6626C15.8319 16.552 15.8107 16.4423 15.7687 16.3399C15.7266 16.2376 15.6646 16.1446 15.5863 16.0665C15.5079 15.9884 15.4148 15.9266 15.3123 15.8849C15.2098 15.8431 15.1001 15.8222 14.9894 15.8233C14.8788 15.8244 14.7695 15.8475 14.6679 15.8914C14.5663 15.9352 14.4744 15.9988 14.3976 16.0785L13.326 17.1527L13.3209 12.4993C13.3207 12.2783 13.2327 12.0664 13.0763 11.9103C12.9198 11.7541 12.7078 11.6665 12.4868 11.6668C12.2658 11.667 12.0539 11.755 11.8978 11.9114C11.7416 12.0679 11.654 12.2799 11.6543 12.5009L11.6593 17.1577ZM8.70174 18.3335L8.51257 18.1452C8.1207 17.7539 7.90022 17.223 7.8996 16.6692C7.89897 16.1154 8.11825 15.584 8.50924 15.1918C8.75288 14.9476 9.0533 14.7676 9.38358 14.668C9.71387 14.5683 10.0637 14.5522 10.4018 14.621L10.3993 12.5026C10.399 11.9489 10.6186 11.4177 11.0096 11.0257C11.4007 10.6337 11.9314 10.4129 12.4851 10.4118C13.0388 10.4115 13.57 10.6311 13.962 11.0221C14.3541 11.4132 14.5749 11.9439 14.576 12.4976L14.5785 14.6193C15.0177 14.5316 15.4734 14.5875 15.8785 14.7787C16.2835 14.9698 16.6164 15.2861 16.8279 15.6809C17.0394 16.0757 17.1185 16.528 17.0533 16.9711C16.9881 17.4142 16.7822 17.8247 16.466 18.1418L16.2743 18.3335H19.9877C22.7469 18.3335 24.9877 16.0926 24.9877 13.3335C24.9877 9.73342 22.2669 8.72174 20.7619 8.44257C20.801 8.13424 20.821 7.81924 20.821 7.50007C20.821 3.36086 17.4602 0 13.3209 0C9.74759 0 6.75506 2.50419 6.00339 5.85088C4.39049 5.91376 2.86453 6.59853 1.74537 7.76166C0.626203 8.92479 0.00071287 10.476 0 12.0901C0.000883391 13.7458 0.659065 15.3335 1.82992 16.5042C3.00077 17.6749 4.5885 18.3328 6.24422 18.3335H8.70174Z" fill="white"/>
                                </svg>
                              </a>
                            </div>
                          <?php else : ?>
                              <input type="text"
                                    value ="<?php echo esc_attr( $value ); ?>"
                                    x-model="form['<?php echo esc_js($label); ?>']"
                                    :disabled="!editMode"
                                    :class="!editMode ? 'static-field' : 'edit-field'">
                          <?php endif; ?>
                      </div>
                    <?php endforeach; ?>

                    <!-- Application Date -->
                    <div>
                      <label class="custom-label">
                        <?php echo esc_html( 'Application Date', 'careers-page' ); ?>
                      </label>
                      <input type="text"
                            value="<?php echo ! empty( $app['applied_at'] ) ? date( 'd-m-Y', strtotime( $app['applied_at'] ) ) : 'Not Available'; ?>"
                            readonly
                            class="static-field cursor-not-allowed">
                    </div>

                    <!-- Current Status -->
                    <div>
                      <label class="custom-label">
                        <?php echo esc_html( 'Current Status', 'careers-page' ); ?>
                      </label>
                      <select x-model="form.status"
                              :disabled="!editMode"
                              class="custom-select w-full h-[40px] border"
                              :class="!editMode ? 'custom-select' : 'edit-select'">
                        <option value="Pending"><?php echo esc_html( 'Pending', 'careers-page' ); ?></option>
                        <option value="Reviewed"><?php echo esc_html( 'Reviewed', 'careers-page' ); ?></option>
                        <option value="Shortlisted"><?php echo esc_html( 'Shortlisted', 'careers-page' ); ?></option>
                        <option value="Rejected"><?php echo esc_html( 'Rejected', 'careers-page' ); ?></option>
                      </select>
                    </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- History Tab -->
        <div class="history-static-field">
          <div x-show="tab === 'history'" class="space-y-10">
            <!-- Loader -->
            <div x-show="loadingHistory" class="flex justify-center py-6">
              <svg class="animate-spin h-10 w-10 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 00-8 8h4z"></path>
              </svg>
            </div>
            <!-- History Content -->
            <div id="historyContainer" x-ref="historyContainer" x-show="!loadingHistory" class="space-y-6"></div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-[80px] right-5 space-y-3 z-[9999]"></div>

<?php get_footer(); ?>
