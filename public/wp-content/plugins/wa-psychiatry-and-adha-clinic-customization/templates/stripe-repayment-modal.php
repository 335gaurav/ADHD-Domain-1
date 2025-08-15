<style>
  .wa-modal-cross{
    float: right;
    font-size: 25px;
    cursor: pointer;
    -webkit-text-stroke: thick;
  }

  .stripe-repayment-container{
    position: absolute;
    left: 380px;
    z-index: 1;
    background-color: white;
    width: 300px;
    height: 330px;
    border-radius: 8px;
    box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.2);
  }

  .stripe-amount-label{
    text-align: left;
    padding-left: 9px;
  }

  #stripe-amount-input, #stripe-processing-fee, #stripe-total-amount{
    border: 1px solid rgba(0, 0, 0, 0.4);
    border-radius: 4px
  }

  .stripe-repayment-btn{
    width: 280px;
    padding: 10px 0px;
    border: 0px;
    background-color: #131844;
    color: #fff;
    font-size: large;
    border-radius: 4px !important; 
  }

  .stripe-repayment-cross{
    position: absolute;
    left: 10px;
    top: -6px;
  }

  .stripe-repayment-arrow{
    position: absolute;
    width: 0;
    height: 0;
    border-top: 10px solid transparent;
    border-bottom: 10px solid transparent;
    border-left: 10px solid #131844;
    left: 301px;
    transform: translateY(50%);
    margin-top: 2px;
  }

  #stripe-repayment-loader {
    display: none;
    position: absolute;
    left: 37%;
    top: 70%;
    border: 10px solid #f3f3f3;
    border-top: 10px solid #020e16;
    border-radius: 50%;
    margin: 20px;
    width: 30px;
    height: 30px;
    animation: spin 2s linear infinite;
  }

  .left-align td {
    text-align: left;
  }

  .rp-card-section{
    font-weight: 600;
    font-size: 20px;
    margin-top: 30px !important;
  }

  .stripe-rp-section{
    font-size: 20px;
    font-weight: 600;
    margin-top: 20px !important;
  }

  #show-repayment-form{
    border: 0px;
    background-color: green;
    color: white;
    font-weight: 600;
    margin-top: 20px;
    width: 200px;
  }

  .swal-button--confirm-green {
    background-color: #28a745 !important;
    color: white;
  }

  .swal-overlay.swal-overlay--show-modal{
    z-index: 999999 !important;
  }

  /* input loader */
  .input-with-loader {
    position: relative;
  }

  .input-with-loader input {
    padding-right: 40px;
  }

  .input-loader {
    position: absolute;
    right: 10px;
    top: 60%;
    width: 20px;
    height: 20px;
    border: 2px solid #ccc;
    border-top: 2px solid #333;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
  }

  @keyframes spin {
    0%   { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Chrome, Safari, Edge, Opera */
  input[type=number]::-webkit-inner-spin-button,
  input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }

  .edit-icon .new-card-update-btn{
    width: 165px !important;
    background-color: #131844;
    margin-right: 65px !important;
    color: #fff;
    font-size: 14px;
    font-weight: bold;
    margin-top: 20px !important;
  }

  .edit-stripe-card-btn{
    float: right;
    width: 0px !important;
    background-color: white;
    border: 0px;
    margin-right: 10px;
    color: #131844;
  }

  .card-update-arrow{
    position: absolute;
    width: 0;
    height: 0;
    border-top: 10px solid transparent;
    border-bottom: 10px solid transparent;
    border-left: 10px solid #131844;
    left: 402px;
    transform: translateY(50%);
    margin-top: 20px !important;
  }
  p.no-card-message{
    margin-top: 50px;
    width: 292px;
  }

</style>

<?php
  $entry_id            = $_POST['entry_id'] ?? null;
  $entry               = GFAPI::get_entry($entry_id);
  $payment_method_id   = gform_get_meta($entry_id, 'stripe_payment_id');
  $lFormFields         = self::$forms['logs_form']['fields'];
  $p_name              = $entry[$lFormFields['first_name']] ." ". $entry[$lFormFields['last_name']];
  $allowed_doctors     = ['Dr Varun Sharma', 'Dr Lewis Walker'];

  
  $card_info = [
    'brand'         => gform_get_meta($entry_id, 'brand'),
    'last_4_digits' => gform_get_meta($entry_id, 'last4'),
    'expiry'        => gform_get_meta($entry_id, 'expiry_month')."/".gform_get_meta($entry_id, 'expiry_year'),
  ];

?>

<!-- Card details section -->
<div class="stripe-repayment-container existing-add-update-btn">
  <span class="wa-modal-cross stripe-repayment-cross"> &times; </span>
  <div class="stripe-repayment-arrow"></div>
  <?php $encrypted_id = urlencode($this->encrypt_id($entry_id)); ?>

  <?php if(empty($card_info['brand'])){ ?>
    <div class="add-edit-card-popup">
      <p class="rp-card-section">Add/Update Card:</p>
      <p class="no-card-message"> No card is available for this referral. Please add a new card.</p>
      <span class="edit-icon" id="editCardDetails" title="Edit">
        <button type="submit" class="edit-stripe-card-btn new-card-update-btn" data-id="<?php echo $entry_id; ?>" data-action="load_card_modal_callback">Add/Update Card 
          <i class="fas fa-pen-to-square" style="font-weight:3;"></i>
        </button>
      </span> 
      <div class="wa-modal-overlay add-update-stripe-card-popup" id="waModalOverlay"></div>  
    </div>
  <?php }else{ ?>

  <div class="repayment-details">
    <p class="rp-card-section">Card Details:</p>
    <span class="edit-icon" id="editCardDetails" title="Edit">
      <button type="submit" class="edit-stripe-card-btn" data-id="<?php echo $entry_id; ?>" data-action="load_card_modal_callback">
        <i class="fas fa-pen-to-square"></i>
      </button>
    </span>   
    <div class="wa-modal-overlay add-update-stripe-card-popup" id="waModalOverlay"></div>
    <table class="table">
      <tbody class="left-align">
        <?php foreach( $card_info as $label => $info){
            echo
            "<tr>
              <td class='font-weight-bold'>".ucwords(str_replace("_", " ", $label))."</td>
              <td>".ucfirst($info)."</td>
            </tr>";
          } 
        ?>
      </tbody>
    </table>
  </div>
  <?php //if( strtolower($entry[$lFormFields['payment_status']]) === 'paid' && strtolower($entry[$lFormFields['referral_status']]) === 'accepted' && in_array($entry[$lFormFields['dr_name']], $allowed_doctors) && strtolower($entry[$lFormFields['booking_status']]) === 'booked' && strtolower($entry[$lFormFields['card_details']]) === 'yes') { ?>
    <button id="show-repayment-form" class="btn btn-primary">Pay</button>
  <?php //} ?>
  <form id="repayment-form" class="mt-3 float-left" method="post" style="display:none;">
    <p class="stripe-rp-section">Appointment Fee:</p>
      <div id="payment-form-container">

        <div data-argument="Amount" class="form-group"> 
          <div class="input-with-loader">
            <?php 
              echo $this->get_input_field([
                'label'       => 'Amount',
                'label_class' => 'stripe-amount-label',
                'name'        => 'amount',
                'type'        => 'number',
                'required'    => true,
                'id'          => 'stripe-amount-input',
                'desc'        => '<span id="amount-error-message"></span>'
              ]); 
            ?>
            <div class="input-loader" id="amount-loader" style="display:none;"></div>
          </div>
        </div>   

        <div id="processing-fee-container" style="display: none;">
          <div data-argument="Processing Fee" class="form-group"> 
            <?php 
              echo $this->get_input_field([
                'label'       => 'Processing Fee',
                'label_class' => 'stripe-amount-label',
                'name'        => 'processing_fee',
                'type'        => 'number',
                'required'    => true,
                'id'          => 'stripe-processing-fee',
              ]); 
            ?>
          </div>
        
          <div data-argument="Total Amount" class="form-group"> 
            <?php 
              echo $this->get_input_field([
                'label'       => 'Total Amount',
                'label_class' => 'stripe-amount-label',
                'name'        => 'total_amount',
                'type'        => 'number',
                'required'    => true,
                'id'          => 'stripe-total-amount',
              ]); 
            ?>
          </div>
        </div>

        <input name="process_stripe_payment" data-id="<?php echo $_POST['entry_id']; ?>" data-action="process_stripe_repayment" data-name="<?php echo $p_name; ?>" class="btn btn-primary text-uppercase stripe-repayment-btn" value="Pay" type="button">
        <div id='stripe-repayment-loader'></div>

      </div>
  </form>
</div>
<?php  } ?>