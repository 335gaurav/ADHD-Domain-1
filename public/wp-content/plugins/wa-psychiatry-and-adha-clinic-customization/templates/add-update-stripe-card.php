<style>

  /* stripe form CSS */

  #card-update-form{
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }

  #update-card-btn{
    height: 35px;
    font-weight: 600;
    color: #fff;
    background-color: #131844;
    border: 0px;
    border-radius: 4px;
    cursor: pointer;
  }

  #card-element{
    background-color: #fff;
    padding: 15px 10px;
    border-radius: 4px;
    border: 1px solid;
  }

  label.card-element-label{
    font-size: 40px;
  }
  .swal-icon img { 
  max-width: 15% !important;   
  }

  #card-update-loader {
  position: fixed;
  top: 0px;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgb(0 0 0 / 65%);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 99;
  animation: none !important; /* force no animation */
  transform: none !important;
}

/* Spinner element */
#card-spinner {
  width: 60px;
  height: 60px;
  border: 6px solid #ffffffcc;
  border-top: 6px solid #3d3b3b;
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
}

/* Spin animation */
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
.fusion-tb-header{
  z-index: 2;
}
</style>

<?php

  $obj          = new WAPsychiatryClinic();
  $lf_fields    = self::$forms['logs_form']['fields'];
  // $card_updated = gform_get_meta($entry_id, 'card_updated') === 'yes';
  $user     = wp_get_current_user();

  if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $decrypted_id = $this->decrypt_id($encrypted_id);
  }
  $user_entry_id = in_array('patient', (array)$user->roles) ? get_user_meta($user->ID, 'logs_entry_id', true) : $decrypted_id;
  $attr_entry_id = isset($_POST['entry_id']) ? $_POST['entry_id'] : null;
  $entry_id      = !empty($user_entry_id) ? $user_entry_id : $attr_entry_id;
  $entry         = GFAPI::get_entry($entry_id);

  if (is_wp_error($entry)) {
    echo $obj->status_notification('Invalid Entry', 'danger');;
    return;
  }
  $p_name       = $entry[ $lf_fields['first_name'] ]." ".$entry[ $lf_fields['last_name'] ];
  $brand        = gform_get_meta($entry_id, 'brand');
  $last4        = gform_get_meta($entry_id, 'last4');
  $expiry_month = gform_get_meta($entry_id, 'expiry_month');
  $expiry_year  = gform_get_meta($entry_id, 'expiry_year');
  $drName       = !empty($entry[$lf_fields['assignee']]) ? $entry[$lf_fields['assignee']] : $entry[$lf_fields['dr_name']];
  $dr_Name      = str_replace(" ", "_", strtolower($drName));
  $publishKey   = $obj->stripeTestPublishKeys[$dr_Name] ?? null;
?>

<form id="card-update-form">
  <label for="card-element" class="card-element-label"> <?php echo (!empty($brand) && !empty($last4)) ? 'Update Card Details' : 'Add Card Details'; ?></label>
  <?php  echo '<span>Card: ' . $brand . ' ending with ' . $last4 . ' (expires ' . $expiry_month . '/' . $expiry_year . ')</span>'; ?>
  <div id="card-element"></div>
  <div id="card-errors" role="alert"></div>
    <button type="submit" id="update-card-btn" data-name="<?php echo $p_name; ?>" data-action="update_patient_card_details" data-id=<?php echo $entry_id; ?>>Update Card</button> 
</form>
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
<script>

  const stripe   = Stripe( '<?php echo esc_js($publishKey); ?>' );
  const elements = stripe.elements();
  const card     = elements.create('card');
  card.mount('#card-element');

  // Here is the code of card updated only once time 

  // const cardAlreadyUpdated = <?php echo $card_updated ? 'true' : 'false'; ?>;
  // if (cardAlreadyUpdated) {
  //   card.update({ disabled: true });

  //   const $updateBtn = jQuery('#update-card-btn');
  //   $updateBtn
  //     .prop('disabled', true)
  //     .css({ opacity: 0.5, cursor: 'not-allowed' });

  //   const $cardOverlay = jQuery('<div></div>')
  //     .css({
  //       position: 'absolute',
  //       top: 0,
  //       left: 0,
  //       width: '100%',
  //       height: '100%',
  //       zIndex: 10,
  //       cursor: 'not-allowed'
  //     })
  //     .on('click', function () {
  //       Swal.fire({
  //         icon: 'info',
  //         title: 'Card Already Updated',
  //         text: 'You have already updated your card details.',
  //         confirmButtonText: 'OK'
  //       });
  //     });
  //   jQuery('#card-element').css('position', 'relative').append($cardOverlay);
  // }

  jQuery(document).on('click', '#update-card-btn', function (e) {
    e.preventDefault();
    const $loader         = jQuery('#card-update-loader');
    const $background     = jQuery('#card-spinner');

    if (!card._complete) {
      swal('Incomplete Card Info', 'Please enter your card details before submitting.', 'warning');
      return;
    }

    $loader.show();
    let entry_id = jQuery(this).data('id');
    let pname = jQuery(this).data('name');

    jQuery.ajax({
      url: ajax_call.ajaxurl,
      method: 'POST',
      data: {
        id: entry_id,
        action: 'update_patient_card_details',
        step: 'create_setup_intent'
      },
      success: async function (response) {
        if (response.success && response.data && response.data.clientSecret) {
          const clientSecret = response.data.clientSecret;

          const result = await stripe.confirmCardSetup(clientSecret, {
            payment_method: {
              card: card,
              billing_details: { name: pname }
            }
          });

          if (result.error) {
            swal('Stripe Error', result.error.message, 'error');
          } else {
            jQuery.ajax({
              url: ajax_call.ajaxurl,
              method: 'POST',
              data: {
                id: entry_id,
                action: 'update_patient_card_details',
                step: 'update_card',
                payment_method_id: result.setupIntent.payment_method
              },
              success: function (res) {
                if (res.success) {
                  swal({
                    title: 'Success',
                    text: 'Card updated successfully!',
                    icon: 'success',
                    timer: 2000,
                    buttons: false
                  }).then(() => {
                    $loader.hide();
                    $background.hide();
                    location.reload();
                  });
                } else {
                  $loader.hide();
                  swal('Update Failed', res.error || 'Unknown error', 'error');
                }
              },
              error: function () {
                $loader.hide();
                swal('Server Error', 'Server error during card update.', 'error');
              }
            });
          }
        } else {
          $loader.hide();
          swal('SetupIntent Failed', response.error || 'Unknown error', 'error');
        }
      },
      error: function () {
        $loader.hide();
        swal('Server Error', 'Server error during SetupIntent creation.', 'error');
      }
    });
  });

</script>