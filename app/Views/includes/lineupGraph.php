<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<?php
	$model = new team_model();
	?>
<div class="playertab" id="pcltb" style="display: block;"> 
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
 <div class="plinfob">
  <p><?php echo  html_entity_decode($this->lang->line('Match_Info'));?></p>
  <div class="playmatchli">

   <h1><?= $ltinfo->tName1;?> - <?= $ltinfo->tName2;?></h1>
   <ul>
    <li><span style="width:30%;"></span> <b><?= $ltinfo->lname;?>&nbsp;<?= $ltinfo->mdate;?>&nbsp;<?= $ltinfo->mtime;?></b></li>
    <li style="text-align:center;"></li>								
    <li style="background:#f1f1f1;"><span class="ime1"><span class="lt1"><b><?= $ltinfo->tName1;?></b></span><img src="team_pic/<?php echo $ltinfo->timage;?>" height="50px" width= "50px" alt="team_pic"></span><span class="ime2"><img src="team_pic/<?php echo $ltinfo->t2image;?>" height="50px" width= "50px" alt="team_pic"><span class="rt1"><b><?= $ltinfo->tName2;?></b></span></span></li>
    <li></li>
    <li><a href="#" class="sh"><?php echo $this->lang->line('Share');?></a><span class="spaim"><img alt="fb" src="images/fb.png"> <img alt="gplus" src="images/gplus.png"><img  src="images/twtr.png" alt="twtr"><img alt="pinterest" src="images/pinterest.png"></span></li>
   </ul>
  </div>
 </div>
  <div class="grnd">
  <div class="pl1abs" style="cursor:pointer;">
   <p><span class="gol"><?php echo $pld[0][0]->playerId;?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[0][0]->playerId); 
//   echo '<pre>';	print_r($pld); echo '</pre>';
   ?>
   <p><?php echo $pld[0][0]->pname;?></p>
   <div class="plbshoveout">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
	 <?php if($pld[0][0]->image) {$img=$pld[0][0]->image;} else {$img='noi.jpg';}?>
      <img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?>10</span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>

     </div>
    </div>
    <!----------------------------------->
   </div>
  </div>
  
  <div class="pl1abs pl2abs" style="cursor:pointer;">
   <?php $as = count($pld[1]);$inc = 0;?>
   <p><span class="gol"><?=($inc < $as)?$pld[1][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[1][$inc]->playerId); 
   ?>
   <p><?=$pld[1][$inc]->pname;?></p>
   <div class="plbshoveout2">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[1][$inc]->image) {$img=$pld[1][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>

     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl3abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[1][$inc]->playerId:'';?></span></p>
      <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[1][$inc]->playerId); 
   ?>
   <p><?=$pld[1][$inc]->pname; ?></p>
   <div class="plbshoveout3">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[1][$inc]->image) {$img=$pld[1][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>

     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl4abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[1][$inc]->playerId:'';?></span></p>
     <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[1][$inc]->playerId); 
   ?>
   <p><?=$pld[1][$inc]->pname; ?></p>
   <div class="plbshoveout4">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[1][$inc]->image) {$img=$pld[1][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl5abs" style="cursor:pointer;">

   <p><span class="gol"><?=($inc < $as)?$pld[1][$inc]->playerId:'';?></span></p>
        <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[1][$inc]->playerId); 
   ?>
   <p><?=$pld[1][$inc]->pname; ?></p>
   <div class="plbshoveout5">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[1][$inc]->image) {$img=$pld[1][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl6abs" style="cursor:pointer;">
    <?php $as = count($pld[2]);$inc = 0;?>
   <p><span class="gol"><?=($inc < $as)?$pld[2][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[2][$inc]->playerId); 
   ?>
   <p><?=$pld[2][$inc]->pname; ?></p>
   <div class="plbshoveout6">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[2][$inc]->image) {$img=$pld[2][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl7abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[2][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[2][$inc]->playerId); 
   ?>
   <p><?=$pld[2][$inc]->pname;?></p>
   <div class="plbshoveout7">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[2][$inc]->image) {$img=$pld[2][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl8abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[2][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[2][$inc]->playerId); 
   ?>
   <p><?=$pld[2][$inc]->pname; ?></p>
   <div class="plbshoveout8">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[2][$inc]->image) {$img=$pld[2][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl9abs" style="cursor:pointer;">
   <?php $as = count($pld[3]);$inc = 0;?>
   <p><span class="gol"><?=($inc < $as)?$pld[3][$inc]->playerId:'';?></span></p>
    <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[3][$inc]->playerId); 
   ?>
   <p><?=$pld[3][$inc]->pname; ?></p>
   <div class="plbshoveout9">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[3][$inc]->image) {$img=$pld[3][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl10abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[3][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[3][$inc]->playerId); 
   ?>
   <p><?=$pld[3][$inc]->pname; ?></p>
   <div class="plbshoveout10">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[3][$inc]->image) {$img=$pld[3][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
     </div>
    </div>
   </div>
  </div>
  <div class="pl1abs pl11abs" style="cursor:pointer;">
   <p><span class="gol"><?=($inc < $as)?$pld[3][$inc]->playerId:'';?></span></p>
   <?php
	//$model = new team_model();
	$pr = $model->playerInfo($pld[3][$inc]->playerId); 
   ?>
   <p><?=$pld[3][$inc]->pname; ?></p>
   <div class="plbshoveout11">
    <p class="wsrarm">
     <span class="wsr"></span>
    </p>
    <div class="plbshove">
     <div class="hovim">
		<?php if($pld[3][$inc]->image) {$img=$pld[3][$inc]->image;} else {$img='noi.jpg';}?>
		<img src="users_pic/<?php echo $img;?>" alt="users_pic">
     </div><?php $inc++;?>
     <div class="hovimtab">
      <table border="0" cellspacing="0" cellpadding="0">
       <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?=$pr->played_time;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?=$pr->goals;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?=$pr->corner_kick;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?=$pr->tot_time_foul;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?=$pr->goal_on_target;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?=$pr->goal_associated;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?=$pr->perfect_passed;?></span></td>
       </tr>
       <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?=$pr->shot_on_target;?></span></td>
       </tr>
      </table>
	 </div>
    </div>
   </div>
  </div>
 </div>
</div>