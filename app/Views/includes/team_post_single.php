<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<?php
$model_league = new league_model();
$onlymeClass = NULL;

$user_id = $postData->user_id;
$post_id = $postData->post_id;
$path = ($userInfo->image) ? base_url('assets/users_pic/'.$userInfo->image) : base_url('assets/users_pic/noi.jpg');
if($postData->post_type=='public'){
$postType = "Public";
}
else if($postData->post_type=='friend'){
$postType = "Friends";
}
else if($postData->post_type=='onlyme'){
$postType = "Only me";
	if($this->session->userdata('u_id')==$user_id){
		$onlymeClass= "showOnlyme";
	}
	else{
		$onlymeClass= "hideOnlyme";
	}
}
$dateTime = explode(' ',$postData->post_time);
$time = $dateTime[1];

 ?>
              <div class="newchampion <?=$onlymeClass;?>" id="post_<?=$post_id;?>">
                <div class="userimg">
                  <img src="<?=$path;?>" alt="img">
                </div>
                <div class="limited_league" style="position:relative;">
				<?php if($this->session->userdata('u_id')==$user_id){ ?>
				<div class="posteditdel"><a href="javascript:void(0);" onclick="openPop(<?=$post_id;?>);"><img src="<?=base_url('assets/images/dropdwn.png');?>" class="posteditdelimg" alt="img"/></a>
				<div class="openeditdel ed_<?=$post_id;?>">
					  <ul>
					  	<li><a href="javascript:void(0);" onclick="editPost(<?=$post_id;?>);"><?php echo $this->lang->line('Edit_Post');?></a></li>
						<li><a href="javascript:void(0);" onclick="deletePost(<?=$post_id;?>);"><?php echo $this->lang->line('Delete');?></a></li>
					  </ul>
				</div>
				</div>
				<?php } ?>
                  <div class="limited">
				    <span><a href="javascript:void(0);"><?=ucwords($userInfo->name);?></a></span>
                    <span><?php echo date('g:i A',strtotime($time)); ?></span>
                    <span>-</span>
                    <span><?=$postType;?></span><br/>
					<span><?=date('F d, Y',strtotime($dateTime[0]));?></span>
                  </div>
				  <p id="edit_area_<?=$post_id;?>" class="hidejoin writeyourmessage"><textarea style="border:#ddd solid 1px; margin-bottom:5px;" id="edit_txt_<?=$post_id;?>"><?=$postData->post_content; ?></textarea>
				  <button onclick="editPostSubmit(<?=$post_id;?>);" class="post"><?php echo $this->lang->line('Done');?></button>&nbsp;&nbsp;&nbsp;<button onclick="cancelPostSubmit(<?=$post_id;?>);" class="post"><?php echo $this->lang->line('Cancel');?></button>
				  <br/><br/>
				  <?php if($postDataAttach){ foreach($postDataAttach as $postAttach){ if($postAttach->media_type=='image'){ ?>
				  <img class="imgwtd" src="<?=base_url('assets/uploads/'.$postAttach->image_name);?>" width="100px" height="100px" alt="img"/>
				  <?php } else if($postAttach->media_type=='video'){ ?>
				  		<OBJECT ID="MediaPlayer" WIDTH="300" HEIGHT="200" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95" STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject"><PARAM NAME="FileName" VALUE="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"><EMBED TYPE="application/x-mplayer2" SRC="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>" NAME="MediaPlayer" WIDTH="200" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" autostart="0"></EMBED></OBJECT>
				  <?php }}} ?>
				  </p>
                  <p id="show_area_<?=$post_id;?>" style="word-break:break-all;">
				  <?php echo parse_smileys($postData->post_content,base_url('assets/images/smileys')); ?><br/>
				  <?php if($postData->location){ ?><span style="background:#ddd; border-radius:2px; padding:0px; margin:0px 2px 0px 2px; font-size:12px;">&nbsp;-at <?=$postData->location."<br/>";?></span> <?php } ?>
				  <br/>
				  	<?php if($postDataAttach){ foreach($postDataAttach as $postAttach){ if($postAttach->media_type=='image'){ ?>
				  <img class="imgwtd" src="<?=base_url('assets/uploads/'.$postAttach->image_name);?>" width="100px" height="100px" alt="img"/>
				  <?php } else if($postAttach->media_type=='video'){ ?>
				  		<OBJECT ID="MediaPlayer" WIDTH="300" HEIGHT="200" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95" STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject"><PARAM NAME="FileName" VALUE="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>"><EMBED TYPE="application/x-mplayer2" SRC="<?php echo base_url('assets/uploads/'.$postAttach->video_name);?>" NAME="MediaPlayer" WIDTH="200" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" autostart="0"></EMBED></OBJECT>
				  <?php }}}
					$like		= $model_league->get_like($post_id);
					$self_like 	= $model_league->check_self_like($post_id);
				   ?>
				  </p>
                  <div class="likesharecomment">

                    <div class="like" id="like_<?php echo $post_id; ?>">
							 <? if($self_like=='no') {?>
							 <a href="javascript:void(0);" onClick="post_like(<?php echo $post_id;?>,<?php echo $user_id;?>,'like_<?php echo $post_id; ?>');">
	<img src="<?php echo base_url();?>assets/images/like1.png" alt="like"/><?php echo $this->lang->line('Like');?></a>
	<? } else {?>
	<a href="javascript:void(0);" onClick="post_unlike(<?php echo $post_id;?>,<?php echo $user_id;?>,'unlike_<?php echo $post_id; ?>');">
	
	<img src="<?php echo base_url();?>assets/images/like1.png" alt="unlike"/><?php echo $this->lang->line('Unlike');?></a>
	<? }?></div>
	<div class="count" style="float:left;margin-top:3px;" id="count_like<?php echo $post_id;?>" ><?php echo count($like);?></div>
                  <!--  <div class="comm"><img src="<?php echo base_url()?>assets/images/comment1.png" alt="comment"><a href="javascript:void(0);"><?php echo $this->lang->line('Comment');?></a></div>
                    <div class="share"><img src="<?php echo base_url()?>assets/images/share.png" alt="share"><a href="javascript:void(0);" onclick="sharepost(<?=$post_id;?>)"><?php echo $this->lang->line('Share');?></a></div>-->

                  </div>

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
							<img src="<?=$pathcommentUserImage;?>" alt="like">
						  </div>
						  <div class="limited_league">
							<div class="limited">
							  <a href="#"><?=ucwords($commentUserInfo[0]->name);?></a>
							 <!-- <span>Great!!</span>-->
							</div>
							<p style="word-break:break-all;"><?php echo parse_smileys($comment->comment,base_url('assets/images/smileys')); ?>
							</p>
						  </div>
						</div>
					  </div>
					 <?php } } ?>
				  </div>
                  <div class="postyoucmn">
				 <?php $attributes = array('name' => '','class'=>'form-horizontal','id'=>'','method'=>'post');
						echo form_open_multipart('',$attributes); ?>
					  <input type="text" class="selinp" placeholder="<?php echo $this->lang->line('Write_comment');?>" name="commentOnPost" id="<?=$post_id?>" autocomplete="off"/>
					  <input type="hidden" value="<?=$post_id;?>" name="post_id" id="post_id"/>
					  <input type="hidden" value="<?=$this->uri->segment(2);?>" name="team_id" id="team_id" />
	  			   <?php echo form_close(); ?>
				  </div>
              </div>
			</div>
			    
  <script>
   $(document).ready(function(){
	$('input').keypress(function (e) {
		var inputName = $(this).attr('name');
		if(inputName=='commentOnPost')
		{
			var p_id = $(this).attr('id');
			var comment = $(this).val(); 
			if (e.which == 13) {
				comment = comment.trim();
				if(comment===null || comment===''){
				$(this).val('');
				return false;
				}
				else{
					$.ajax({
							url:'<?php echo base_url("team/commentOnSharePost"); ?>',
							type:'POST',
							data:{share_id:s_id,commentOnSharePost:comment},
						//	beforeSend:function(){console.log(comment); return false;},
							success:function(res){
								$('#commentsList'+p_id).html(res);
							}
						});
					e.preventDefault();
					$(this).val('');
				}
			}
		}
		else if(inputName=='commentOnSharePost'){
//		alert('commentOnSharePost');
			var s_id = $(this).attr('id');
			var comment = $(this).val();
		  	if (e.which == 13) {
				comment = comment.trim();
				if(comment===null || comment===''){
				$(this).val('');
				return false;
				}
				else{
					$.ajax({
							url:'<?php echo base_url("team/commentOnSharePost"); ?>',
							type:'POST',
							data:{share_id:s_id,commentOnSharePost:comment},
						//	beforeSend:function(){console.log(comment); return false;},
							success:function(res){
										$('#commentsListShare'+s_id).html(res);
							}
						});
					e.preventDefault();
					$(this).val('');
				}
			}
		}
	});
});

  </script>