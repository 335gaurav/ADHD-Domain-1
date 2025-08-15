<style>
  .wa_upload_field{
    line-height: 1.3 !important;
  }
  
  .onboard_heading_desc{
    font-size: 13px;
    color: grey;
  }

  .onboard_short_bio{
    font-size: 13px;
    color: grey;
    font-weight: 100;
  }

  .clear_btn{
    width: 15% !important;
  }

  .onboard-dollar{
    padding-left: 30px !important;
  }

  div.account-menu-width{
    max-width: 335px !important;
  }

	ul.cs-account-menu-ul{
		margin-top: 4rem !important;
	}

	#main{
		padding-bottom: 0px !important;
	}

	/* div.welcome-page-menu{
		padding-bottom: 65px;
	} */

</style>

<?php

$clinic = new WAPsychiatryClinic();

$currentUser = wp_get_current_user();
if (empty($currentUser) || empty($currentUser->ID)) {
  return;
}

$entryId = get_user_meta($currentUser->ID, 'logs_entry_id', true);
if (empty($entryId)) {
	return;
}

$entry = GFAPI::get_entry($entryId);
if (is_wp_error($entry)) {
	return;
}

if (empty(self::$forms['logs_form']['fields'])) {
  return;
}

$lFormFields = self::$forms['logs_form']['fields'];

if(!current_user_can('receptionist')){
?>
<div class="row bsui h-100 height-auto">
	<div class="col-lg-2 h-100 height-auto px-0 account-menu-width">
		<div class="navbar-light h-100 height-auto">
			<div class="bg-light pt-5- h-100">
				<div class="d-flex justify-content-center nav mt-0 welcome-page-menu">
					<ul class="navbar-nav p-0 list-unstyled flex-lg-column flex-row flex-wrap cs-account-menu-ul" aria-labelledby="account_settings">
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-patient-dashboard <?php echo is_page('patient-welcome-page') ? 'active' : ''; ?>" href="/patient-welcome-page"><i class="fa fa-dashboard mr-1 fa-fw"></i>Dashboard</a>
						</li>
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-account <?php echo is_page('account') ? 'active' : ''; ?>" href="/account"><i class="fa fa-user mr-1 fa-fw"></i>Personal Details</a>
						</li>
						<?php //if(strtolower($entry[$lFormFields['card_details']]) === 'yes'){?>
						<!-- <li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-payment-details <?php //echo is_page('add-update-stripe-card') ? 'active' : ''; ?>" href="/add-update-stripe-card/"><i class="fa fa-address-card mr-1 fa-fw"></i>Add/Update Card</a>
						</li> -->
						<?php //} ?>
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-change-password" href="/billing-card-details"><i class="fa fa-address-card mr-1 fa-fw <?php echo is_page('billing-card-details') ? 'active' : ''; ?>"></i>My Card Details</a>
						</li>
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-change-password" href="/account/?type=change-password"><i class="fas fa-asterisk mr-1 fa-fw"></i>Change Password</a>
						</li>
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
						  <a class="nav-link text-decoration-none uwp-account-help <?php echo is_page('help') ? 'active' : ''; ?>" href="/help"><i class="fa fa-question mr-1 fa-fw"></i>Help</a>
						</li>
						<li class="nav-item m-0 p-0 list-unstyled mx-md-2 mx-2">
							<a class="nav-link text-decoration-none uwp-account-logout " href="<?php echo wp_logout_url('/wp-login.php'); ?>"><i class="fas fa-sign-out-alt mr-1 fa-fw"></i>Logout</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>