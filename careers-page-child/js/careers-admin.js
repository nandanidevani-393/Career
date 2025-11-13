/* global jQuery */

jQuery(document).ready(function($) {

    function toggleNoticePeriod() {
        var val = $('#notice-status-field').val();
        if (val && val.toLowerCase().trim() === 'no') {
            $('.notice-period-row').hide();
        } else {
            $('.notice-period-row').show();
        }
    }

    // On load
    toggleNoticePeriod();

    // On change/input
    $(document).on('input change', '#notice-status-field', function() {
        toggleNoticePeriod();
    });

});
