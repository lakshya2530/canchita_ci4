<?php header('Content-Type: text/html; charset=ISO-8859-1');
$data = count($getData);
$i = 0;
if(!empty($getData)){
	$no_img	=	0;
	foreach($getData as $getD){
	$lid	=	$getD->id;
	$uri	=	$getD->uri;
	$res_time	=	$getD->create_time;
	$date_d = date("d",strtotime($res_time));
	$date_m = date("m",strtotime($res_time));
	$date_t = date("h:i A",strtotime($res_time));
	if($getD->type == 'league'){
		$page_url = base_url('league-details/'.$uri);
		$img_url  = base_url('assets/league_pic/280x170/'.$getD->image);
	}else if($getD->type == 'team'){
		$page_url = base_url('team-details/'.$uri);
		$img_url  = base_url('assets/team_pic/355x170/'.$getD->image);
	}
?>
    	<li>
			<div class="item_box clearfix">
				<a href="<?php echo $page_url ?>">
				<figure class="<?php if($getD->image == '') { echo 'no_image_figure'; }else{ echo 'image_figure'; } ?>">
					<?php if($getD->image && $getD->image != '') { ?>
					<img class="img-responsive" src="<?php echo $img_url;?>" alt="image"/>
				  <?php } else if($no_img % 2 == 0) { ?>
					<img class="img-responsive" src="<?php echo base_url('assets/images/img01.png')?>" alt="no-image"/>		  
				  <?php $no_img++; }else{ ?>
					  <img class="img-responsive" src="<?php echo base_url('assets/images/img03.png')?>" alt="no-image"/>
				  <?php $no_img++; } ?>
					<button type="button" class="btn btn-primary league_btn"><?php echo $getD->type ?></button>
                    <div class="blk-div">
                    <div class="icons"> <a onclick="postToFeed('<?php echo $getD->name ?>','<?php echo $page_url ?>','<?php echo $getD->description ?>','<?php echo $img_url ?>');" href="javascript:void(0);"><i class="f">&nbsp;</i></a> <a onclick="PopupCenter('http://twitter.com/share?url=<?php echo $page_url ?>&text=<?php echo $getD->name ?>', 'myPop1',500,500);" href="javascript:void(0);"><i class="t">&nbsp;</i></a> <?php /* <a onclick="PopupCenter('https://plus.google.com/share?url=<?php echo $page_url ?>&t=<?php echo $getD->name ?>', 'myPop1',500,500);" href="javascript:void(0);"><i class="g">&nbsp;</i></a>*/ ?> </div>
                  </div>
                  
				</figure>
				</a>
				<a href="<?php echo $page_url ?>">
					<h2 title="<?php echo $getD->name; ?>"><?php echo substr($getD->name,0,40); if(strlen($getD->name)>40) echo '..'; ?> </h2>
				</a>
				<div class="location"><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;<?php echo $getD->city.", ". $getD->country;?></div>
				 <ul class="inner_data clearfix">
					<li>
						<div class="inner_text"><?php echo $this->lang->line('Sport');?></div>
					</li>
					<li>
						<div class="inner_text"><?php echo $getD->sportName ?></div>
					</li>
					<?php if(isset($getD->gameType)  && $getD->gameType != ''){ ?>
						<li>
							<div class="inner_text"><?php echo $this->lang->line('Game_Type');?></div>
						</li>
						<li>
							<div class="inner_text"><?php echo $getD->gameType ?></div>
						</li>
					<?php } if(isset($getD->competition_type) && $getD->competition_type != ''){ ?>
						<li>
							<div class="inner_text"><?php echo $this->lang->line('Competition_system');?></div>
						</li>
						<li>
							<div class="inner_text" title="<?php echo $getD->competition_type; ?>"><?php echo substr($getD->competition_type,0,12); if(strlen($getD->competition_type)>12) echo '..'; ?></div>
						</li> 
					<?php } ?>
					<li>
						<div class="inner_text"><?php echo $this->lang->line('Role');?></div>
					</li> 
					<li>
						<div class="inner_text"><?php echo $getD->role ?></div>
					</li>
				 </ul>
			</div>
        </li>
<?php } $i++; } ?>
