<style>
/* 
  main#main{
    z-index: 1;
  } */

  .fusion-footer-copyright-area{
    z-index: 0;
  }

  .wa-modal-content td{
    padding: 6px 12px 12px 12px !important;
    overflow: unset;
  }

  .wa-modal-cross{
    float: right;
    font-size: 25px;
    cursor: pointer;
    -webkit-text-stroke: thick;
  }

  .wa-referral-letter{
    max-width:100%;
    opacity: 0.5;
  }

  .ref-letter-width{
    width: 170px;
  }

  .wa-modal-content .stripe-width-wrap{
    min-width: 195px;
    text-align: left;
  }

  .wa-modal-content .stripe-table-wrap{
    min-width: 490px;
  }

  .stripe-arrow{
    position: absolute;
    width: 0;
    height: 0;
    border-top: 10px solid transparent;
    border-bottom: 10px solid transparent;
    border-left: 10px solid #a6a6a6;
    left: 540px;
    transform: translateY(50%);
  }

  .stripe-details-cross{
    float: right;
  }
  #stripe-payment-form .stripe-input{
    border:1px solid;
  }
  #stripe-payment-form .stripe-payment-button{
    margin:20px;
  }
  .wa-modal-content.stripe-detail{
    margin-left:690px;
    margin-top:20px;
  }
  #stripe-payment-form .stripe-label{
    padding-top:30px;
  }

  .stripe-repayment-container{
    position: absolute;
    left: 410px;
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

  .error-visible{
    color: #CD5C5C; 
    font-size: 14px; 
    display: block; 
    min-height: 18px; 
    padding: 5px; 
    background-color: #ffe5e5;
    margin-bottom: 4px;
  }

  i.fas.fa-exclamation-circle{
    font-size: 14px; 
    color: #CD5C5C; 
    margin-right: 10px;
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
    /* margin-left: 150px;
    margin-top: 110px; */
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
    width: 80% !important;
  }

  .stripe-repayment-modal{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .stripe-modal-content {
    background: white;
    padding: 20px 30px;
    border-radius: 5px;
    text-align: center;
    max-width: 400px;
  }

  .stripe-modal-content button {
    margin: 10px;
  }

  div.modal-header {
    margin-left: 110px;
  }

  .modal-header .close {
    margin-right: -55px;
    margin-top: -26px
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
    padding-right: 40px; /* leave space for loader */
  }

  .input-loader {
    position: absolute;
    right: 10px;
    top: 60%;
    width: 20px;
    height: 20px;
    /* margin-top: -9px; */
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

  /* #editCardDetails{
    padding-left: 270px;
  } */

.add-new-card-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0; 
  top: 190px;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
}
.new-card-content {
  background: #fff;
  padding: 20px;
  width: 60%;
  margin: 10% auto;
  border-radius: 5px;
  position: relative;
}
.close-card-modal {
  position: absolute;
  top: 10px; right: 15px;
  font-size: 24px;
  cursor: pointer;
}

</style>

<?php

  $entry_id          = $_POST['entry_id'] ?? null;
  $entry             = GFAPI::get_entry($entry_id);
  $payment_method_id = gform_get_meta($entry_id, 'stripe_payment_id');
  $lFormFields       = self::$forms['logs_form']['fields'];
  $p_name            = $entry[$lFormFields['first_name']] ." ". $entry[$lFormFields['last_name']];
  
  $card_info = [
    'brand'         => gform_get_meta($entry_id, 'brand'),
    'last_4_digits' => gform_get_meta($entry_id, 'last4'),
    'expiry'        => gform_get_meta($entry_id, 'expiry_month')."/".gform_get_meta($entry_id, 'expiry_year'),
  ];

?>

<!-- Card details section -->
<div class="stripe-repayment-container">
  <span class="wa-modal-cross stripe-repayment-cross"> &times; </span>
  <div class="stripe-repayment-arrow"></div>
  <?php $encrypted_id = urlencode($this->encrypt_id($entry_id)); ?>
  <div class="repayment-details">
    <p class="rp-card-section">Card Details:</p>
    <span class="edit-icon" id="editCardDetails" title="Edit">
    <a href="<?php echo home_url('/patient-payment-details/?id='.$encrypted_id); ?>" style="float:right;" target="_blank">
      <i class="fas fa-pen-to-square"></i>
    </a>
    </span>
    <table class="table">
      <tbody class="left-align">
        <?php foreach($card_info as $label => $info){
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

  <button id="show-repayment-form" class="btn btn-primary">Pay</button>
  <form id="repayment-form" class="mt-3 float-left" method="post" style="display:none;">
    <p class="stripe-rp-section">Appointment Fee:</p>
    <!-- <div class="row"> -->
      <!-- <div class="col-lg-12"> -->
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
                  // 'value'       => get_user_meta( $uid, '_phone', true ),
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
                  // 'value'       => get_user_meta( $uid, '_phone', true ),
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
      <!-- </div>
    </div> -->
  </form>
</div>
<script>
  jQuery(document).on('click', '#editCardDetails', function () {
    const $container = jQuery('.stripe-repayment-container');
    $container.hide();
  });
</script>