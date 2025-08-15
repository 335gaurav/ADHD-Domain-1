<style>
  .pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 20px 0;
    font-size: 20px;
    /* font-weight: 700; */
  }

  .pagination a,
  .pagination span {
    display: inline-block;
    padding: 5px 10px;
    margin-right: 5px;
    text-decoration: none;
    color: #333;
    border: 1px solid #ccc;
    border-radius: 3px;
  }

  .pagination a:hover {
    background-color: #f0f0f0;
  }

  .pagination .current {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
  }

  .total-count {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  /* Dropdown styling */
  .pagination form {
    display: inline-block;
  }

  .pagination select {
    padding: 5px;
    font-size: 20px;
    border: 1px solid #ccc;
    border-radius: 3px;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23333'><path d='M7 10l5 5 5-5H7z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 0px center;
    background-size: 25px;
    cursor: pointer;
    width: 70px;
    height: 35px
  }

  .pagination select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
  }

  .pagination noscript input[type="submit"] {
    display: none;
  }

  .collapsible::after {
    content: "\25BC"; /* Unicode for downward-pointing triangle */
    position: absolute;
    top: 50%;
    right: 10px; /* Adjust icon position as needed */
    transform: translateY(-50%);
  }

  .collapsible {
    background-color: #131844;  /*#f1f1f1*/
    color: #fff;                /**#333 */
    cursor: pointer;
    padding: 18px;
    width: 100%;
    border: none;
    text-align: left;
    outline: none;
    font-size: 16px;
    transition: background-color 0.4s;
    font-weight: bold;
  }

  .active, .collapsible:hover {
    /* background-color: #ccc;
    background-color: #131844;
    color: #fff;
    font-weight: bold; */
  }

  .card-content {
    padding: 0 18px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease-out;
    margin-top: 10px;
  }

  .card-content input[type="submit"] {
    width: auto;
    cursor: pointer;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 10px 24px;
    text-decoration: none;
    margin-top: 10px;
    display: inline-block;
    font-size: 16px;
    transition-duration: 0.4s;
  }

  .card-content input[type="submit"]:hover {
    background-color: #45a049;
  }

  .card-content form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .card-content label {
    grid-column: 1;
  }

  .card-content input[type="text"],
  .card-content input[type="email"],
  .card-content input[type="tel"],
  .card-content input[type="date"],
  .card-content select {
    grid-column: 2;
    width: calc(100% - 10px); /* Adjust width as needed */
  }

  div#wpbody-content {
    overflow: scroll;
    padding-top: 20px
  }

  div#wpbody-content::-webkit-scrollbar {
    display: none;
  }

  td div .wa-refund-tooltip{
    width: 300px;
    text-align: left !important;
  }

  div .referral-report-table p {
    margin-bottom: 0 !important;
  }

  p.wa-payment-status:hover {
    background: #868686;
    border-radius: 10px;
    cursor: pointer;
  }
  
  .stripe-pay-btn{
    border: 0px;
    background-color: green;
    color: white;
    font-weight: 600;
  }

  #card-btn{
    border: 0px;
    background-color: #131844;
    color: white;
    font-weight: 600;
  }
/* Fixed the table column width of the referral-report page */
  body .wa-referrals-table table th {
    min-width: 130px;
  }
  body .wa-referrals-table td.name{
    max-width: 200px; 
  }
  body p.wa-patient-name span {
    text-wrap: wrap;
  }
  div .referral-report-table p.wa-patient-name {
    position: relative;
    padding-right: 20px;
  }
  .wa-patient-name img {
    position: absolute;
    top: 4px;
    right: 0;
  }
  .table-2 tr td {
    padding: 10px 8px;
  }
  body div.referral-report button{
    width: 100%;
  }
  .wa-referrals-table::-webkit-scrollbar {
    -webkit-appearance: none;
    width: 3px;
    height: 2px;
  }
  .wa-referrals-table::-webkit-scrollbar-thumb {
    border-radius: 4px;
    height: 2px;
    background-color: rgba(0, 0, 0, .5);
    -webkit-box-shadow: 0 0 1px rgba(255, 255, 255, .5);
  }
