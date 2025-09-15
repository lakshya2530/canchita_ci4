<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>

<div style="width:600px;background: none repeat scroll 0 0 #FAFAFA; padding:0px 0px 0px 0px; margin:0px; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; border: 1px solid #DDDDDD;">
<div style="display:block; text-align:center; background-color:#fff; margin:0px; padding:0px; background-image:url('<?=base_url('assets/images/emaillogo.jpg');?>'); background-size:cover; background-repeat:no-repeat; background-position:center; height:200px;">
  <img alt="img" src="<?=base_url('assets/images/emaillogo.jpg');?>" width="100%" height="111" style="opacity: 0;"/>
  </div>
  <div style="background:#26831e; padding:7px 0px 7px 10px; margin:0px; font-size:14px; font-weight:bold; color:#fff;">Invitation At Canchita 
  </div>
  <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">Hello &nbsp;&nbsp;<?= ucfirst($udata['uname']).','; ?></p>
  <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">your default password :&nbsp;<?= $udata['pass']; ?></p>
  <p style="display:block; padding:0px 0px 0px 10px; margin:0px;">
    We are requested to join our <?=strtoupper($udata['lname']); ?>&nbsp;&nbsp;You can now create account using this
   link <a href="<?=$udata['link'];?>" target="_blank"> Click here </a>  to join my league as a Referee and access a leagues tournament. </p>
  <p style="display:block; padding:0px 0px 0px 10px; margin:0px;margin-top: 20px;">  *Note: this e-mail was sent automatically, please, do not reply to it.</p>

  <div style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;"><?=strtoupper($udata['oname']); ?><br><?=strtoupper($udata['lname']); ?>
  </div>
  <div style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">Canchita Team
  </div>
  <div style="display:block; margin:10px 0px 0px 0px; padding:10px; background:#26831e; color:#fff; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; text-align:center;"> &copy; Copyright <?= date('Y'); ?>, Canchita. All rights reserved.
  </div>
</div>
