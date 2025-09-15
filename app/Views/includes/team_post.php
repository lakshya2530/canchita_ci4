<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<?php // print_r($postDatas); die;
$model_league = new league_model();
foreach($postDatas as $postData){
$onlymeClass = NULL;
$user_id = $postData->user_id;
$share_id = $postData->id;
$post_id = $postData->post_id;
$userInfo = $this->db->select('name,image')->get_where('user',array('u_id'=>$postData->san_user))->row();
//$userInfoShare = $this->db->select('name,image')->get_where('user',array('u_id'=>$postData->san_user))->row();
$postDataAttach = $this->db->select('*')->get_where('lac_post_image',array('post_id'=>$post_id))->result();
$path = ($userInfo->image) ? base_url('assets/users_pic/'.$userInfo->image) : base_url('assets/users_pic/noi.jpg');
if($postData->postType=='public'){
$postType = "Public";
}
else if($postData->postType=='friend'){
$postType = "Friends";
}
else if($postData->postType=='onlyme'){
$postType = "Only me";
	if($this->session->userdata('u_id')==$user_id){
		$onlymeClass= "showOnlyme";
	}
	else{
		$onlymeClass= "hideOnlyme";
	}
}else if($postData->postType=='alert'){
	$onlymeClass = "Alert";
    $postType = "Alert";
}

 
if($onlymeClass == 'Alert'){
	if(!in_array($this->session->userdata('u_id'), explode(',', $postData->reciever)) && $postData->san_user !=  $this->session->userdata('u_id') ){ 
		continue; 
	}
}


$dateTime = explode(' ',$postData->san);
$time = $dateTime[1];

 ?>
<div class="newchampion <?=$onlymeClass;?>" id="post_<?=$post_id;?>">
    <div class="userimg">
        <img src="<?=$path;?>" alt="team">
    </div>
    <div class="limited_league" style="position:relative;">
        <?php if($this->session->userdata('u_id')==$user_id){ 
				if($postData->type=='post'){
				?>
        <div class="posteditdel"><a href="javascript:void(0);" onclick="openPop(<?=$post_id;?>);"><img
                    src="<?=base_url('assets/images/dropdwn.png');?>" class="posteditdelimg" alt="dropdwn" /></a>
            <div class="openeditdel ed_<?=$post_id;?>">
                <ul>
                    <li><a href="javascript:void(0);"
                            onclick="editPost(<?=$post_id;?>);"><?php echo $this->lang->line('Edit_Post');?></a></li>
                    <li><a href="javascript:void(0);"
                            onclick="deletePost(<?=$post_id;?>);"><?php echo $this->lang->line('Delete');?></a></li>
                </ul>
            </div>
        </div>
        <?php } } ?>
        <div class="limited">
            <?php if($postData->type=='post'){ ?>
            <span><?=ucwords($userInfo->name);?></span>
            <!-- <span><a href="?=base_url('users/userProfile/'.$user_id);?>">?=ucwords($userInfo->name);?></a></span> -->
            <?php } else if($postData->type='share'){
	$userInfoShare = $this->db->select('name,image')->get_where('user',array('u_id'=>$postData->user_id))->row();
				   ?>
            <span><a href="<?=base_url('users/userProfile/'.$postData->san_user);?>"
                    style="margin-right:0px;"><?=ucwords($userInfo->name);?></a></span><span>Shared</span><span><a
                    href="<?=base_url('users/userProfile/'.$user_id);?>"
                    style="margin-right:0px;"><?=ucwords($userInfoShare->name)."'s";?></a></span><span><?php echo $this->lang->line('Post');?></span>
            <?php } ?>
            <span><?php echo date('g:i A',strtotime($time)); ?></span>
            <span>-</span>
            <span><?=$postType;?></span><br />
            <span><?=date('F d, Y',strtotime($dateTime[0]));?></span>
        </div>
        <?php //if($postData->type=='post'){ ?>
        <p id="edit_area_<?=$post_id;?>" class="hidejoin writeyourmessage"><textarea
                style="border:#ddd solid 1px; margin-bottom:5px;"
                id="edit_txt_<?=$post_id;?>"><?=$postData->post_content; ?></textarea>
            <button onclick="editPostSubmit(<?=$post_id;?>);"
                class="post"><?php echo $this->lang->line('Done');?></button>&nbsp;&nbsp;&nbsp;<button
                onclick="cancelPostSubmit(<?=$post_id;?>);"
                class="post"><?php echo $this->lang->line('Cancel');?></button>
            <?php //} else if($postData->type=='share'){ ?>

            <?php //} ?>
            <br /><br />
            <?php if($postDataAttach){ ?>

        <div class="gallery_<?= $post_id; ?> galleryView">

            <?php   foreach($postDataAttach as $postAttach){ 
						  if($postAttach->media_type=='image'){ 
					?>
            <a href="<?= base_url('assets/uploads/' . $postAttach->image_name); ?>">
                <img src="<?= base_url('assets/uploads/' . $postAttach->image_name); ?>" alt="" title="" width="300px"
                    height="169px" />
            </a>



            <?php }  }?>
        </div>
        <script>
        (function() {
            var $gallery = new SimpleLightbox('.gallery_<?= $post_id; ?> a', {});
        })();
        </script>
        <?php foreach($postDataAttach as $postAttach){
				 if($postAttach->media_type=='video'){ ?>
        <OBJECT ID="MediaPlayer" WIDTH="300" HEIGHT="200" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95"
            STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject">
            <PARAM NAME="FileName" VALUE="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"><EMBED
                TYPE="application/x-mplayer2" SRC="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"
                NAME="MediaPlayer" WIDTH="200" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0"
                autostart="0"></EMBED>
        </OBJECT>
        <?php }}} ?>
        </p>
        <p id="show_area_<?=$post_id;?>" style="word-break:break-all;">
            <?php if($postData->type!='post'){ ?>
            <?php echo parse_smileys($postData->share_msg,base_url('assets/images/smileys')); ?><br />
            <?php } ?>

            <?php if($postData->post_type=='alert') { 
						 echo "<b style='color:red'>".$this->lang->line('Alert')."</b>&nbsp;&nbsp;&nbsp;".parse_smileys($postData->post_content,base_url('assets/images/smileys')); //by shyam
					 } else {
						 echo parse_smileys($postData->post_content,base_url('assets/images/smileys')); 
					 } ?><br />

            <?php if($postData->location){ ?><span
                style="background:#ddd; border-radius:2px; padding:0px; margin:0px 2px 0px 2px; font-size:12px;">&nbsp;-at
                <?=$postData->location."<br/>";?></span> <?php } ?>
            <br />
            <?php if($postDataAttach){ foreach($postDataAttach as $postAttach){ if($postAttach->media_type=='image'){ ?>
            <!-- <img class="imgwtd" src="<?=base_url('assets/uploads/'.$postAttach->image_name);?>" width="100px" height="100px" alt="image"/> -->
            <?php } else if($postAttach->media_type=='video'){ ?>
            <!-- 	<OBJECT ID="MediaPlayer" WIDTH="300" HEIGHT="200" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95" STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject"><PARAM NAME="FileName" VALUE="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"><EMBED TYPE="application/x-mplayer2" SRC="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>" NAME="MediaPlayer" WIDTH="200" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" autostart="0"></EMBED></OBJECT> -->
            <?php }}}
					$like		= $model_league->get_like($post_id);
					$self_like 	= $model_league->check_self_like($post_id);
				   ?>
        </p>
        <div class="likesharecomment">
            <?php if($postData->type=='post'){ ?>
            <div class="like" id="like_<?php echo $post_id; ?>">
                <? if($self_like=='no') {?>
                <a href="javascript:void(0);"
                    onClick="post_like(<?php echo $post_id;?>,<?php echo $user_id;?>,'like_<?php echo $post_id; ?>');">
                    <img src="<?php echo base_url();?>assets/images/like1.png"
                        alt="like" /><?php echo $this->lang->line('Like');?></a>
                <? } else {?>
                <a href="javascript:void(0);"
                    onClick="post_unlike(<?php echo $post_id;?>,<?php echo $user_id;?>,'unlike_<?php echo $post_id; ?>');">

                    <img src="<?php echo base_url();?>assets/images/like1.png"
                        alt="unlike" /><?php echo $this->lang->line('Unlike');?></a>
                <? }?>
            </div>
            <div class="count" style="float:left;margin-top:3px;" id="count_like<?php echo $post_id;?>">
                <?php echo count($like);?></div>
            <?php /* ***work done for remove share button from comment section by shyam start*** ?>
            <div class="comm"><img src="<?php echo base_url()?>assets/images/comment1.png" alt="comment"><a
                    href="javascript:void(0);">Comment</a></div>
            <div class="share"><img src="<?php echo base_url()?>assets/images/share.png" alt="share"><a
                    href="javascript:void(0);" onclick="sharepost(<?=$post_id;?>)">Share</a></div>
            <?php //***work done for remove share button from comment section by shyam end*** */ ?>
            <?php } else if($postData->type=='share') {
					$likeShare			= $model_league->get_likeShare($share_id);
					$self_share_like 	= $model_league->check_self_likeShare($share_id);					
					 ?>
            <div class="like" id="likeShare_<?php echo $share_id; ?>">
                <? if($self_share_like=='no') {?>
                <a href="javascript:void(0);"
                    onClick="post_likeShare(<?php echo $share_id;?>,<?php echo $user_id;?>,'likeShare_<?php echo $share_id; ?>');">
                    <img src="<?php echo base_url();?>assets/images/like1.png"
                        alt="like" /><?php echo $this->lang->line('Like');?></a>
                <? } else {?>
                <a href="javascript:void(0);"
                    onClick="post_unlikeShare(<?php echo $share_id;?>,<?php echo $user_id;?>,'unlikeShare_<?php echo $share_id; ?>');">

                    <img src="<?php echo base_url();?>assets/images/like1.png"
                        alt="like" /><?php echo $this->lang->line('Unlike');?></a>
                <? }?>
            </div>
            <div class="count" style="float:left;margin-top:3px;" id="count_likeShare<?php echo $share_id;?>">
                <?php echo count($likeShare);?></div>
            <?php /* ***work done for remove share button from comment section by shyam start*** ?>
            <div class="comm"><img src="<?php echo base_url()?>assets/images/comment1.png" alt="comment"><a
                    href="javascript:void(0);">Comment</a></div>
            <div class="share"><img src="<?php echo base_url()?>assets/images/share.png" alt="share"><a
                    href="javascript:void(0);" onclick="sharepost(<?=$post_id;?>)">Share</a></div>
            <?php //***work done for remove share button from comment section by shyam end*** */ ?>
            <?php } ?>
        </div>
        <?php if($postData->type=='post'){ ?>
        <div class="commentsList" id="commentsList<?=$post_id;?>">
            <?php $comments = $model_league->get_post_comment($post_id); //print_r($comments);
				  if($comments){
				  foreach($comments as $comment){
				  $commentUserInfo = $model_league->getuserinfo($comment->user_id); 
				  $pathcommentUserImage = ($commentUserInfo[0]->image) ? base_url('assets/users_pic/'.$commentUserInfo[0]->image) : base_url('assets/users_pic/noi.jpg');
				   ?>
            <div class="subpost" style=" margin-left:0px; width:99%;">
                <div class="newchampion">
                    <div class="userimg1">
                        <img src="<?=$pathcommentUserImage;?>" alt="user">
                    </div>
                    <div class="limited_league">
                        <div class="limited">
                         <?=ucwords($commentUserInfo[0]->name);?> 
                            <!-- <a href="?=base_url('users/userProfile/'.$comment->user_id);?>">?=ucwords($commentUserInfo[0]->name);?></a> -->
                            <!-- <span>Great!!</span>-->
                        </div>
                        <p style="word-break:break-all;">
                            <?php echo parse_smileys($comment->comment,base_url('assets/images/smileys')); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php } } ?>
        </div>
        <div class="postyoucmn">
            <?php $attributes = array('name' => 'shareval','class'=>'form-horizontal','id'=>'','method'=>'post');
						echo form_open_multipart('',$attributes); ?>
            <input type="text" class="selinp" placeholder="<?php echo $this->lang->line('Write_comment');?>"
                name="commentOnPost" id="<?=$post_id?>" autocomplete="off" />
            <input type="hidden" value="<?=$post_id;?>" name="post_id" id="post_id" />
            <input type="hidden" value="<?=$this->uri->segment(2);?>" name="team_id" id="team_id" />
            <?php echo form_close(); ?>
        </div>
        <?php } else if($postData->type=='share') { ?>
        <div class="commentsList_share" id="commentsListShare<?=$share_id;?>">
            <?php $commentsShare = $model_league->get_post_comment_Share($share_id); //print_r($comments);
				  if($commentsShare){
				  foreach($commentsShare as $comment){
				  $commentUserInfo = $model_league->getuserinfo($comment->user_id); 
				  $pathcommentUserImage = ($commentUserInfo[0]->image) ? base_url('assets/users_pic/'.$commentUserInfo[0]->image) : base_url('assets/users_pic/noi.jpg');
				   ?>
            <div class="subpost" style=" margin-left:0px; width:99%;">
                <div class="newchampion">
                    <div class="userimg1">
                        <img src="<?=$pathcommentUserImage;?>" alt="user">
                    </div>
                    <div class="limited_league">
                        <div class="limited">
                             <?=ucwords($commentUserInfo[0]->name);?> 
                            
                        </div>
                        <p style="word-break:break-all;">
                            <?php echo parse_smileys($comment->comment,base_url('assets/images/smileys')); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php } } ?>
        </div>
        <div class="postyoucmn">
            <?php $attributes = array('name' => 'shareval','class'=>'form-horizontal','id'=>'','method'=>'post');
						echo form_open_multipart('',$attributes); ?>
            <input type="text" class="selinp" placeholder="Write a comment..." name="commentOnSharePost"
                id="<?=$share_id;?>" autocomplete="off" />
            <input type="hidden" value="<?=$share_id;?>" name="share_id" id="share_id" />
            <input type="hidden" value="<?=$this->uri->segment(2);?>" name="team_id" id="team_id" />
            <?php echo form_close(); ?>
        </div>
        <?php } ?>
    </div>
</div>
<?php } ?>

<script>
$(document).ready(function() {
    $('input').keypress(function(e) {
        var inputName = $(this).attr('name');
        if (e.which == 13 && (inputName == 'commentOnPost' || inputName ==
                'commentOnSharePost')) { //alert('Gajendra'); return false;
            var p_id = $(this).attr('id');
            var comment = $(this).val().trim();
            if (comment === null || comment === '') {
                $(this).val('');
                return false;
            } else {
                if (inputName == 'commentOnPost') {
                    $.ajax({
                        url: '<?php echo base_url("league/commentOnPost"); ?>',
                        type: 'POST',
                        data: {
                            post_id: p_id,
                            commentOnPost: comment
                        },
                        success: function(res) {
                            $('#commentsList' + p_id).html(res);
                        }
                    });
                } else {
                    $.ajax({
                        url: '<?php echo base_url("team/commentOnSharePost"); ?>',
                        type: 'POST',
                        data: {
                            share_id: p_id,
                            commentOnSharePost: comment
                        },
                        success: function(res) {
                            $('#commentsListShare' + p_id).html(res);
                        }
                    });
                }
                e.preventDefault();
                $(this).val('');
            }
        }
    });
});
</script>