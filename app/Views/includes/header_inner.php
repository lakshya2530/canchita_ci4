<?php 
	$segment1	=	 $this->uri->segment(1); 
		if($segment1 == ''){
			$segment1 = 'home';
		}else{
			$segment1 = $segment1;
		}		
	$page_data = $this->adminmodel->SinglePageDataFetch($segment1);	
	if(empty($page_data)){
		$pageTitle = SITE_NAME;
	}else{
		$pageTitle = $page_data[0]->page_title;
	} ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
	<title><?php echo $pageTitle; ?>hhhh</title>
	<meta name="description" content="<?php echo $page_data[0]->page_meta_description; ?>">
	<meta name="keywords" content="<?php echo $page_data[0]->page_meta_tag; ?>">
	<base href="<?php echo $this->config->item('base_url')?>assets/">
	<?php $this->load->view('includes/header_inner_css.php'); ?>
	<?php $this->load->view('includes/header_inner_js.php'); ?>
</head>
<body>
<div class = "loader"></div>
<div class="wrapper">
<div class="bannernone">
  <div class="header">
    <div class="header-inner" style="position:relative;">
	  <div class="mobile_logo"><a href="<?php echo base_url();?>"><img src="<?= base_url('images/logo.png') ?>"  alt="logo"></a></div>
      <div class="logo"><a href="<?php echo base_url();?>"><img src="<?= base_url('images/logo.png') ?>" width="97" height="86" alt="logo"/></a></div>
     <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed">
            <span class="sr-only"><?php $this->lang->line('Toggle_navigation');?></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>	         
      <div class="menu">
        <div class="menu-leftlogin">
          <ul>
            <li><a href="#" <?php if($this->uri->segment('2') == 'league_steps') echo "class='active'"; ?>><?php echo $this->lang->line('Create');?></a>
              <div class="asd asdcr">
                <ul>
                  <div class="arow"></div>
                  <li><a href="create-league"><?php echo $this->lang->line('League');?></a></li>
                  <li><a href="create-team"><?php echo $this->lang->line('Team');?></a></li>
                </ul>
              </div>
            </li>
            <li><a href="league" <?php if($this->uri->segment(1) == 'league') echo "class='active'"; ?>><?php echo $this->lang->line('My_League');?></a></li>
            <li><a href="team" <?php if($this->uri->segment(1) == 'team') echo "class='active'"; ?>><?php echo $this->lang->line('My_Team');?></a></li>
          </ul>
        </div>
        <div class="menu-right">
          <ul>
		   
            <li class="ser autofocus-in" id="seric"><img src="<?= base_url('images/search-icon.png') ?>" alt="search"> </li>
            <li class="notify"><img src="<?= base_url('images/notify.png') ?>" alt="notify">
              <div class="not"><p>3</p></div>
              <!-- notify popup start--->
              <div id="notificationContainer">
                <div id="notificationTitle"><?php echo $this->lang->line('Notifications');?></div>
                <div id="notificationsBody" class="notifications"> </div>
                <div id="notificationFooter"><a href="#"><?php echo $this->lang->line('See_All');?></a></div>
              </div>
              <!-- notify popup end--->
            </li>
            <li class="usrim"><img src="<?= base_url('images/user.png') ?>" height="30px" alt="user">
              <div class="asd asdsmall">
                <ul>
                  <div class="arow"></div>
                  <li><a href="<?php echo base_url('profile'); ?>" <?php if($this->uri->segment(1) == 'profile') echo "class='active'"; ?>><?php echo $this->lang->line('Profile');?></a></li>
                  <li><a href="<?php echo base_url('settings'); ?>" <?php if($this->uri->segment(1) == 'settings') echo "class='active'"; ?>><?php echo $this->lang->line('Settings');?></a></li>                  
                  <li><a href="<?php echo base_url('users/logout'); ?>"><?php echo $this->lang->line('Log_out');?></a></li>
                </ul>
              </div>
            </li>
            <li>
              <select class="bttn" style="margin-left:10px;">
                <option><?php echo $this->lang->line('Language');?></option>
                <option selected>English</option>
              </select>
            </li>
            <li class="mar"> <i>&nbsp;</i><i>&nbsp;</i><i>&nbsp;</i>
              <div class="asd">
                <ul>
                  <div class="arow"></div>
                  <li><a href="<?php echo base_url('help'); ?>" <?php if($this->uri->segment(1) == 'help') echo "class='active'"; ?>><?php echo $this->lang->line('Help');?></a></li>
                  <li><a href="<?php echo base_url('about-us'); ?>" <?php if($this->uri->segment(1) == 'about-us') echo "class='active'"; ?>><?php echo $this->lang->line('About_Us');?></a></li>
                  <li><a href="<?php echo base_url('privacy-terms'); ?>" <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo $this->lang->line('Privacy_Terms');?></a></li>
				</ul>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="serch" id="serinp">
        <div class="search-div serlg">
          <div class="arow" style="right:260px;left:initial;border-color:transparent transparent #f1f1f1 transparent;"></div>
          <div class="search-div-inner">
            <div class="unit size5of7">
             <?php $attributes = array('name' => 'searchForm','class'=>'form-horizontal','id'=>'searchForm','method'=>'post');
				echo form_open_multipart('http://www.meetup.com/find/?op=search',$attributes); ?>
                <div class="dropdown callout">
                  <input type="text" class="dropdown-toggle capitalize ellipsize " onClick="ab();" id="popup" placeholder="All Meetups">
                  <ul class="dropdown-menu" id="simple-criteria" style="display: block;">
                    <div class="arow"></div>
                    <li>
                      <ul>
                        <li><a href="#"><i class="icon-infinite"></i><?php echo $this->lang->line('All_Meetups');?> </a></li>
                        <li><a href="#"><i class="icon-members"></i><?php echo $this->lang->line('Meetups_with_friends');?> </a></li>
                        <li><a href="#"><?php echo $this->lang->line('Arts_Culture');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Career_Business');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Cars_Motorcycles');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Community_Environment');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Dancing');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Education_Learning');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Fashion_Beauty');?></a></li>
                      </ul>
                    </li>
                    <li>
                      <ul>
                        <li><a href="#"><?php echo $this->lang->line('Fitness');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Food_Drink');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Games');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Health_Wellbeing');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Hobbies_Crafts');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('LGBT');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Language_Ethnic_Identity');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Lifestyle');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Literature_Writing');?></a></li>
                      </ul>
                    </li>
                    <li>
                      <ul>
                        <li><a href="#"><?php echo $this->lang->line('Movements_Politics');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Movies_Film');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Music');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('New_Age_Spirituality');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Outdoors_Adventure');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Paranormal');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Parents_Family');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Pets_Animals');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Photography');?></a></li>
                      </ul>
                    </li>
                    <li>
                      <ul>
                        <li><a href="#"><?php echo $this->lang->line('Religion_Beliefs');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Sci_Fi_Fantasy');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Singles');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Socializing');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Sports_Recreation');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Support');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Tech');?></a></li>
                        <li><a href="#"><?php echo $this->lang->line('Women');?></a></li>
                      </ul>
                    </li>
                  </ul>
                </div>
                <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a> <a href="#" id="icon-keyword-search-glass"><i class="icon-search"></i></a>
                <div><?php echo $this->lang->line('within');?></div>
                <div class="dropdown callout center" onClick="ab1();"><a class="dropdown-toggle">5 <?php echo $this->lang->line('miles');?>
				
				</a>
                  <ul class="dropdown-menu" id="simple-radius" style="margin-left: -9px;">
                    <div class="arow"></div>
                    <li><a href="#">2 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#">5 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#">10 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#">25 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#">50 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#">100 <?php echo $this->lang->line('miles');?></a></li>
                    <li><a href="#"><?php echo $this->lang->line('any_distance');?></a></li>
                  </ul>
                </div>
                <div>of    </div>
                <div class="dropdown callout center" onClick="ab2();"> <a class="dropdown-toggle">Delhi, IN</a>
                  <div class="dropdown-menu" id="simple-location">
                    <div class="arow"></div>
                    <input type="text" size="30" maxlength="100" placeholder="<?php echo $this->lang->line('City_or_postal_code');?>" class="ui-autocomplete-input">
                  </div>
                </div>
              <?php echo form_close(); ?>
            </div>
            <div class="btmmen">
				<ul class="btmmeinli">
					<li class="vl"><p><?php echo $this->lang->line('League');?></p></li>
					<li class="vl"><p><?php echo $this->lang->line('Team');?></p></li>
					<li class="vl"><p><?php echo $this->lang->line('Players');?></p></li>
				</ul>
            </div>
          </div>
        </div>      
      </div>
    </div>
  </div>
  <div class="main-section-inner">
    <div class="crban crbanlgdes" style="padding-top:7%;"> </div>
  </div>
</div>


