<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!--sign up popup starts-->
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<input type="hidden" value="<?php echo isset($lat_long)?$lat_long:''?>" id="center_lat_lon">

<div class="mp" id="ppsup">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb">
                    <a href="javascript:void(0)" onclick="model_close();" class="popup_close cl cl_bg"></a>
                    <div class="logbim">
                        <h1><?php echo lang('Sign_up_for_Lacanchita');?></h1>
                        <span class="or orbg"><?php echo lang('Connect_with');?></span>
                    </div>
                    <form id="signupstep1" method="post">
                        <div class="logbim logbim2">
                            <span id="signupfail" class="error"></span>
                            <p class="sn"><span class="facebook_login">
                                    <a href="javascript:void(0);">Facebook</a>
                                </span>
                            </p>
                            <label id="lod"></label>

                            <p class="sn"><span class="google_login">
                                    <a href="javascript:void(0);" style="color:white;">Google</a>
                                </span>
                            </p>
                            <label id="lod"></label>

                            <p class="sn"><span class="apple_login">
                                    <a href="javascript:void(0);" style="color:white;">Apple</a>
                                </span>
                            </p>
                            <div class="clearfix"></div>
                            <div class="l">
                                <div class="usrnm">
                                    <label><?php echo lang('Email');?>:<font color="red">*</font></label>
                                    <?php  if(!empty($udata)){?>
                                    <input class="ussel" type="text" id="email" name="email"
                                        value="<?php echo $udata['email'] ?>" />
                                    <?php }else{ ?>
                                    <input class="ussel" type="text" id="email" name="email"
                                        value="<?php echo set_value('user_name'); ?>" />
                                    <?php } ?>
                                    <span id="email_error" class="error"></span>
                                </div>
                            </div>
                            <div class="l">
                                <div class="usrnm" style="margin-bottom:8px;">
                                    <label><?php echo lang('Password');?>:<font color="red">*</font>
                                    </label>
                                    <input class="ussel" name="password" id="reg_password" type="password"
                                        autocomplete='off' />
                                    <input class="ussel" name="language" id="language" type="hidden"
                                        autocomplete='off' />
                                </div>
                            </div>
                            <div class="l">
                                <div class="usrnm" style="margin-bottom:20px;">
                                    <label><?php echo lang('Confirm_Password');?>:<font color="red">*
                                        </font></label>
                                    <input class="ussel" name="confirm_password" type="password" />
                                </div>
                                <!--<input class="ussel" name="uname" id="uname" type="hidden" />
                                <input class="ussel" name="teamid" id="teamid" type="hidden" />
                                <input class="ussel" name="uid" id="uid" type="hidden" />
                                <input class="ussel" name="role" id="role" type="hidden" />
                                <input class="ussel" name="tname" id="tname" type="hidden" />
                                <input class="ussel" name="from" id="from" type="hidden" />
                                <input class="ussel" name="cname" id="cname" type="hidden" />-->
                            </div>
                        </div>
                        <div class="usrnm usrnmbt">
                            <p class="mtp"><?php echo lang('Have_account');?><a href="javascript:void(0);"
                                    id="alreday_account"> <?php echo lang('SIGN_IN');?></a></p>
                            <!-- <p class="mtp" style="text-align:center;margin-bottom:15px;">
                                <?php echo lang('By_clicking_Create_Account');?>
                                <a href="<?php echo base_url('terms'); ?>" target="_blank"
                                    style="padding:0px;"><?php echo lang('Terms_of_Service')?></a>
                            </p> -->
                            <button type="submit" class="btn btn-red popup_submit_btn creat_account_btn"
                                style="margin-right:0px;"><?php echo lang('Create_Account');?> </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="ppotout">
    </div>
</div>
<!--sign up popup ends-->
<!--sign up step-2 popup starts-->
<?php $attributes = array('name' => 'signupstep2','class'=>'form-horizontal','id'=>'signupstep2','method'=>'post');
	echo form_open_multipart('site/signupStep2',$attributes); ?>