@media screen and (max-width:900px){
  .wa-referrals-table table thead{
    display: none;
  }
  .wa-referrals-table table tbody tr td{
    display: block;
    position: relative;
    text-align: right;

  }
  .wa-referrals-table table tbody tr td:before{
    content: attr(data-th) ":";
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translate(0, -50%);
  }
  body .wa-referrals-table td,
  body .wa-referrals-table td.name {
    width: 100%;
    max-width: 100%;
    display: block;
    text-align:right;
  }
  body div.referral-report button {
    width: 200px;
    height: 38px;
  }
  .referral-report-table table tbody tr td:first-child #tooltip {
    display: none;
  }
}
</style>
<div aria-live="polite" aria-atomic="true" style="position: relative; min-height: 200px;">
  <div id="toast-container"></div>
  <div class="cs-db-div change-first-section wa-page-bg">
    <?php do_action('left_side_menu'); ?>
    <div id='wpbody-content' class="wpbody-content">
    <?php // echo $advance_search_error; ?>
    <button class="collapsible">Advance Search</button>
    <div class="card-content">
      <form action="" method="get">
          <label for="first_name">First Name:</label>
          <input type="text" id="first_name" name="as_first_name" placeholder="First Name">
          
          <label for="last_name">Last Name:</label>
          <input type="text" id="last_name" name="as_last_name" placeholder="Last Name">
          
          <label for="dob">DOB:</label>
          <input type="date" id="dob" name="as_dob" placeholder="Date of Birth">
          
          <label for="mobile">Mobile:</label>
          <input type="tel" id="mobile" name="as_mobile" placeholder="Mobile">
          
          <label for="booking_status">Booking Status:</label>
          <select id="booking_status" name="as_booking_status">
              <option value=""></option>
              <option value="Booked">Booked</option>
              <option value="Not Booked">Not Booked</option>
          </select>
          
          <label for="referral_status">Referral Status:</label>
          <select id="referral_status" name="as_referral_status">
              <option value=""></option>
              <option value="Requested">Requested</option>
              <option value="Accepted">Accepted</option>
              <option value="Rejected">Rejected</option>
          </select>
          
          <label for="payment_status">Payment Status:</label>
          <select id="payment_status" name="as_payment_status">
              <option value=""></option>
              <option value="Paid">Paid</option>
              <option value="Refunded">Refunded</option>
              <option value="Failed">Failed</option>
          </select>
          
          <label for="payment_date">Payment Date:</label>
          <input type="date" id="payment_date" name="as_payment_date" placeholder="Payment Date">
          
          <label for="case_type">Case Type:</label>
          <input type="text" id="case_type" name="as_case_type" placeholder="Case Type">
          
          <label for="assignee">Assignee:</label>
          <input type="text" id="assignee" name="as_assignee" placeholder="Assignee">
          
          <input type="submit" value="Submit" name="advance-patient-search">
      </form>
    </div>

    <script>
        var coll = document.getElementsByClassName("collapsible");
        var i;
        for (i = 0; i < coll.length; i++) {
            coll[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var content = this.nextElementSibling;
                if (content.style.maxHeight){
                    content.style.maxHeight = null;
                } else {
                    content.style.maxHeight = content.scrollHeight + "px";
                }
            });
        }
    </script>

    <div class="search-wrap">
      <div class="forms-wrapper">
        <form id="search-form" method="get" action="">
          <div class="form-group">
            <?php
              $dFromFeilds = self::$forms['pdf_form']['fields'];
                ?>
                  <label for="search-category">Doctors:</label>
                  <select name="doctor" id="search-category">
                    <?php if(in_array('administrator', $currentUserRole) || in_array('admin_receptionist', $currentUserRole) || $currentUserName === 'Dr Test') { ?>
                    <option value="">Show all</option>
                    <?php } ?>
                    <?php
                      if(!empty($dEntries)){
                        usort($dEntries, function($a, $b){
                          return strcmp($a[4], $b[4]);
                        });
                      }
                      foreach ($dEntries as $dEntry) {
                        $val = $dEntry[$dFromFeilds['new_dr_name']];
                        if ((current_user_can('doctor')) &&  $currentDr !== $val) {
                          continue;
                        }
                        ?>
                          <option value="<?php echo $val ; ?>" <?php $this->_selected($currentDr, $val); ?>><?php echo $val ;?></option>
                        <?php
                      }
                    ?>
                  </select>
                <?php
            ?>
          </div>
          
          <div class="form-group">
              <label for="start-date">Start Date:</label>
              <input type="date" name="start_date" id="start-date" class="start-date-override r-6" value="<?php $this->field_val('start_date', $startDate); ?>" required>
          </div>

          <div class="form-group">
              <label for="end-date">End Date:</label>
              <input type="date" name="end_date" id="end-date" class="end-date-override" value="<?php $this->field_val('end_date', $lastDate); ?>" required>
          </div>

            <div class="form-group">
              <label for="ref-status">Referral Status</label>
              <select name="ref_status" id="ref-status">
                <option value="">Select Referral status</option>
                <?php foreach($this->ref_status as $status) {?>
                <option value="<?php echo $status ;?>" <?php $this->_selected($_REQUEST['ref_status'], $status); ?> ><?php echo $status ;?></option>

                <?php } ?>
              </select>
            </div>
            
            <div class="input-field form-group">
            <label for="patient-search"> Search Patient Name/Email:</label>
            <input type="text" name="patient-val" class="patient-search-field" placeholder="Search Patient" value="<?php echo isset($_REQUEST['patient-val']) ? $_REQUEST['patient-val']: ''; ?>">
          </div>

          <div class="form-group search-button">
              <input class="fusion-button button-flat fusion-button-default-size button-default fusion-button-default button-1 fusion-button-default-span fusion-button-default-type" type="submit" name="search" value="Search">
          </div>          
        </form>

        <!-- <form  id="patient-search-form" action="" method="get">  
          <div class="input-field form-group">
            <label for="patient-search"> Search Patient:</label>
            <input type="text" name="patient-val" class="patient-search-field" placeholder="Search Patient" value="<?php echo $_REQUEST['patient-val']; ?>">
          </div>
          <div class="patient-search-btn form-group">
            <input class="fusion-button button-flat fusion-button-default-size button-default fusion-button-default button-1 fusion-button-default-span fusion-button-default-type" type="submit" name="patient-search-btn" value="Search">
          </div>
        </form> -->

      </div>
      <div class="referral-report-table">
        <div class="table-2 referral-report wa-referrals-table">
          <table width="100%" style="overflow: visible;">
            <thead>
              <tr>
                <?php
                  $direction = isset($_GET['sort']) && $_GET['sort'] === "DESC" ? "ASC" : "DESC";
                  $iconSrc = "<img style='margin-left:5px;' src='".get_home_url()."/wp-content/uploads/2023/06/".$direction."-sorting.png'>";
                  $url = get_home_url().$_SERVER['REQUEST_URI'];
                  foreach ($report_columns as $column) {
                    $column = strtoupper(str_replace("_", " ", $column));
                    switch ($column) {
                      case "NAME":
                        $url = add_query_arg(array('sort' => $direction, 'column' => 'name'), $url);
                        $column = "<a style='color:white; display:flex;' href='".$url."'>$column $iconSrc</a>";
                      break;
                      // case "REFERRAL STATUS":
                      //   $url = add_query_arg(array('sort' => $direction, 'column' => 'referral_status'));
                      //   $column = "<a style='color:white; display:flex;' class='anchor-hover' href='".$url."'>$column $iconSrc</a>";
                      // break;
                      case "REFERRAL LETTER":
                        $column = "REFERRAL";
                      break;
                      case "MEDICARE NUMBER":
                        $column = "MEDICARE";
                      break;
                      case "CARD REFERCE NUMBER":
                        $column = "REF #";
                      break;
                      case "MEDICAL CARD EXPIRY":
                        $column = "EXPIRY";
                      break;
                      case "DATE CREATED":
                        $url = add_query_arg(array('sort' => $direction, 'column' => 'date_created'), $url);
                        $column = "<a style='color:white; display:flex;' href='".$url."'>Entry Date $iconSrc</a>";
                      break;
                      case "PAYMENT DATE":
                        $url = add_query_arg(array('sort' => $direction, 'column' => 'payment_date'), $url);
                        $column = "<a style='color:white; display:flex;' href='".$url."'>$column $iconSrc</a>";
                      break;
                      case "PAYMENT STATUS":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip">Click the payment status to view detailed patient payment information.</span></div>';
                      break;
                      case "RESEND PAYMENT REQUEST":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip">Use this button to resend the payment link email to the patient.</span></div>';
                      break;
                      case "REASSIGN NEEDED":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip wa-reassign-needed">If marked as YES, the referral is rejected by the current doctor and must be reassigned to another doctor. If marked as NO, no reassignment is necessary, and the patient is accepted by the current doctor.</span></div>';
                      break;
                      case "RE ASSIGN":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip">This option allows you to reassign the patient submission to doctors.</span></div>';
                      break;
                      case "NOTIFY PATIENT":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip wa-notify-patient">Click here to stop the looping process and inform the patient that the submission has been declined.</span></div>';
                      break;
                      case "BOOKING STATUS":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip booking-tooltip">This button will be enabled when the patient’s appointment is booked.</span></div>';
                      break;
                      case "REFUND":
                        $column = $column.'<div id="tooltip"> <img width="20px" style="margin-left:5px" src="'.get_home_url().'/wp-content/uploads/2023/11/help-2.png" alt=""><span class="tooltip-text heading-ttip">This option is used to initiate a refund for a patient from our Stripe account.</span></div>';
                      break;
                      default;
                    }
                    ?>
                    <th><?php echo $column ; ?></th>
                    <?php
                  }
                ?>
              </tr>
            </thead>
            <r>
              <?php

                function calculateAge($dob) {
                  $dob = new DateTime($dob);
                  $currentDate = new DateTime();
                  $age = $currentDate->diff($dob)->y;
                  return $age;
                }
                $totalAccepted = 0;
                if (!empty($remainingEntries)) {
                  $total = $index = 0;
                  foreach ($remainingEntries as $e) {
                    $dob = calculateAge($e[$lFormFields['dob']]);
                    $mobileNumber = $this->formatMobileNo($e[$lFormFields['mobile']]);
                    $pForm = WAPsychiatryClinic::$forms['payment_form'];
                    $pFormID = $pForm['id'];
                    $pFormFields = $pForm['fields'];
                    $id  = $e['id'];
                    $parentId = $e[$lFormFields['parent_id']];
                    ## Parent entry
                    $parent = GFAPI::get_entry($parentId);
                    $args = [
                      'status' => 'active',
                      'field_filters' => [
                        [
                          'key' => $pFormFields['reference_id'],
                          'value' => $id
                        ]
                      ],
                    ];
                    $paymentEntry = GFAPI::get_entries($pFormID, $args);
                    $payment_status = (strtolower($e[$lFormFields['payment_status']]) == "paid");
                    $referral_status= (strtolower($e[$lFormFields['referral_status']]) === "accepted");
                    ## Resend payment request email
                    $email = !empty($e[$lFormFields['alt_email']]) ? $e[$lFormFields['alt_email']] : $e[$lFormFields['email']];
                    ?>
                      <tr data-id="<?php echo $id ;?>" data-action="render_referrals_data" style="position:relative">
                        <?php
                        foreach ($report_columns as $column) {
                          $value = $start = $end = "";
                          $i = $j = "";
                          switch ($column) {
                            // case "name":
                            //   $value = "<p>".$e[$lFormFields['first_name']] . ' ' . $e[$lFormFields['last_name']]."</p>";
                            // break;
                            case "name" :
                              $value = '<p class="wa-patient-name"> <span>' . ucwords( strtolower( $e[$lFormFields['first_name']] . ' ' . $e[$lFormFields['last_name']] ) ) . '</span> <img style="margin-top: 7px; margin-left: 5px; height:15px;" src="'.get_home_url().'/wp-content/uploads/2023/11/view1.png" alt=""><p>';
                              $tipText = !empty($e[$lFormFields['report_notes']]) ? $e[$lFormFields['report_notes']] : "Add Notes Here.";
                              $i = '<div id="tooltip">
                              <i class="fa fa-pencil-square-o add-patient-notes icon" data-id="'.$id.'" data-description="'.$e[$lFormFields['report_notes']].'" data-entry-id="'.$id.'" data-index="'.$index.'" style="font-size:17px"></i>
                              <span class="tooltip-text">'.$tipText.'</span>
                              </div>';
                              ob_start();
                              ?>
                              <div class="wa-modal-overlay" id="waModalOverlay">
                              </div>
                              <?php
                              $end .= ob_get_clean();
                            break;
                            case "id" :
                              $value = $e["id"];
                            break;
                            case "dob" :
                              $value = date('d/m/Y', strtotime($e[$lFormFields[$column]]));
                              $start = '<div id="tooltip">';
                              $end = '<span class="tooltip-text cs-tooltip">'.$dob.' years</span>
                              </div>';
                            break;
                            case 'mobile':
                              // $start = '<div style="text-wrap: balance;">';
                              $value = $mobileNumber;
                              $end = "</div>";
                            break;
                            // case 'mobile':
                            //   $value = '<style="text-wrap: balance;">';
                            // break;
                            case "payment_status" :
                              if ($referral_status) {
                                $totalAccepted++;
                                $value = $e[$lFormFields['payment_status']];
                                // if($value == "Paid"){
                                //   $data = $this->fetchStripeDetails($e);
                                  
                                //   $value = '<p class="wa-payment-status" data-id="'.htmlspecialchars(json_encode($data), ENT_QUOTES, 'UTF-8').'" data-action="render_referral_payment_details"> <span>' . $value . '</span> <p>';
                                //   ob_start();
                                     ?>
                                     <!-- <div class="wa-modal-overlay referrals-payment-details" id="waModalOverlay">
                                     </div> -->
                                     <?php
                                //   $end .= ob_get_clean();
                                // }
                                if (!empty($value)) {
                                  if($value == 'Refunded'){
                                    $refundForm = self::$forms['refund_form'];
                                    $refundFormFields = $refundForm['fields'];
                                    $args = array(
                                      'status' => 'active',
                                      'field_filters' => array (
                                        array(
                                          'key' => $refundFormFields['reference_id'],
                                          'value' => $id
                                        ),
                                      ),
                                    );
                                    $refund_entries = GFAPI::get_entries($refundForm['id'] , $args);
                                    if(!empty($refund_entries)){
                                        $start = '<div id="tooltip">';
                                        $end = '<span class="tooltip-text cs-tooltip wa-refund-tooltip ">Staff Initiated : '.$refund_entries[0][$refundFormFields['staff_initiated']].' <br> Refund Reason : '.$refund_entries[0][$refundFormFields['refund_reason']].'</span>
                                        </div>';
                                      }
                                  }
                                } else{
                                  $value = "Awaiting Deposit";
                                }
                                if ($value == 'No') {
                                  $value = "Awaiting Deposit";
                                }
                                if ($payment_status) {
                                  $fee   = 200;
                                  $total = $total + $fee;
                                }
                              }
                            break;
                            case "paid_amount" :
                              if ($payment_status) {
                                $fee   = 200;
                                $total = $total + $fee; 
                                $value = "$".$fee;
                              }
                            break;
                            case "email" :
                              $value = $e[$lFormFields[strtolower($column)]];
                              $start = "<a href="."mailto:".$value."><u>";
                              $end = "</u></a>";
                            break;
                            case "assignee" :
                              $value = !empty($e[$lFormFields[strtolower($column)]]) ? $e[$lFormFields[strtolower($column)]] : $e[$lFormFields['dr_name']] ;
                            break;
                            case "referral_letter" :
                              $upload_dir = wp_upload_dir();
                              $file_url = $e[$lFormFields[strtolower($column)]];
                              $parsed_url = parse_url($file_url);
                              $file_path = str_replace($upload_dir['baseurl'], $upload_dir['basedir'], $file_url);
                              if (file_exists($file_path)) {
                                $start = "<a href='".$file_url."' target='_blank'><u>";
                                $value = '<img src="'.get_home_url().'/wp-content/uploads/2023/10/letter-view.png" alt="Referral Letter" style="max-width:50%;">';
                                $end =  "</u></a>";
                              }
                            break;
                            case "payment_date" :
                              if(!empty($e[$lFormFields[$column]])) {
                              $value = date('d/m/Y', strtotime($e[$lFormFields[$column]]));
                              $start = '<div id="tooltip">';
                              
                              $end = '<span class="tooltip-text cs-tooltip">'.date('d/m/Y h:iA', strtotime($e[$lFormFields[$column]])).'</span>
                              </div>';
                              }
                            break;
                            case "resend_payment_request" :
                              if($referral_status && !$payment_status){
                                $value = "<a href='' data-id='".$id."' data-email='".$email."' data-action='resend_referral_payment_request'><button class='resend-payment-request'> Resend </button></a>";
                              }
                            break;
                            case "booking_status" :
                              if($referral_status ){
                                $value = !empty($e[$lFormFields[strtolower($column)]]) ? $e[$lFormFields[strtolower($column)]] : "Not Booked";
                                if( $payment_status ) {
                                  $disabled = "";
                                  $style = "cursor:pointer;";
                                }else {
                                  $disabled = "disabled";
                                  $style = "opacity:0.5;";
                                }
                                if(gform_get_meta($id, 'hard_deleted_pdf')){
                                  $disabled = "disabled";
                                  $style = "opacity:0.5;";
                                }
                                $class = (str_replace(" ","-", strtolower($value)));
                                $start = "<a href='' data-id='".$id."' data-status='".$value."' data-action='book_the_entry'><button style='$style' $disabled class='booking-status $class' title='Click here to change the appointment status'>";
                                $end = "</button></a><div class='loader'></div>";
                              }
                            break;
                            case "refund" :
                              if($referral_status && $payment_status){
                                $value = "<a href='".get_home_url()."/refund-payment/?data-id=$id&_token=".md5($id)."&referral_type=adult_' data-id='".$id."'><button class='cs-refund-payment'> Refund </button></a><div class='loader'></div>";
                              }
                            break;
                            case "re_assign" :
                              if(strtolower($e[$lFormFields['referral_status']]) == 'requested' || ($e[$lFormFields['reassign_needed']] == 'No' && $e[$lFormFields['referral_status']] = 'Accepted')){
                                $value = "<a href='".get_home_url()."/reassign-request/?or_s=1&_e_id=".$parentId."' data-id='".$parentId."'><button class='cs-reassign'> Re Assign </button></a><div class='loader'></div>";
                              }
                            break;
                            case "notify_patient" :
                              if(!$referral_status){
                                $value = "<a href='' data-id='".$id."' data-force='".$parent[$rFormFields['patient_notified']]."' class='notify-patient'><button class='cs-notify-patient'> Notify Patient </button></a><div class='loader'></div>";
                              }
                            break;
                            case "charge_stored_card":
                              $drName             = !empty($e[$lFormFields['assignee']]) ? $e[$lFormFields['assignee']] : $e[$lFormFields['dr_name']];
                              $stripe_customer_id = gform_get_meta($e['id'], 'stripe_customer_id');
                              $stripe_payment_id  = gform_get_meta($e['id'], 'stripe_payment_id');
                              $dr_arr             = ['Dr Varun Sharma', 'Dr Lewis Walker'];
                              if( $payment_status == 'Paid' && $referral_status == 'Accepted' && in_array($drName, $dr_arr, true) && strtolower($e[$lFormFields['booking_status']]) == 'booked' && strtolower($e[$lFormFields['card_details']]) == 'yes'){
                                 $value = '<button type="button" class="stripe-pay-btn" data-id="' . $e['id'] . '" data-action="stripe_repayment_modal">Process Charge</button>';
                                ob_start();
                                ?>
                                <div class="wa-modal-overlay" id="waModalOverlay">
                                </div>
                                <?php
                                $end .= ob_get_clean();
                              }  
                              else if 
                                ($payment_status == 'Paid' && $referral_status == 'Accepted' && in_array( $drName, $dr_arr ) && strtolower($e[$lFormFields['booking_status']]) == 'booked' && ( !empty($stripe_customer_id) && !empty($stripe_payment_id) ) ){
                                $value = '<button type="button" id="card-btn" class="stripe-pay-btn" data-id="' . $e['id'] . '" data-action="stripe_repayment_modal">Add/Update Card</button>';
                                ob_start();
                                ?>
                                <div class="wa-modal-overlay" id="waModalOverlay">
                                </div>
                                  <?php
                                $end .= ob_get_clean();
                              }                          
                            break;
                            default :
                            $value = $e[$lFormFields[str_replace(" ", "_", strtolower($column))]];
                          }
                          // echo "<td class=" .str_replace(" ", "_", strtolower($column)).">$i".$start.ucwords(ucfirst($value)).$end."</td>";

                          echo '<td class="' . str_replace(" ", "_", strtolower($column)) . '" data-th="' . str_replace("_", " ", strtoupper($column)) . '">' . $i . $start . ucwords(ucfirst($value)) . $end . '</td>';
                        }
                        ?>
                      </tr>
                    <?php
                    $index++;
                  }
                  ?>
                    <tr>
                      <td colspan="<?php echo count($report_columns)-1?>" style="text-align:right;">Sub Total</td>
                      <td><?php echo "$".number_format($total); ?></td>
                    </tr>
                    <tr>
                      <?php if($_GET['c_page'] == $pageEnd): ?>                        
                      <td colspan="<?php echo count($report_columns)-1?>" style="text-align:right;">Grand Total</td>
                      <?php
                      foreach( $totalEntries as $paidEntry ){
                        strtolower($paidEntry[$lFormFields['payment_status']]) == 'paid' && strtolower($paidEntry[$lFormFields['referral_status']]) == 'accepted' ? $fullTotal += 200 : 0;
                      }                        
                      ?>
                      <td><?php echo "$".number_format($fullTotal) ; ?></td>
                      <?php endif; ?>
                    </tr>
                  <?php
                } else {
                  echo "<tr><td colspan=".count($report_columns)." >No data found</td></tr>";
                }
              ?>
            </tbody>
          </table>
          <div class="update-loader" id="card-update-loader" style="display:none;">
            <div id="card-spinner"></div>
          </div>
        </div>
        <div class="total-count"><?php echo empty($_GET) ? 'Total Accepted Referrals' : 'Total Referrals' ?> <?php echo count($totalEntries) - $skipped ;?> ( Total Accepted on this page <?php echo $totalAccepted; ?> )</div>
      </div>
    </div>
  </div>
  <?php 
    do_action('right_side_menu');
  ?>
 
  <!-- <div class="image-wrap">
    <div class="image-logo">
    <img src="<?php //echo plugin_dir_url(__FILE__)?>images1/UI-mockup-image-2.png" alt="">    </div>
    <div class="need-support">
    </div>
  </div>
