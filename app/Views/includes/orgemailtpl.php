<div style="width:600px;background: none repeat scroll 0 0 #FAFAFA; padding:0px 0px 0px 0px; margin:0px; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; border: 1px solid #DDDDDD;">
  <div style="display:block; text-align:center; background:#fff; margin:0px; padding:0px;"><img src="<?php echo base_url('assets/images/emaillogo.jpg');?>" width="100%" height="111" alt="emaillogo" />
  </div>
  <div style="background:#26831e; padding:7px 0px 7px 10px; margin:0px; font-size:14px; font-weight:bold; color:#fff;">Registration At Lacanchita 
  </div>
  <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">Hello&nbsp;<?= ucfirst($udata['uname']).','; ?></p>
  <p style="display:block; padding:0px 0px 0px 10px; margin:0px;">
    Your organization &nbsp; <?=strtoupper($udata['oname']);?> &nbsp;has been registered succesfully.You can now create your favorite teams and leagues in LaCanchita.

  <p style="display:block; padding:0px 0px 0px 10px; margin:0px;margin-top: 20px;">  *Note: this e-mail was sent automatically, please, do not reply to it.</p>

  <div style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">Lacanchita Team
  </div>
  <div style="display:block; margin:10px 0px 0px 0px; padding:10px; background:#26831e; color:#fff; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; text-align:center;"> &copy; Copyright <?= date('Y'); ?>, Lacanchita. All rights reserved.
  </div>
</div>
