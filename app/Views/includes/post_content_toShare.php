<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<style>
.shrediv{ width:100%; float:left; margin:0px; padding:0px;}
.shrediv span{ text-align:left; margin:0px; padding:0px;}
.imgcanter{ width:100%; float:left; text-align:left;}
.imgcanter img{float:left; margin:5px;}
</style>
<div class="shrediv">
<input type="hidden" name="post_id" value="<?php echo $postData->post_id;?>"/>
<input type="hidden" name="team_id" value="<?php echo $postData->team_id;?>"/>

<?php if($postData->post_content) { ?>
<span><?php echo $postData->post_content;?></span>
<?php } ?>
<?php if($postData->location){ ?>
<span style="background:#ddd; border-radius:2px; padding:0px; margin:0px 2px 0px 2px; font-size:12px;">&nbsp; -at <?=$postData->location;?> </span> <?php } ?>

<div class="imgcanter">
<?php foreach($postAttachData as $postAttach) { 
if($postAttach->media_type=='image'){
?>
	<img src='<?=base_url('assets/uploads/'.$postAttach->image_name);?>' width="100px" height="100px" alt="img">
<?php } else if($postAttach->media_type=='video') { ?>
<OBJECT ID="MediaPlayer" WIDTH="300" HEIGHT="200" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95" STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject"><PARAM NAME="FileName" VALUE="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"><EMBED TYPE="application/x-mplayer2" SRC="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>" NAME="MediaPlayer" WIDTH="200" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" autostart="0"></EMBED></OBJECT>
<?php } }?>
</div>

</div>