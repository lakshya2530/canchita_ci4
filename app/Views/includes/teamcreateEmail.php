<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<div
    style="width:600px;background: none repeat scroll 0 0 #FAFAFA; padding:0px 0px 0px 0px; margin:0px; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; border: 1px solid #DDDDDD;">
    <div style="display:block; text-align:center; background:#fff; margin:0px; padding:0px;"><img
            src="<?=base_url('assets/images/emaillogo.jpg');?>" width="100%" height="111" alt="img" />
    </div>
    <div
        style="background:#26831e; padding:7px 0px 7px 10px; margin:0px; font-size:14px; font-weight:bold; color:#fff;">
        <?php echo $this->lang->line('Registration_At_Canchita');?>
    </div>
    <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;"> <?= ucfirst($udata['tname']).','; ?>
    </p>
    <p style="display:block; padding:0px 0px 0px 10px; margin:0px;">
        <?php echo $this->lang->line('Your_team');?> &nbsp; "<?php echo strtoupper($udata['tname']);?>"&nbsp;
        <?php echo $this->lang->line('has_been_registered_successfully');?>.

    <p style="display:block; padding:0px 0px 0px 10px; margin:0px;margin-top: 20px;">
        *<?php echo $this->lang->line('Note');?> : <?php echo $this->lang->line('Note_this_e_mail_was');?></p>

    <div
        style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">
        <?php echo $this->lang->line('Canchita_Team');?>
    </div>
    <div
        style="display:block; margin:10px 0px 0px 0px; padding:10px; background:#26831e; color:#fff; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; text-align:center;">
        &copy; <?php echo $this->lang->line('Copyright');?> <?= date('Y'); ?>,
        <?php echo $this->lang->line('All_right_reserved');?>.
    </div>
</div>