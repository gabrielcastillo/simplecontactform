(function( $, document, window ){
  let cform = {

    form_id: '',
    token: '',
    ajaxResponse: '',

    init: function( form_id ) {
      cform.form_id = form_id;
      cform.cacheDom();
      cform.bindEvents();
      cform.render(); //Set the sec nonce input field inside the form
    },

    cacheDom: function() {
      cform.$el         = $('#' + cform.form_id);
      cform.$submitBtn  = cform.$el.find('#submit');
      cform.$gcap       = cform.$el.find('#g-recaptcha-response');
    },

    //Method autoloader
    render: function() {
      cform.$el.append('<div id="ajax-response"></div>');
      cform.fetchNonce();
    },

    bindEvents: function() {
      cform.$submitBtn.on('click', cform.submitForm.bind(this));
    },

    fetchNonce: function() {
      $.ajax({
        url: '/mail/getnonce.php',
        type: "GET",
        dataType: "JSON",
        data: {
          sec_nonce: 'contactform',
        },
        success: function( response ) {
          let html;
          html = '<input id="sec_nonce" name="sec_nonce" type="hidden" value="'+response.data.token+'" />';
          cform.$el.prepend(html);
        },
        error: function( response ) {
          $('#ajax-response').addClass('ajax-response-error').html(response.responseText);
        }
      });
    },

    resetForm: function() {
      // Clear all typical input fields
      cform.$el.find('input[type="text"], input[type="email"], input[type="number"], input[type="radio"], input[type="checkbox"], textarea, select:selected, input[type="radio"]:checked, input[type="checkbox"]:checked').val('');
      // Uncheck all radio buttons and checkboxes
      cform.$el.find('input[type="radio"], input[type="checkbox"]').prop('checked', false);

      // Reset the nonce field
      cform.$el.find('#sec_nonce').val('');

      // Reset the reCAPTCHA
      if (typeof grecaptcha !== 'undefined') {
        grecaptcha.reset();
      }
    },

    /**
     * Redirect function
     *
     * @param  string url url string to be redirected to.
     * @return void     If URL is provieded, redirect to URL,
     *                  else redirect will reload page as default.
     */
    redirect: function( url = null ) {
      if ( url != null ) {
        let redirect = url.toString();
        window.location.href = redirect;
      } else {
        window.location.reload();
      }
    },

    /**
     * Submit form process.
     *
     * @return VOID Clear form and redirect page after for submission
     */
    submitForm: function(e) {
      e.preventDefault();

      let ajaxResponse = $('#ajax-response');
      let nonce = $('#sec_nonce').val(); // Get the nonce value
      // Check if nonce is empty or invalid
      if (!nonce || nonce.length === 0) {
        ajaxResponse.removeClass(); // Remove any previous classes
        ajaxResponse.addClass('ajax-response-error') // Add error class
            .html('Nonce validation failed.'); // Display error message
        return false; // Stop the form submission
      }

      $.ajax({
        url: '/mail/sendmail.php',
        type: "POST",
        data: cform.$el.serialize(),
        success: function( response ) {
          if ( response.data ) {
            if ( response.data.status === false ) {
              let message = '[Error Code: ' + response.data.error_code + ']';
              message += ' ' + response.data.message;
              grecaptcha.reset();
              ajaxResponse.addClass('ajax-response-error').html(message);
            }

            if ( response.data.status === true ) {
              ajaxResponse.addClass('ajax-response-success').html(response.data.message);
              cform.resetForm();
              window.location.href = '/thankyou.html';
              return false;
            }
          }
        },
      });
    },
  }; // End of cform object.

  $(document).ready(function(){
    cform.init('mainform'); //load script before register grecaptfcha click event.
  });
})(jQuery, document, window);


document.addEventListener('DOMContentLoaded', function () {
    const style = document.createElement('style');
    style.type = 'text/css';
    style.textContent = `
        .ajax-response-error {
            background: pink;
            border: 1px solid pink;
            color: red;
            padding: 4px 6px;
            margin: 10px 0;
        }
        .ajax-response-success {
            background: #709f70;
            border: 1px solid #4d874d;
            color: #fff;
            padding: 4px 6px;
            margin: 10px 0;
        }
    `;
    document.head.appendChild(style);
});

