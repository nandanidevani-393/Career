jQuery(function($){
    // Completely disable WPForms default scroll
    if ( window.wpforms && wpforms.app && wpforms.app.animateScrollTop ) {
        wpforms.app.animateScrollTop = function() {
            return false; // do nothing
        };
    }
});

jQuery(document).ready(function($) {
    $(document).on('wpformsAjaxSubmitSuccess', function(event, form) {
        // Check if the submitted form is inside .job-application-form
        if ($(form).closest('.job-application-form').length) {
            $('html, body').animate({
                scrollTop: $('.job-application-form').offset().top
            }, 800);
        }
    });
});



(function(){
    var attempts = 0, maxAttempts = 50;
    function doDisable(){
        try {
            if ( window.wpforms && typeof window.wpforms.scrollToError === 'function' ) {
                window.wpforms.scrollToError = function(){ 
                    return false; 
                };
                if (typeof jQuery !== 'undefined') {
                    window.wpforms.animateScrollTop = function(position,duration,complete){
                        try{ if(typeof complete==='function') complete(); }catch(e){}
                        var d = jQuery.Deferred();
                        d.resolve();
                        return d.promise();
                    };
                } else {
                    window.wpforms.animateScrollTop = function() {
                            return {
                                done: function( cb ) {
                                    try {
                                        cb();
                                    } catch ( e ) {}
                                }
                            };
                        };
                }
                return true;
            }
        }catch(e){}
        return false;
    }
    var id = setInterval(function(){
        attempts++;
        if(doDisable() || attempts>=maxAttempts){ clearInterval(id); }
    },100);
    document.addEventListener('wpformsReady', function(){ try{ doDisable(); }catch(e){} }, true);
    document.addEventListener('DOMContentLoaded', function(){ try{ doDisable(); }catch(e){} }, true);
})();

(function ($) {
    $('.job-application-form form').on('submit', function () {
        var $form = $(this);

        setTimeout(function () {
            if ($form.find('.wpforms-error').length) {
                // Scroll only to the job-application-form wrapper
                var targetTop = $form.closest('.job-application-form').offset().top - 250;

                $('html, body').animate({
                    scrollTop: targetTop
                }, 500);
            }
        }, 100);

    });
})(jQuery);
