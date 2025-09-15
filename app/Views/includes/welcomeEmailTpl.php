<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<div style="width:600px;background: none repeat scroll 0 0 #FAFAFA; padding:0px 0px 0px 0px; margin:0px; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; border: 1px solid #DDDDDD;">
	<div style="display:block; text-align:center; background-color:#fff; margin:0px; padding:0px; background-image:url('<?=base_url('assets/images/emaillogo.jpg');?>'); background-size:cover; background-repeat:no-repeat; background-position:center; height:200px;">
		<img alt="img" src="<?=base_url('assets/images/emaillogo.jpg');?>" width="100%" height="200" style="opacity: 0;" />
	</div>
	<div style="background:#26831e; padding:7px 0px 7px 10px; margin:0px; font-size:14px; font-weight:bold; color:#fff;">
		<?php echo $this->lang->line('Registration_At_Canchita'); ?>
	</div>
	<p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">
		<?php echo $this->lang->line('hi'); ?>&nbsp;<?= ucfirst($udata['name']).','; ?>
	</p>
	<p style="display:block; padding:0px 0px 0px 10px; margin:0px;">
		<?php echo $this->lang->line('thankyou_for_creating'); ?> <?php echo $this->lang->line($udata['type']); ?> <?php echo $this->lang->line('start_access_leagues_teams'); ?>
	</p>
	<?php $url=base_url()."site/varify_token?page=".$udata['token']; ?>
	<p style="display:block; padding:0px 0px 0px 10px; margin:0px;">
		<a href="<?=$url;?>" target="_blank"><?php echo $this->lang->line('click_here'); ?></a><?php echo $this->lang->line('to_verify_the_email'); ?>
	</p>
	<p style="display:block; padding:0px 0px 0px 10px; margin:0px;margin-top: 20px;">
		*<?php echo $this->lang->line('note_auto_email_noreply'); ?>
	</p>
	<div style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">
		Canchita <?php echo $this->lang->line('Team'); ?>
	</div>
	<div style="display:block; margin:10px 0px 0px 0px; padding:10px; background:#26831e; color:#fff; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; text-align:center;">
		&copy; <?php echo $this->lang->line('Copyright'); ?> <?= date('Y'); ?>, Canchita. <?php echo $this->lang->line('All_rights_reserved'); ?>
	</div>
</div>