<!--by shyam-->
<input type="hidden" id="register_user_id" name="user_id" />

<input class="ussel" name="leagueId" id="leagueId" type="hidden" />
<input class="ussel" name="uid" id="uid" type="hidden" />
<input class="ussel" name="role" id="role" type="hidden" />
<?php  
  //***work done for create hidden variable for invitation and notification id by shyam start***
  if(!empty($uemail) && (!empty($teamid) || !empty($leagueId))){?>
<input class="invtcn" name="invtcn" type="hidden" value="1" />
<?php } 
  //***work done for create hidden variable for invitation and notification id by shyam end***
  ?>
<div class="mp" id="ppsupstep">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb">
                    <span class="error" id="step2failed"></span>
                    <a href="javascript:void(0)" id="close" onclick="model_close();" class="cl cl_bg"></a>
                    <div class="logbim">
                        <h1><?php echo lang('Complete_Your_Profile');?></h1>
                    </div>
                    <div class="logbim logbim2">
                        <div class="l">
                            <div class="usrnm">
                                <label><?php echo lang('Full_Name');?>:<font color="red">*</font></label>
                                <input class="ussel" type="text" placeholder="" id="name" name="name" />
                                <input class="ussel" name="teamid" id="teamid" type="hidden" />
                            </div>
                        </div>
                        <div class="l">
                            <div class="usrnm">
                                <label><?php echo lang('Username');?>:<font color="red">*</font></label>
                                <input id="ussel_username" class="ussel" type="text" placeholder="" name="uname" />
                                <span class="error" id="username_error"></span>
                            </div>
                        </div>
                        <div class="l">
                            <div class="usrnm" style="margin-bottom:20px;">
                                <label><?php echo lang('Date_of_Birth');?>:<font color="red">*</font>
                                </label>
                                <div class="calc">
                                    <input class="ussel" type="text" placeholder="" id="dobId" name="dob" readonly>
                                    <a href="javascript:void(0)" onclick="$('#dobId').datepicker('show')"
                                        class="cal_bg"></a>
                                </div>
                                <span class="error" id="doberror"></span>
                            </div>
                        </div>

                       <?php
function get_client_ip()
{
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    } else {
        $ipaddress = 'UNKNOWN';
    }
    return $ipaddress;
}

$PublicIP = get_client_ip();

// Safely fetch geo data
$jsonData = @file_get_contents("http://ipinfo.io/{$PublicIP}/geo");
$json     = $jsonData ? json_decode($jsonData, true) : [];

// Use null coalescing (??) to avoid undefined index error
$country     = $json['country'] ?? "IN";   // fallback India
$region      = $json['region']  ?? "Unknown Region";
$city        = $json['city']    ?? "Unknown City";
$coordinates = $json['loc']     ?? "0,0";

