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

</style>

<?php

  $obj          = new WAPsychiatryClinic();
  $lf_fields    = self::$forms['logs_form']['fields'];
  $user         = wp_get_current_user();

  if (isset($_GET['id'])) {
    $encrypted_id = $_GET['id'];
    $decrypted_id = $this->decrypt_id($encrypted_id);
  }  

  $entry_id = in_array('patient', (array)$user->roles) ? get_user_meta($user->ID, 'logs_entry_id', true) : $decrypted_id;
  $entry    = GFAPI::get_entry($entry_id);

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  const stripe   = Stripe( '<?php echo esc_js($publishKey); ?>' );
  const elements = stripe.elements();
  const card     = elements.create('card');
  card.mount('#card-element');

  jQuery(document).on('click', '#update-card-btn', function (e) {
    e.preventDefault();

    if (!card._complete) {
      Swal.fire({
        icon: 'warning',
        title: 'Incomplete Card Info',
        text: 'Please enter your card details before submitting.',
      });
      return;
    }

    let entry_id = jQuery(this).data('id');
    let pname    = jQuery(this).data('name');

    // Step 1: Create SetupIntent via AJAX
    jQuery.ajax({
      url: ajax_call.ajaxurl,
      method: 'POST',
      data: {
        id: entry_id,
        action: 'update_patient_card_details',
        step: 'create_setup_intent'
      },
      success: async function(response) {
        if (response.success && response.data && response.data.clientSecret) {
          const clientSecret = response.data.clientSecret;

          const result = await stripe.confirmCardSetup(clientSecret, {
            payment_method: {
              card: card,
              billing_details: { name: pname }
            }
          });

          if (result.error) {
            Swal.fire({
              icon: 'error',
              title: 'Stripe Error',
              text: result.error.message
            });


          } else {
            // Step 2: Update card with payment method id
            jQuery.ajax({
              url: ajax_call.ajaxurl,
              method: 'POST',
              data: {
                id: entry_id,
                action: 'update_patient_card_details',
                step: 'update_card',
                payment_method_id: result.setupIntent.payment_method
              },
              success: function(res) {
                if (res.success) {
                  Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Card updated successfully!',
                    timer: 2000
                  });
                } else {
                  Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: res.error || 'Unknown error'
                  });
                }
              },
              error: function() {
                Swal.fire({
                  icon: 'error',
                  title: 'Server Error',
                  text: 'Server error during card update.'
                });
              }
            });
          }
        } else {
          Swal.fire({
            icon: 'error',
            title: 'SetupIntent Failed',
            text: response.error || 'Unknown error'
          });
        }
      },
      error: function() {
         Swal.fire({
          icon: 'error',
          title: 'Server Error',
          text: 'Server error during SetupIntent creation.'
        });
      }
    });
  });

</script>