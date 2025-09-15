<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<div class="crlgmtxtb">
	<h3>
		<?php echo $this->lang->line('Create_your_lacanchita_account');?>
		<p class="league_account"> <?php echo $this->lang->line('Already_have_an_account');?> </p>
		<a href="javascript:void(0)" class="login_btn" onclick="signin();"> <?php echo $this->lang->line('SIGN_IN');?> </a>  &nbsp;
		<a href="javascript:void(0);" id="facebook_signup_page1" class="facebook_btn">facebook</a>
	</h3>
	
	<div class="crlgmtxtb tabcrgfull_2 profile_section owe_mobile_width_inc owe_new_leauge">
		<p><label><?php echo $this->lang->line('Your_Name');?><font color="red">*</font></label>
		<input type="text" name="name" id="name" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('Enter_Name');?>" autocomplete="off" style="width: 66%;">              </p>
		<p><label><?php echo $this->lang->line('Your_Email');?><font color="red">*</font></label>
		<input type="text" name="email" id="email" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('Please_enter_email_id');?>" autocomplete="off" style="width: 66%;"></p>
		<p><label><?php echo $this->lang->line('Your_User_name');?><font color="red">*</font></label>
		<input type="text" name="username" id="unm" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('Enter_username');?>" autocomplete="off" style="width: 66%;"></p>
		<p><label><?php echo $this->lang->line('Password');?><font color="red">*</font></label>
		<input type="password" name="passwd" id="passwd" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('Please_enter_password');?>" autocomplete="off" style="width: 66%;">   </p>          
		<p><label><?php echo $this->lang->line('Confirm_Password');?><font color="red">*</font></label>
		<input type="password" name="confpasswd" id="confpasswd" placeholder="<?php echo $this->lang->line('Enter_confirm_password');?>" class="selinp inputwidth"  autocomplete="off" style="width: 66%;"></p>
	</div>
</div>

<script>
	$('#facebook_signup_page1').click(function(e) {
	 
		FB.login(function(response) {
			if(response.authResponse) {
				parent.location ='<?php echo base_url('facebook-login'); ?>'; //redirect uri after closing the facebook popup
			}
		},{scope: 'email,read_stream,publish_stream,user_birthday,user_location,user_work_history,user_hometown,user_photos'}); //permissions for facebook
	});
</script>