$res = explode(",", $coordinates);
?>


                        <input type="hidden" name="country" id="country"
                            value="<?php echo isset($country)?$country:''; ?>">
                        <input type="hidden" name="state" id="state" value="<?php echo isset($region)?$region:''; ?>">
                        <input type="hidden" name="city" id="city" value="<?php echo isset($city)?$city:''; ?>">
                        <input type="hidden" name="latitude" id="latitude"
                            value="<?php echo isset($res)?$res[0]:''; ?>">
                        <input type="hidden" name="longitude" id="longitude"
                            value="<?php echo isset($res)?$res[1]:''; ?>">
                        <input type="hidden" id="addressSignup" name="addressSignup" value="">




                        <label><?php echo lang('Address');?>:<font color="red">*</font></label>



                        <div class="addrss_view_signup" style=" float:right; padding:0px10px;">
                            <p id="add_view" class="league_city" style="color:#000;"><?php echo $city ;?>,
                                <?php echo $country ;?></p>
                            <p id="view_add_detail">
                                <a href="javascript:;"
                                    onclick="$('#form_add_detail').show(); $('#view_add_detail').hide();$('.loc_seach').hide();">
                                    <?php echo lang('If_not_in');?>
                                    <span
                                        id="add_view_link"><?php echo isset($city)&& isset($region)?$city.', '.$country:'';?></span>?</a>
                            </p>
                        </div>

                        <div id="form_add_detail" style="display:none;">
                            <div class="usrnm">
                                <input type="text" class="ussel" style="width:100% !important;" autocomplete="off"
                                    id="gelocation_address_signup"
                                    placeholder="<?php echo lang('Search_for_a_city');?>" name="address"
                                    value="<?php echo isset($country)&& isset($region)?$region.','.$country:'';?>"
                                    class="selinp city_search" />
                                <span class="error" id="signup_address"></span>
                                <div class="clearfix"></div>
                            </div>
                        </div>


                        <!-- <div class="l"> 
                            <div class="usrnm"> 
                                <input class="ussel" type="text" autocomplete="off" style="width:100% !important;"
                                    id="gelocation_address_signup" name="address" />
                                <span class="error" id="signup_address"></span>
                            </div>
                        </div> -->




                        <div class="l">
                            <div class="usrnm" style="margin-bottom:20px;">
                                <label><?php echo lang('Gender');?>:<font color="red">*</font></label>
                                <p style="float:left;width:100%;margin:0px;padding:0px;">
                                    <label
                                        style="float:left;margin-right:5px;"><?php echo lang('Male');?><input
                                            type="radio" name="gender" value="0"
                                            style="float:left;margin:3px 5px 0px 0px;" checked /></label>
                                    <label
                                        style="float:left;margin-right:5px;"><?php echo lang('Female');?><input
                                            type="radio" name="gender" value="1"
                                            style="float:left;margin:3px 5px 0px 0px;" /></label>
                                </p>
                                <span class="error" id="generror"></span>
                            </div>
                        </div>
                    </div>
                    <div class="usrnm usrnmbt">
                        <button type="submit" name="step2" value="<?php echo lang('step2');?>"
                            class="btn btn-red btnfull" style="margin-right:0px;">
                            <?php echo lang('Register');?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ppotout">
    </div>
</div>

<?php echo form_close(); ?>

<!--sign up step-2 popup ends-->

<!--sign up step-3 popup starts-->
<?php //$attributes = array('name' => 'signupstep2','class'=>'form-horizontal','id'=>'signupstep2','method'=>'post');
	//echo form_open_multipart('site/signupStep2',$attributes); ?>
<input type="hidden" id="register_user_id" name="user_id" />
<div class="mp" id="ppsupstepp">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb">
                    <span class="error" id="step2failed"></span>
                    <a href="javascript:void(0)" id="close" onclick="model_closed();" class="cl cl_bg"></a>
                    <div class="logbim">
                        <!-- <h1><?php //echo $this->lang->line('Please_confirm_your_email_address:');?></h1>-->
                        <h1><?php echo lang('Complete_Your_Profile:');?></h1>
                    </div>
                    <div class="logbim logbim2 ">
                        <p id="finalpopupmsg"></p>


                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="ppotout">
    </div>
</div>
<!--sign up step-3 popup ends-->

<!--Login popup starts-->


