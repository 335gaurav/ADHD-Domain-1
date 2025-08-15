
jQuery(document).ready(function() {
  function showToast(message, alert_class) {
    var toastContainer = document.getElementById('toast-container');
    var toast = document.createElement('div');
    toast.className = 'toast '+alert_class;
    toast.textContent = message;
  
    toastContainer.appendChild(toast);
    toast.classList.add('show');
  
    setTimeout(function() {
      toastContainer.removeChild(toast);
    }, 5000);
  }
  jQuery(document).on('click', 'td.resend_payment_request a', function(event){
    event.stopPropagation();
    event.preventDefault();
    // jQuery('td .model-container').remove();
    self = jQuery(this);
    if( !self ){
      return;
    }
    var buttonRect = this.getBoundingClientRect();
    let $modelContainer = jQuery('.resend-payment-notification');
    if( !modelContainer ){
      return;
    }

    let email = self.data('email');
    self.after($modelContainer.html());
    jQuery(this).parents('td').find('.model-container').css({
      'position' : 'absolute',
      'bottom'  : '80px',
      'z-index' : '2'
    });
    self.next().find('textarea').val(email);
    self.next().find('#resend-btn').data( 'id', self.data('id') );
    self.next().find('#resend-btn').data( 'action', self.data('action') );
  });

  jQuery(document).on('click', '#resend-btn', function() {
    let self = jQuery(this);
    let enteredText = self.parent().find('textarea').val();
    let entry_id = jQuery(this).data('id');
    let data_action = jQuery(this).data('action');
    console.log(data_action);
    console.log(enteredText+ "   "+ entry_id);
    if(enteredText.trim() == ""){
      showToast('Field should not be empty', 'danger');
      return;
    }
    var data =  {
      action    : data_action,
      _e_id     : entry_id,
      alt_email : enteredText
    };
    jQuery.ajax({
      type : 'POST',
      url : ajax_call.ajaxurl,
      data : data,
      success: function(response){
        result = JSON.parse(response);
        if(result.status.code) {
          jQuery('td .model-container').remove();
          jQuery('.resend_payment_request').find('a[data-id="'+entry_id+'"]').data('email', enteredText );
          jQuery('.wa-modal-overlay').hide();
          showToast(result.status.message, 'success');
        }else{
          jQuery('.wa-modal-overlay').hide();
          showToast(result.status.message, 'danger');
        }
      }
    });
  });

  jQuery(document).on('click', 'td.booking_status a', function(event){
    event.stopPropagation();
    event.preventDefault();
    var self = jQuery(this);
    if( !self ){
      return;
    }
    self.hide();
    self.next().show();
    var e_id = self.data('id');
    var b_s = self.data('status');
    var d_action = self.data('action');
    var data =  {
      action    : d_action,
      _e_id     : e_id,
      _b_status : b_s,
    };
    jQuery.ajax({
      type : 'POST',
      url : ajax_call.ajaxurl,
      data : data,
      success: function(response){
          setTimeout( 
            function(){
              const result = JSON.parse(response);
              self.next().hide();
              self.show();
              self.show();
              if(result.r){
                text = result.b_text;
                showToast(result.message, "success");
                button = self.find('button'); 
                button.text(result.b_text);
                if( button.hasClass('booked') ){
                  button.removeClass('booked');
                  button.addClass('not-booked');
                }else{
                  button.removeClass('not-booked');
                  button.addClass('booked');
                }
              }else {
                showToast(result.message, 'danger');
              }
            }, 
            2000
          );
      }
    });
  });

  // jQuery('.cs-refund-button').on('click', function(e){
  //   e.preventDefault();
  //   var self = jQuery(this);
  //   // self.hide();
  //   // var entry_id = self.data('id');
  //   var entry_id = jQuery('.refund-reference input').val();
  //   let d_action = jQuery('.wa-referral-type input').val()+'get_payment_entry_details';
  //   jQuery.ajax({
  //     type : 'POST',
  //     url : ajax_call.ajaxurl,
  //     data : { 
  //       action : d_action, 
  //       entry_id : entry_id
  //     },
  //     success: function(response){
  //       var result = JSON.parse(response);
  //       if( !result.status.code ){
  //         self.next().hide();
  //         invalidSubmission( result.status.message,);
  //         return;
  //       }

  //       jQuery.ajax({
  //         type : 'POST',
  //         url  : ajax_call.ajaxurl,
  //         data : result.body,
  //         success: function(result){
  //           self.next().hide();
  //           if( !result.success ){
  //             invalidSubmission( result.data.message,);
  //             return;
  //           }
  //           // Show refunded message here
  //           // self.parent().html("Refunded");
  //           jQuery('#gform_submit_button_46').trigger('click');
  //         },
  //         error: function(response){
  //           alert('Something went wrong with your network so please refresh your page and try again.');
  //           self.next().hide();
  //         }
  //       });
  //     },
  //     error: function(response){
  //       alert('Something went wrong with your network so please refresh your page and try again.');
  //       self.next().hide();
  //     }
  //   });
  // });

  var invalidSubmission = function(message){
    jQuery.ajax({
      type : 'POST',
      url : ajax_call.ajaxurl,
      data : { 
        action : 'update_validation_message', 
        message  : message
      },
      success: function(response){
        result =  JSON.parse(response);
        if(result){
          jQuery('.cs-refund-validation input').val(result.status.message);
          setTimeout(() => {
            jQuery('#gform_submit_button_46').trigger('click');
          }, 500);
        }

      }
    });
  } 




  var $editIcon = jQuery('.add-patient-notes');
  $editIcon.on('click', function(event) {
    event.stopPropagation();
    jQuery('td .model-container').remove();
    let self = jQuery(this);
    if( !self ){
      return;
    }
    let $modelContainer = jQuery('.notes-modal');
    if( !modelContainer ){
      return;
    }
    self.parent().after($modelContainer.html());
    self.parent().next().find('textarea').val(self.data('description'));
    self.parent().next().find('#submitButton').attr( 'data-id', self.data('entry-id') );
  });

  jQuery(document).on('click', '#submitButton', function() {
    let self = jQuery(this);
    let enteredText = self.parent().find('textarea').val();
    let entry_id = jQuery(this).data('id');
    jQuery.ajax({
      type : 'POST',
      url : ajax_call.ajaxurl,
      data : { 
        action : 'add_patient_notes', 
        entry_id : entry_id,
        content  : enteredText
      },
      success: function(response){
        result =  JSON.parse(response);
        if(result.status.code){
          showToast('Notes Updated', 'success');
        }
        jQuery('.add-patient-notes[data-id="'+entry_id+'"]').data( 'description', enteredText );
        if(enteredText === ""){
          enteredText = "Add Notes Here.";
        }
        jQuery('.add-patient-notes[data-id="'+entry_id+'"]').next().text(enteredText);
        jQuery('td .model-container').remove();
      }
    });
  });

  jQuery(document).on('click', '.close-btn', function(event) {
    event.stopPropagation();
    jQuery('#modelContainer').remove();
    enableButton(jQuery(this).parents('td').find('a'));
  });

  jQuery(document).on('click', 'a.notify-patient', function(event){
    event.preventDefault();
    let self = jQuery(this);
    let entry_id = jQuery(this).data('id');
    let force    = jQuery(this).data('force');
    self.hide();
    // if(force = 1){
    //   confirm()
    // }

    self.next().show();
    var data =  {
      action    : 'notify_the_patient',
      _p_id     : entry_id,
      force     : force
    };
    jQuery.ajax({
      type : 'GET',
      url : ajax_call.ajaxurl,
      data : data,
      success: function(response){
        result = JSON.parse(response);
        self.show();
        self.next().hide();
        if(result.status.code) {
          showToast(result.status.message, 'success');
        }else{
          showToast(result.status.message, 'danger');
        }
      }
    });
  })

  jQuery(document).ready(function ($) {
    $('ul.tiles.space-tile li').on('click', function (e) {
      e.preventDefault();
      let d_index = jQuery(this).data('index');

        // Scroll to the target element
        $('html, body').animate({
            'scrollTop': parseInt($(".wa-help-" + d_index).offset().top - 320)
        }, 2000, 'swing');
    });
  });

  jQuery(document).on('click', 'p.wa-patient-name', function() {
    closeModal();

    parent = jQuery(this).parents('td');
    e_id = jQuery(this).parents('tr').data('id');
    action = jQuery(this).parents('tr').data('action');

    var buttonRect = this.getBoundingClientRect();  

    jQuery.ajax({
      type : 'POST',
      url : ajax_call.ajaxurl,
      data : { 
        action: action,
        entry: e_id 
      },
      success: function(response){
        result = JSON.parse(response);
        jQuery('.wa-modal-overlay').html('');
        parent.find('.wa-modal-overlay').html(result.body.html);
        var modalContent = parent.find('.wa-modal-content');
        // modalContent.css({
        //   'top': buttonRect.top + 'px',
        //   'left': buttonRect.right + 10 + 'px'
        // });
        
        parent.find('.wa-modal-overlay').css('display', 'block');
        // jQuery('html, body').animate({
        //   scrollTop: jQuery(".wa-modal-content").offset().top - 230
        // }, 2000);
        // jQuery('.wa-referrals-table').animate({
        //   scrollTop: jQuery(".wa-modal-content").offset().top + 300
        // }, 2000);
          // jQuery('div.wa-referrals-table').animate({
          //     scrollTop: jQuery(".wa-modal-content").position().top + jQuery('div.wa-referrals-table').position().top - jQuery('div.wa-referrals-table').scrollTop()},
          //     'slow');
      }
    });
  });
  jQuery(document).on('click', '.wa-modal-overlay', function(event) {
      closeModal();
  });

  function closeModal() {
    jQuery('.wa-modal-overlay').css('display', 'none');
    jQuery('.wa-modal-overlay').off('click');
  }

  var enableButton = function(selector){
    jQuery(selector).attr('disabled', false);
  }
  var disableButton = function(selector){
    selector.attr('disabled', true);
  }


  jQuery(document).on('click', '.wa-modal-content, .stripe-repayment-container', function(event){
    event.stopPropagation();
  })
  
  jQuery(document).on('click', '.wa-modal-cross', function(){
    closeModal();
  });
  gotoBack = function(){
    if (window.history.length > 1) {
      // There is at least one page to go back to
      window.history.back();
    }
  } 
  
  var showAlert = true;
  jQuery(document).on('click', '#cs-reassign-btn', function (event) {

    if(!showAlert){
      return;
    }
    event.preventDefault();
    var formData = jQuery('#reassignee_form').serializeArray();
    function getValueByName(array, name) {
      var result = array.find(function (obj) {
        return obj.name === name;
      });  
      return result ? result.value : null;
    }
    var reassignToDrValue = getValueByName(formData, "reassign_to_dr");    
    console.log(reassignToDrValue);
    var pName = jQuery('#cs-reassign-btn').data('pname');
    var previousDr = jQuery(this).data('previous-dr');
    if(reassignToDrValue){
      swal("You are about to reassign "+ pName +" from "+ previousDr +" to "+ reassignToDrValue, {
        dangerMode: true,
        buttons: true,
      }).then((confirmed) => {
        if (confirmed) {
          showAlert = false;
          jQuery('#cs-reassign-btn').trigger('click');
        }
      });
    }
  });


  // jQuery(document).ready(function(){
  //   const urlParams = new URLSearchParams(window.location.search);  
  //   if(window.location.search === ''){
  //     return;
  //   }    
  //   confirmation_message = jQuery('.wa-confirmation-message').val();
  //   var hash = jQuery('.wa-confirmation-message').data('hash');
  //   var regex = /\/referral-action\//;
  //   if (regex.test(window.location.pathname) && !urlParams.has('is_confirmed') && confirmation_message !== '' ) {
  //     swal({
  //       title: confirmation_message,
  //       icon: "info",
  //       type: "warning",
  //       buttons: ['Cancel', 'Confirm'],
  //     }).then((willConfirm) => {
  //       if (willConfirm) {
  //         var currentURL = window.location.href;
  //         var newURL = currentURL +'&is_confirmed=1&s_hash='+hash;
  //         window.location.href = newURL;
  //       } else {
  //         swal("The acceptance of this referral, has been cancelled", {
  //           icon: "error",
  //           buttons: false
  //         });
  //       }
  //     });
  //   }
  // });


  //resend password js
  jQuery(document).ready(function(){
    jQuery(document).on('click', 'td.resend_password a', function(e){
      e.preventDefault();

      var self = jQuery(this);
      if( !self ){
        return;
      }
      self.hide();
      self.next().show(); 
 
      var email = self.data('email');
      jQuery.ajax({
        type : 'POST',
        url : ajax_call.ajaxurl,
        data : {
          action : 'resend_password_mail',
          email : email,
        },
        success: function(response){ 
          self.show();
          self.next().hide(); 
          var result = JSON.parse(response);
          if(result.code){
            showToast(result.message, 'success');
          }else{
            showToast(result.message, 'danger');
          }
        }
      })
    })
  })
   // confirmation modal for bulk rejection
  jQuery('#bulk-action-confirm-btn').prop('disabled', true).addClass('disableRejectButton');
  jQuery('#bulk-action-dropdown').change(function() {
    if (jQuery(this).val() == 'reject') {
      jQuery('#bulk-action-confirm-btn').prop('disabled', false).removeClass('disableRejectButton');
    } else {
      jQuery('#bulk-action-confirm-btn').prop('disabled', true).addClass('disableRejectButton');
    }
  });
  jQuery('#bulk-action-confirm-btn').click(function(event) {
    event.preventDefault();
    swal({
      title: "Please confirm that you want to reject the selected entries.",
      icon: "info",
      buttons: {
        confirm: {
          text: "Yes",
          value: true,
          visible: true,
          className: "",
          closeModal: true
        },
        cancel: {
          text: "No",
          value: false,
          visible: true,
          className: "",
          closeModal: true,
        },
      }
    }).then((willConfirm) => {
      if (willConfirm) {
        swal("Bulk rejection has been successfull.", {
          icon: "success",
          buttons: false
        });
        jQuery('form#bulk-rejection-form input.cs-bulk-popup').click();
      } else {
        swal("Bulk rejection has been cancelled", {
          icon: "error",
          buttons: false
        });
      }
    });
  });

  // confirmation modal for logs entries delete
  jQuery('#bulk-delete-confirm-btn').prop('disabled', true).addClass('disableRejectButton');
  jQuery('#bulk-delete-dropdown').change(function() {
    if (jQuery(this).val() == 'delete') {
      jQuery('#bulk-delete-confirm-btn').prop('disabled', false).removeClass('disableRejectButton');
    } else {
      jQuery('#bulk-delete-confirm-btn').prop('disabled', true).addClass('disableRejectButton');
    }
  });

  jQuery('#bulk-delete-confirm-btn').click(function(event) {
    event.preventDefault();
    swal({
      title: "Please confirm that you want to delete the selected entries.",
      icon: "info",
      buttons: {
        confirm: {
          text: "Yes",
          value: true,
          visible: true,
          className: "",
          closeModal: true
        },
        cancel: {
          text: "No",
          value: false,
          visible: true,
          className: "",
          closeModal: true,
        },
      }
    }).then((willConfirm) => {
      if (willConfirm) {
        swal("Bulk deletion has been successfull.", {
          icon: "success",
          buttons: false
        });
        jQuery('form#bulk-deletion-form input.delete-action-btn').click();
      } else {
        swal("Bulk deletion has been cancelled", {
          icon: "error",
          buttons: false
        });
      }
    });
  });

  jQuery(document).on('change', '.patient-dob input', function () {
    const [day, month, year] = jQuery(this).val().split('/').map(Number);
    const dob = new Date(year, month - 1, day);
    const today = new Date();

    let age = today.getFullYear() - dob.getFullYear();
    const monthDiff = today.getMonth() - dob.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
      age--;
    }

    const isChild = age < 15;
    const $doctorSelect = jQuery('.wa-doctors select.large.gfield_select');
    const $doctorLabel = jQuery('.wa-doctors .gfield_label.gform-field-label');

    const allDoctors = ajax_call.adhd_doctors['all'] || [];
    const childDoctors = new Set(ajax_call.adhd_doctors['child'] || []);
    const disabledDoctors = new Set(ajax_call.adhd_doctors['disabled'] || []);

    const doctorList = isChild ? [...childDoctors] : allDoctors;

    let activeChildDoctors = [];

    const optionsHtml = ['<option value="">Select</option>'];

    doctorList.forEach((doctor) => {
      const isDisabled = disabledDoctors.has(doctor);
      const isChildDoctor = childDoctors.has(doctor);

      // Add to dropdown if child or doctor is not in child list (for adult case)
      if (isChild || !isChildDoctor) {
        optionsHtml.push(
          `<option value="${doctor}"${isDisabled ? ' disabled' : ''}>${doctor}</option>`
        );
      }

      if (isChild && !isDisabled && isChildDoctor) {
        activeChildDoctors.push(doctor);
      }
    });

    $doctorSelect.html(optionsHtml.join(''));

    // Show/hide telehealth field based on age
    jQuery('.wa-telehealth').toggle(!isChild);

    $doctorLabel.contents().filter(function () {
      return this.nodeType === 3;
    }).first().replaceWith(
      isChild && activeChildDoctors.length === 1
        ? 'Your referral is directed to '
        : 'Select the doctor your referral is directed to '
    );

    // Auto-select if only one active child doctor
    if (isChild && activeChildDoctors.length === 1) {
      $doctorSelect.val(activeChildDoctors[0]);
    }
  });

  jQuery(document).on('change', '#input_3_25 input[type="radio"]', function(){
    if(jQuery(this).val() === 'Yes'){
      window.location.href = ajax_call.homeUrl + '/referral-extension-form/';
    }
  });

  // Validating the bsb field on onboard form to add 6 numbers only
  jQuery('input[name="_bsb"]').on('input', function() {
    this.value = this.value.replace(/\D/g, '').substring(0, 6);
  });

  ///////////////////////// Onboard form signature field js ////////////////////////
  (function() {
    const canvas = document.getElementById('signature-pad');
    if (!canvas) return; // Safety check if canvas not found

    const ctx = canvas.getContext('2d');
    let drawing = false;
    let isCanvasModified = false;

    function resizeCanvas() {
      canvas.width = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();

    canvas.addEventListener('mousedown', (e) => {
      drawing = true;
      ctx.beginPath();
      ctx.moveTo(e.offsetX, e.offsetY);
    });

    canvas.addEventListener('mousemove', (e) => {
      if (drawing) {
        ctx.lineTo(e.offsetX, e.offsetY);
        ctx.stroke();
        isCanvasModified = true;
      }
    });

    canvas.addEventListener('mouseup', () => {
      drawing = false;
    });

    function clearSignature() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      const signatureInput = document.querySelector('[name="sample_signature"]');
      if (signatureInput) signatureInput.value = '';
      isCanvasModified = false;
    }

    // Expose clear function globally if needed:
    window.clearSignature = clearSignature;

    const form = canvas.closest('form');
    if (form) {
      form.addEventListener('submit', function (e) {
        function isCanvasBlank(canvas) {
          const blank = document.createElement('canvas');
          blank.width = canvas.width;
          blank.height = canvas.height;
          return canvas.toDataURL() === blank.toDataURL();
        }

        if (isCanvasBlank(canvas)) {
          e.preventDefault();
          alert('Canvas is blank. Please draw something.');
          return;
        }

        if (isCanvasModified) {
          const signatureInput = document.querySelector('[name="sample_signature"]');
          if (signatureInput) {
            signatureInput.value = canvas.toDataURL();
          }
        }
      });
    }

    window.addEventListener('load', () => {
      const signatureInput = document.querySelector('[name="sample_signature"]');
      if (signatureInput && signatureInput.value) {
        const img = new Image();
        img.src = signatureInput.value;
        img.onload = () => {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          ctx.drawImage(img, 0, 0);
          isCanvasModified = true;
        };
      }
    });
  })();

  function pDetailsCloseModal() {
    jQuery('.wa-modal-overlay').css('display', 'none');
    jQuery('.wa-payment-status').off('click');
  }

  // This will work on clicking on payment status ( PAID ) in reconciliation report 
  jQuery(document).on('click', 'p.wa-payment-status', function() {
    jQuery(this).css('cursor', 'pointer');
    pDetailsCloseModal();
    var parent = jQuery(this).parents('td');
    var paymentDetails = jQuery(this).data('id');
    var paymentAction = jQuery(this).data('action');

    var buttonRect = this.getBoundingClientRect();

    jQuery.ajax({
      type: 'POST',
      url: ajax_call.ajaxurl,
      data: {
        action : paymentAction,
        paymentDetails: paymentDetails
      },
      success: function(response){
        var result = JSON.parse(response);
        jQuery('.wa-modal-overlay').html('');
        parent.find('.wa-modal-overlay').html(result.body.html);
        var modalContent = parent.find('.wa-modal-content');

        parent.find('.wa-modal-overlay').css('display', 'block');
      }
    })
  });

  // This will work on clicking on stripe payment button in reconciliation report 
  jQuery(document).on('click', '.stripe-pay-btn', function() {
    pDetailsCloseModal();
    var parent = jQuery(this).parents('td');
    var e_id = jQuery(this).data('id');
    var paymentAction = jQuery(this).data('action');

    var buttonRect = this.getBoundingClientRect();

    jQuery.ajax({
      type: 'POST',
      url: ajax_call.ajaxurl,
      data: {
        action : paymentAction,
        entry_id: e_id
      },
      success: function(response){
        var result = JSON.parse(response);
        jQuery('.wa-modal-overlay').html('');
        parent.find('.wa-modal-overlay').html(result.body.html);
        var modalContent = parent.find('.stripe-repayment-container');

        parent.find('.wa-modal-overlay').css('display', 'block');
      }
    })
  });
  
  // prevents the event from bubbling up (or propagating) to parent elements in the DOM 
  jQuery(document).on('click', '.stripe-repayment-container', function(event) {
    event.stopPropagation();
  });

  // This will work on clicking on pay button in the stripe repayment modal and this feature is used to displaying repayment form section
  jQuery(document).on('click', '#show-repayment-form', function() {
    jQuery('.stripe-repayment-container').css('height', '475px'); 
    jQuery('#repayment-form').slideDown();
    jQuery(this).hide();
  });

  // This feature is used to display the processing fee and total amount on entering the amount in the main input field
  let typingTimer;
  jQuery(document).on('input', '#stripe-amount-input', function () {
    const $input          = jQuery(this);
    const $loader         = jQuery('#amount-loader');
    const $button         = jQuery('.stripe-repayment-btn');
    const $container      = jQuery('.stripe-repayment-container');
    const $errorMessage   = jQuery('#amount-error-message');
    const $feeField       = jQuery('#stripe-processing-fee');
    const $totalField     = jQuery('#stripe-total-amount');
    const $feeContainer   = jQuery('#processing-fee-container');

    $button.prop('disabled', true).css('opacity', '0.5');
    clearTimeout(typingTimer);
    const value = $input.val();

    if (!isNaN(value) && value > 0) {
      $errorMessage.removeClass('error-visible').hide();
    }

    if (value === '') {
      $loader.hide();
      $input.prop('disabled', false);
      $feeField.prop('disabled', false);
      $totalField.prop('disabled', false);
      return;
    }

    // Delay before showing loader and disabling input
    typingTimer    = setTimeout(function () {
    const original = parseFloat(value);

      if (isNaN(original) || original === 0) {
        $loader.hide();
        $input.prop('disabled', false);
        $feeField.prop('disabled', false);
        $totalField.prop('disabled', false);
        return;
      }

      // Show loader and disable input after 1s of no typing
      $loader.show();
      $input.prop('disabled', true);

      // Delay to simulate processing time (optional)
      setTimeout(function () {
        const fee   = original * 0.017 + 0.30;
        const total = (original + fee).toFixed(2);

        $feeField.val(fee.toFixed(2));
        $feeField.css('opacity', '0.6');
        $totalField.val(total);
        $totalField.css('opacity', '0.6');

        $feeContainer.show();
        $input.prop('disabled', false);
        $loader.hide();
        $feeField.prop('disabled', true);
        $totalField.prop('disabled', true);
        $container.css('height', '650px');
        $button.prop('disabled', false).css('opacity', '1'); 
      }, 1000); // Fee calculation delay
    }, 1000); // Wait 1s after user stops typing
  });

  // Sent AJAX request for stripe repayment from a patient
  var showAlert = true;
  jQuery(document).on('click', '.stripe-repayment-btn', function(event) {

    if(!showAlert){
      return;
    }

    event.preventDefault();

    const $btn          = jQuery(this);
    const entryId       = $btn.data('id');
    const action        = $btn.data('action');
    const pName         = $btn.data('name');
    const amount        = parseFloat(jQuery('#stripe-amount-input').val());
    const $loader       = jQuery('#stripe-repayment-loader');
    const $errorMessage = jQuery('#amount-error-message');
    const $container    = jQuery('.stripe-repayment-container');
    const fee           = amount * 0.017 + 0.30;
    const total         = (amount + fee).toFixed(2);


    if (isNaN(amount)) {
      $errorMessage
        .addClass('error-visible')
        .html('<i class="fas fa-exclamation-circle"></i>Please enter the amount.')
        .show();
      $container.css('height', '500px');
      return;
    }

    if (amount <= 0) {
      $errorMessage
        .addClass('error-visible')
        .html('<i class="fas fa-exclamation-circle"></i>Please enter an amount greater than 0.')
        .show();
      $container.css('height', '500px');
      return;
    }

    if(amount){
      swal({
        title: "",
        content: {
          element: "div",
          attributes: {
            innerHTML: 
              `<div style="text-align: center;">
                <img src= "${ajax_call.homeUrl}/wp-content/uploads/2025/07/Icon-round-Question_mark.svg.png"
                    width="50px"/>
                <h3>Appointment Fee</h3>
                <p>Confirm fee of <b>$${total}</b> (including processing fee) for <b>${pName}</b></p>
              </div>`
          }
        },
        buttons: {
          cancel: {
            text: "Cancel",
            visible: true,
            className: "",
          },
          confirm: {
            text: "Confirm Charge",
            className: "swal-button--confirm-green",
          }
        }
      }).then((willConfirm) => {
        if (willConfirm) {
          jQuery.ajax({
            url: ajax_call.ajaxurl,
            type: 'POST',
            data: {
              entry_id: entryId,
              action: action,
              amount: total,
            },
            success: function(response) {
              let result;
              try {
                result = JSON.parse(response);
              } catch (e) {
                console.error('Invalid jSON response', e);
                return;
              }

              if (result?.status?.code) {
                swal(result.status.message, {
                  icon: "success",
                  buttons: false,
                  timer: 2000
                });
                $container.hide();
              } else {
                swal("Payment Cancelled", {
                  icon: "error",
                  buttons: false,
                  timer: 2000
                });
                $container.hide();
              }
            },
            error: function(xhr, status, error) {
              swal("An error occurred while processing the payment.", {
                icon: "error",
                buttons: false,
                timer: 2000
              });
              console.error('AJAX Error:', error);
              $container.hide();
            }
          });
        } else {
          swal("Payment Cancelled", {
            icon: "error",
            buttons: false,
            timer: 2000
          });
        }
      });
    }
  });

// main closing bracket
});

jQuery(document).on('gform_post_render', function(event, form_id, current_page){
  if( form_id != '3' ){
    return;
  }
  jQuery('.patient-dob input[type="text"]').trigger('change');
});

jQuery(document).on('gform_confirmation_loaded', function(event, formId){

  if( 46 !== formId ){
    return;
  }

  var entry_id = jQuery('span#refund-reference').html();  // 9
  let d_action = jQuery('span#wa-referral-type').html()+'get_payment_entry_details';    // 18

  jQuery.ajax({
    type : 'POST',
    url : ajax_call.ajaxurl,
    data : { 
      action : d_action, 
      entry_id : entry_id,
    },
    success: function(response){
      var result = JSON.parse(response);
      if( !result.status.code ){
        console.log( result.status.message );
        return;
      }
      jQuery.ajax({
        type : 'POST',
        url  : ajax_call.ajaxurl,
        data : result.body,
        success: function(result){
          if( !result.success ){
            console.log( result.data.message );
            return;
          }
        },
        error: function(response){
          alert('Something went wrong with your network so please refresh your page and try again.');
        }
      });
    },
    error: function(response){
      alert('Something went wrong with your network so please refresh your page and try again.');
    }
  });
});