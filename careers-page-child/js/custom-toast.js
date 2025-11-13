(function($){
  $(function(){

    $(document).on('wpformsAjaxSubmitSuccess', function(event) {
      
      let formId = null;
      let $form = null;

      // Detect formId from event.target
      if (event && event.target) {
        $form = $(event.target).closest('form.wpforms-form, .wpforms-form');
        if ($form.length) {
          formId = parseInt(
            $form.data('formid') || 
            $form.data('form-id') || 
            $form.attr('data-form-id') || 
            ($form.attr('id') ? $form.attr('id').match(/\d+$/)?.[0] : null),
          10);
        }
      }

      if (!formId) {
        console.warn('Could not determine formId — no toast shown.');
        return;
      }

      console.log('Detected WPForms formId:', formId);

      // Set message based on formId
      let message = (formId === 254)
        ? 'Thank you for subscribing to our newsletter'
        : 'Thanks for Applying to Concatstring!'

      showToast(message);

    });

    function showToast(message) {
      const toast = document.createElement('div');
      toast.className = 'custom-toast';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      toast.innerHTML = `
        <div class="toast-inner">
          <div class="toast-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="100%" height="100%" fill="var(--toastify-icon-color-success)"><path d="M12 0a12 12 0 1012 12A12.014 12.014 0 0012 0zm6.927 8.2l-6.845 9.289a1.011 1.011 0 01-1.43.188l-4.888-3.908a1 1 0 111.25-1.562l4.076 3.261 6.227-8.451a1 1 0 111.61 1.183z"></path></svg></div>
          <div class="toast-msg">${message}</div>
          <button class="toast-close" aria-label="Close toast">
<svg aria-hidden="true" viewBox="0 0 14 16"><path fill-rule="evenodd" d="M7.71 8.23l3.75 3.75-1.48 1.48-3.75-3.75-3.75 3.75L1 11.98l3.75-3.75L1 4.48 2.48 3l3.75 3.75L9.98 3l1.48 1.48-3.75 3.75z"></path></svg>          </button>
        </div>

        <div class="toast-progress-wrapper">  <div class="toast-progress"></div></div>
      `;
      document.body.appendChild(toast);

      requestAnimationFrame(() => toast.classList.add('show'));
      const progress = toast.querySelector('.toast-progress');
      setTimeout(() => {
        if (progress) {
          progress.style.transition = 'width 15s linear';
          progress.style.width = '100%';
        }
      }, 50);

      const hide = () => {
        toast.classList.remove('show');
        toast.classList.add('hide');
      };
      const removeAfter = () => {
        toast.addEventListener('transitionend', function onEnd() {
          if (toast.classList.contains('hide')) {
            toast.removeEventListener('transitionend', onEnd);
            toast.remove();
          }
        });
      };

      const timer = setTimeout(() => {
        hide();
        removeAfter();
      }, 8000);

      const closeBtn = toast.querySelector('.toast-close');
      if (closeBtn) {
        closeBtn.addEventListener('click', function(){
          clearTimeout(timer);
          hide();
          removeAfter();
        });
      }
    }

  });
})(jQuery);




document.addEventListener('DOMContentLoaded', function() {
    let btn = document.getElementById('wpforms-submit-254'); // submit button
    let input = document.getElementById('wpforms-254-field_1'); // email input

    if(btn && input){
        btn.addEventListener('click', function() {
            setTimeout(function(){
                input.value = ''; // clear input
            }, 100); 
        });
    }
});