<div class="mp" id="loginppsup">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb">
                    <form id="login_form" method="post">
                        <input type="hidden" name="lang" value="<?php echo session()->get('lang'); ?>">
                        <a href="javascript:void(0)" onclick="model_close();" class="cl cl_bg"></a>
                        <div class="logbim">
                            <h1><?php echo lang('Welcome_Back');?></h1>
                            <h2 class="lgn"><?php echo lang('SIGN_IN_WITH');?></h2>
                        </div>
                        <div class="logbim logbim2">
                            <div class="login-inner-box">
                            <p class="sn"><span href="#" class="facebook_login">
                                    <a href="javascript:void(0);"><img width="20px" height="20px" src="<?php echo base_url('assets/images/facebook.png')?>">Facebook</a>
                                </span>
                            </p>

                            <p class="sn"><span class="google_login">
                                    <a href="javascript:void(0);" style="color:white;"><img width="20px" height="20px" src="<?php echo base_url('assets/images/google.png')?>">Google</a>
                                </span>
                            </p>

                            <p class="sn"><span class="apple_login">
                                    <a href="javascript:void(0);" style="color:white;"><img width="20px" height="20px" src="<?php echo base_url('assets/images/apple.png')?>">Apple</a>
                                </span>
                            </p>
                            </div>
                            <div class="clearfix"></div>
                            <label id="lod"></label>
                            <div class="l">
                                <div class="usrnm">
                                    <label><?php echo lang('Username_or_Email');?>: <font
                                            style="color:red;">*</font></label>
                                    <!--by shyam-->
                                   <input class="ussel" type="text" placeholder="" name="uname" id="username"
       value="<?php 
           if (!empty($user)) {
               echo esc($user['u_email']); 
           } elseif (get_cookie('rem_c')) { 
               echo esc(get_cookie('rem_c')); 
           } 
       ?>" />
<p class="user_cardiansal_error"></p>

                                </div>
                            </div>
                            <div class="l">
                                <div class="usrnm">
                                    <label><?php echo lang('Password');?>:<font style="color:red;">*</font>
                                    </label>
                                    <input class="ussel" type="password" placeholder="" name="pass" id="password" />
                                    <span class="error" id="loginfail"></span>
                                    <span class="errorpass_email"></span>
<p class="fp">
    <input type="checkbox" 
           id="rememberMe" 
           name="rememberMe"
           <?php if (get_cookie('rem_c')) : ?> checked <?php endif; ?> />
    &nbsp;<?= lang('remember_me'); ?>
</p>

                                    <p class="fp"><a href="javascript:void(0);"
                                            id="ffcl"><?php echo lang('Reset_your_Password');?>?</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="usrnm usrnmbt">
                            <!-- <p class="mtp"><?php echo lang('No_Account');?>?<a href="javascript:void(0);"
                                    id="splin"> <?php echo lang('SIGN_UP');?></a>
                                <a href="<?php echo base_url('terms'); ?>" target="_blank"
                                    style="padding:0px;"><?php echo lang('Terms_of_Service')?></a>
                            </p> -->
                            <button type="submit" id="loginId" class="btn btn-red popup_submit_btn"
                                style="margin-right:0px;margin-bottom:10px;"><?php echo lang('SIGN_IN');?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="ppotout">
    </div>
</div>


<!--login popup ends-->


<!--forgot password starts-->
<div class="mp" id="forgppp">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb">
                    <form id="reset_password_form" method="post">
                        <a href="javascript:void(0)" onclick="model_close();" class="cl cl_bg"></a>
                        <div class="logbim">
                            <h1><?php echo lang('Reset_Password');?>?</h1>
                        </div>
                        <div class="logbim logbim2" style="padding-bottom:30px;">
                            <p class="pd"><?php echo lang('Do_not_worry_we_will_send');?>.
                                <?php echo lang('Unless_you');?> <a href="javascript:void(0)"
                                    id="snsignin_1"><?php echo lang('remember');?>?</a></p>
                            <div class="l">
                                <div class="usrnm">
                                    <label><?php echo lang('Email_address');?>:</label>
                                    <input class="ussel" type="text" id="reset_password_input" name="uemail" />
                                    <span id="forgot_password_error" class="error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="usrnm usrnmbt">
                            <input type="submit" id="reset_password_btn"
                                value="<?php echo lang('Submit');?>" class="btn btn-red submit_btn" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="ppotout">
    </div>
</div>
<!--forgot password ends-->


<script>
$("#snsignin_1").click(function() {
    $('label[class*="error"]').text('');
});

jQuery(document).ready(function() {
    jQuery('#dobId').bind("cut copy paste", function(e) {
        e.preventDefault();
    });
});
</script>