</div> -->

  <div class="notes-modal">
    <div id="modelContainer" class="model-container wa-notes-model">
      <div class="model-content">
        <div class='model-close'>
          <p>Add Notes Here</p>
          <button type="button" class="close-btn" data-dismiss="modal" aria-label="Close">
            <!-- <span aria-hidden="true"></span> -->
            &times;
          </button>
        </div>
      </div>
        <textarea id="patient-notes" rows="5" cols="30"></textarea>
        <br>
        <button id="submitButton" >Submit</button>
    </div>
  </div>
  <div class="resend-payment-notification">
    <div id="modelContainer" class="model-container resend-email">
      <div class="model-content">
        <div class='model-close'>
          <p>Resend Payment Notification</p>
          <button type="button" class="close-btn" data-dismiss="modal" aria-label="Close">
            <!-- <span aria-hidden="true"></span> -->
            &times;
          </button>
        </div>
      </div>
        <textarea id="patient-notes" rows="5" cols="30"></textarea>
        <br>
        <button id="resend-btn" >Send</button>
    </div>
  </div>
</div>
<?php

// Generate pagination HTML
$html = "<div class='pagination'>";
if ($current_page > 1) {
  $html .= "<a href='".$this->paginationPageUrl(1)."'>&laquo; First</a>";
  $html .= "<a href='".$this->paginationPageUrl($current_page - 1)."'>Previous</a>";
}
if ($pageStart > 1) {
  $html .= "<a href='".$this->paginationPageUrl(1)."'>1</a>";
  if ($pageStart > 2) {
    $html .= "<span>...</span>";
  }
}
for ($i = $pageStart; $i <= $pageEnd; $i++) {
  if ($i == $current_page) {
    $html .= "<span class='current'>$current_page</span>";
  } else {
    $html .= "<a href='".$this->paginationPageUrl($i)."'>$i</a>";
  }
}
if ($pageEnd < $totalPages) {
  if ($pageEnd < $totalPages - 1) {
    $html .= "<span>...</span>";
  }
  $html .= "<a href='".$this->paginationPageUrl($totalPages)."'>$totalPages</a>";
}
if ($current_page < $totalPages) {
  $html .= "<a href='".$this->paginationPageUrl($current_page + 1)."'>Next</a>";
  $html .= "<a href='".$this->paginationPageUrl($totalPages)."'>Last &raquo;</a>";
}

// Add Jump To option
$html .= "<form method='get' action=''>";
$html .= "<select name='c_page' onchange='this.form.submit()'>";
for ($i = 1; $i <= $totalPages; $i++) {
  $html .= "<option value='$i' " . ($i == $current_page ? "selected" : "") . ">$i</option>";
}
$html .= "</select>";
$html .= "<noscript><input type='submit' value='Go'></noscript>";
$html .= "</form>";
$html .= "</div>";

echo $html;

$items = range(($offset + 1), min(($offset + $itemsPerPage), $totalItems));  
?>
  </div>
</div>