<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<div class="crlgmtxtb">
	<h3>
		<?php echo $this->lang->line('Log_in_to_your_Lac');?>
		<p class="league_account"> <?php echo $this->lang->line('Not_registered_with');?>? </p>
		<a href="javascript:void(0)" class="login_btn" onclick="signup();"> <?php echo $this->lang->line('SIGN_UP');?> </a>  &nbsp;
		<a href="javascript:void(0);" id="facebook_signup_page_2" class="facebook_btn">facebook</a>
	</h3>
	<div class="crlgmtxtb tabcrgfull_2 profile_section owe_mobile_width_inc owe_new_leauge" style="width:100%;" >
		<p><label><?php echo $this->lang->line('Username_Email');?><font color="red">*</font></label>
		<input type="text" name="lemail" id="lemail" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('please_enter_username_email');?>" autocomplete="off" ></p>
		<p><label><?php echo $this->lang->line('Password');?><font color="red">*</font></label>
		<input type="password" name="lpasswd" id="lpasswd" class="selinp inputwidth" placeholder="<?php echo $this->lang->line('Please_enter_password');?>" autocomplete="off"></p>
	</div>
</div>
<script>
	$('#facebook_signup_page_2').click(function(e) {
	 
		FB.login(function(response) {
			if(response.authResponse) {
				parent.location ='<?php echo base_url('facebook-login'); ?>'; //redirect uri after closing the facebook popup
				 
			}
		},{scope: 'email,read_stream,publish_stream,user_birthday,user_location,user_work_history,user_hometown,user_photos'}); //permissions for facebook
	});
	$(window).keydown(function(event){
	if(event.keyCode == 13) {
	  event.preventDefault();
	  return false;
	}
  });
  
$('#lpasswd').keyup(function(event){	
	var formid=$(this).parents("form").attr("id");
	var keycode = (event.keyCode ? event.keyCode : event.which);
	common_function(formid,keycode);

});

$('#lemail').keyup(function(event){
		var formid=$(this).parents("form").attr("id");
		var keycode = (event.keyCode ? event.keyCode : event.which);
		common_function(formid,keycode);
		
});
		
		
function common_function(formid,keycode){
	if(keycode == 13){
				if(formid=='create_team'){
					$('#create_team').submit();//Trigger search button click event
				}else if(formid=='create-league'){
						$('#leagueSubmit').click();
				}
			}
}
</script>
