<!--***work done for update inivitation mail by shyam start***-->
<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<div
    style="width:600px;background: none repeat scroll 0 0 #FAFAFA; padding:0px 0px 0px 0px; margin:0px; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; border: 1px solid #DDDDDD;">
    <div
        style="display:block; text-align:center; background-color:#fff; margin:0px; padding:0px; background-image:url('<?=base_url('assets/images/emaillogo.jpg');?>'); background-size:cover; background-repeat:no-repeat; background-position:center; height:200px;">
        <img src="<?=base_url('assets/images/emaillogo.jpg');?>" width="100%" height="111" alt="emaillogo"
            style="opacity: 0;" />
    </div>
    <div
        style="background:#26831e; padding:7px 0px 7px 10px; margin:0px; font-size:14px; font-weight:bold; color:#fff;">
        <?php echo $this->lang->line('Invitation_At_Canchita'); ?>
    </div>
    <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">
        <?php echo $this->lang->line('Hello'); ?>&nbsp;<?= ucfirst($udata['uname']).','; ?></p>



    <p style="display:block; padding:0px 0px 0px 10px; margin:10px 0px 0px 0px;">
        <?php echo $this->lang->line('invited_to_join_Canchita'); ?> <?= ucfirst($udata['tname']); ?>
        <?php echo $this->lang->line($udata['type']); ?>. <a href="<?=$udata['link'];?>" target="_blank">
            <?php echo $this->lang->line('click_here'); ?> </a>
        <?php echo $this->lang->line('to_join_and_start_particpating_in_leagues_and_teams'); ?>
    </p>

    <p style="display:block; padding:0px 0px 0px 10px; margin:0px;margin-top: 20px;">
        <?php echo $this->lang->line('mail_sent_automatically_do_not_reply'); ?></p>

    <div
        style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">
        <?=strtoupper($udata['cname']); ?><br><?=strtoupper($udata['tname']); ?>
    </div>
    <div
        style="display:block; font-family:Arial, Helvetica, sans-serif; font-size:11px;font-weight:bold; line-height:18px;  margin:40px 0px 0px 10px;">
        <?php echo $this->lang->line('Canchita_Team'); ?>
    </div>
    <div
        style="display:block; margin:10px 0px 0px 0px; padding:10px; background:#26831e; color:#fff; font-family:Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; text-align:center;">
        &copy; <?php echo $this->lang->line('Copyright'); ?> <?= date('Y'); ?>, Canchita.
        <?php echo $this->lang->line('All_rights_reserved'); ?>
    </div>
</div>
<!--***work done for update inivitation mail by shyam end***-->