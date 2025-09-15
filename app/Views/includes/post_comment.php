<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<?php 
$model_league = new league_model();
if($comments){
				  foreach($comments as $comment){
				  $commentUserInfo = $model_league->getuserinfo($comment->user_id); 
				  $pathcommentUserImage = ($commentUserInfo[0]->image) ? base_url('assets/users_pic/'.$commentUserInfo[0]->image) : base_url('assets/users_pic/noi.jpg');
				   ?>
<div class="subpost" style=" margin-left:0px; width:99%;">
    <div class="newchampion">
        <div class="userimg1">
            <img src="<?=$pathcommentUserImage;?>" alt="img">
        </div>
        <div class="limited_league">
            <div class="limited">
                <?=ucwords($commentUserInfo[0]->name);?> 
                <!-- <span>Great!!</span>-->
            </div>
            <p style="word-break:break-all;">
                <?php echo parse_smileys($comment->comment,base_url('assets/images/smileys')); ?>
            </p>
        </div>
    </div>
</div>
<?php } } ?>