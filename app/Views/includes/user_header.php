<?php 
header('Content-type: text/plain; charset=utf-8');
	$segment1	=	 $this->uri->segment(1); 
		if($segment1 == ''){
			$segment1 = 'home';
		}else{
			$segment1 = $segment1;
		}		
	$page_data = $this->adminmodel->SinglePageDataFetch($segment1);	
	if(empty($page_data)){
		$pageTitle = 'Canchita';
	}else{
		$pageTitle = $page_data[0]->page_title;
	} 
    
    function span_accent($wordz) { 
        $wordz = str_replace( "Á","&Aacute;",$wordz);
        $wordz = str_replace( "É","&Eacute;",$wordz);
        $wordz = str_replace( "Í","&Iacute;",$wordz);
        $wordz = str_replace( "Ó","&Oacute;",$wordz);
        $wordz = str_replace( "Ú","&Uacute;",$wordz);
        $wordz = str_replace( "Ñ","&Ntilde;",$wordz);
        $wordz = str_replace( "Ü","&Uuml;",$wordz);

        $wordz = str_replace( "á","&aacute;",$wordz);
        $wordz = str_replace( "é","&eacute;",$wordz);
        $wordz = str_replace( "í","&iacute;",$wordz);
        $wordz = str_replace( "ó","&oacute;",$wordz);
        $wordz = str_replace( "ú","&uacute;",$wordz);
        $wordz = str_replace( "ñ","&ntilde;",$wordz);
        $wordz = str_replace( "ü","&uuml;",$wordz);

        $wordz = str_replace( "¿","&iquest;",$wordz);
        $wordz = str_replace( "¡","&iexcl;",$wordz);
        $wordz = str_replace( "€","&euro;",$wordz);
        $wordz = str_replace( "«","&laquo;",$wordz);
        $wordz = str_replace( "»","&raquo;",$wordz);
        $wordz = str_replace( "‹","&lsaquo;",$wordz);
        $wordz = str_replace( "›","&rsaquo;",$wordz);
        return $wordz;
    };
    
    
    ?>
<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no" />

    <title><?php echo $pageTitle; ?></title>
    <?php header('Content-Type: text/html; charset=UTF-8'); ?>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">

    <meta name="description" content="<?php echo $page_data[0]->page_meta_description; ?>">
    <meta name="keywords" content="<?php echo $page_data[0]->page_meta_tag; ?>">
    <base href="<?php echo $this->config->item('base_url')?>assets/">
    <?php     echo view('includes/header_css'); ?>
    <script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.min.js"></script>

    <link href="<?php echo base_url()?>assets/js/simple-lightbox.css?v2.8.0" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url()?>assets/js/simple-lightbox.js?v2.8.0"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

    <script>
    var u_id = '<?php echo $this->session->userdata('u_id')?>';
    </script>
</head>

<body>
    <div id="loader" style="z-index:999999999999 !important">
        <center><img src="<?php echo base_url('images/loading.gif')?>"></center>
    </div>
    <?php
	$getLanData	= $this->session->userdata('getLanData');
?>
    <div class="wrapper">
        <div class="header">
            <div class="container">
                <?php $u_data=$this->db->get_where('user',array('u_id'=>$this->session->userdata('u_id')))->row(); ?>
                <?php if($this->session->userdata('u_id')=='') { ?>
                <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                            src="<?= base_url('images/logo.png') ?>" alt="logo"></a></div>
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed"> <span class="sr-only">
                           <?= lang('App.Toggle_navigation');?>
                        </span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span
                            class="icon-bar"></span> </button>
                </div>
                <nav class="navbar navbar-default navbar-static-top hdbg">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                            data-target="#navbar" aria-expanded="false" aria-controls="navbar"> <span
                                class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span
                                class="icon-bar"></span> <span class="icon-bar"></span> </button>
                    </div>
                    <div id="navbar" class="navbar-collapse collapse header-inner hdovwd">
                        <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                    src="<?= base_url('images/logo.png') ?>" width="97" height="86"
                                    alt="logo" /></a></div>
                        <div class="nav hdovwd">
                            <div class="menu-left nav navbar-nav">
                                <ul>
                                    <li><a href="<?php echo base_url('create-league'); ?>"
                                            <?php echo ($this->uri->segment(1)=='create-league')?'class="active"':'';?>><span> <?= lang('App.Create_a');?></span><?php echo lang('App.LEAGUE');?></a>
                                    </li>
                                    <li><a href="<?php echo base_url('create-team'); ?>"
                                            <?php echo ($this->uri->segment(1)=='create-team')?'class="active"':'';?>><span> <?= lang('App.Create_a');?></span>
                                            <?php echo lang('App.TEAM');?></a></li>
                                </ul>
                            </div>
                            <div class="nav navbar-nav navbar-right menu-right">
                                <?php 	$userid=$this->session->userdata('myid');
								$user_test_id=$this->session->userdata('my_fb_id');
								$user_name=$this->session->userdata('myname');?>
                                <ul>
                                    <?php if ($this->session->userdata('u_id')!='' || $userid!='') { ?>
                                    <li><a class="bttn1"
                                            href="<?php echo base_url('users/my_league'); ?>"><?php echo $this->session->userdata('u_uname'); ?></a>
                                    </li>
                                    <li><a class="bttn"
                                            href="<?php echo base_url('users/logout'); ?>"><?php echo lang('App.Log_out');?></a>
                                    </li>
                                    <?php } else { 
									
									if($this->uri->segment(1)!='' && ($this->uri->segment(1)!='find' || $this->uri->segment(1) != 'profile') ) { 
										
										?>
                                    <li id="seric" class="ser autofocus-in"><img
                                            src="<?= base_url('images/search-icon.png') ?>" alt="search">
                                    </li>
                                    <?php }?>
                                    <li><a class="bttn model_open" href="javascript:;"
                                            id="snsignin"><?php echo lang('App.SIGN_IN');?></a></li>
                                    <!-- <li><a class="bttn model_open" href="javascript:;"
                                            id="snop"><?php echo lang('App.SIGN_UP');?></a></li> -->
                                    <?php } ?>
                                    <li class="mar">
                                        <i>&nbsp;</i><i>&nbsp;</i><i>&nbsp;</i>
                                        <div class="asd">
                                            <ul>
                                                <div class="arow"></div>
                                                <li><a href="<?php echo base_url('help'); ?>"
                                                        <?php echo ($this->uri->segment(1)=='help')?'class="active"':'';?>><?php echo lang('App.Help');?></a>
                                                </li>
                                                <li><a href="<?php echo base_url('about-us'); ?>"
                                                        <?php echo ($this->uri->segment(1)=='about-us')?'class="active"':'';?>><?php echo lang('App.About_Us');?></a>
                                                </li>

                                                <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                        <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo lang('App.Privacy_Terms');?></a>
                                                </li>

                                                <li><a href="<?php echo base_url('terms'); ?>"
                                                        <?php if($this->uri->segment(1) == 'terms') echo "class='active'"; ?>><?php echo lang('App.Terms_condition');?></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <?php } else { ?>
                <div class="header-inner" style="position:relative;">
                    <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                                src="<?= base_url('images/logo.png') ?>" alt="logo"></a></div>
                    <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                src="<?= base_url('images/logo.png') ?>" width="97" height="86"
                                alt="logo"></a></div>
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed user_menu_toggle"> <span class="sr-only">
                                <?php $this->lang->line('Toggle_navigation');?>
                            </span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span
                                class="icon-bar"></span> </button>
                    </div>
                    <div class="menu" style="width:86%;">
                        <div class="mobile_dv">
                            <div class="imge_dv">
                                <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                    alt="noi">
                            </div>
                            <?php if ($this->session->userdata('u_id')) {  ?>
                            <div class="welcome_li_first"><?php echo $u_data->name; ?></a></div>
                            <?php } ?>
                        </div>
                        <div class="menu-leftlogin">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);"
                                        class="only_desktop_show <?php echo ($this->uri->segment(1)=='create-league' || $this->uri->segment(1)=='create-team')?'active':'';?>"><?php echo lang('App.Create');?></a>
                                    <div class="asd asdcr">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('create-league'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-league')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?php echo lang('App.Create');?></span><?php echo ucfirst($this->lang->line('LEAGUE'));?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('create-team'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-team')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?php echo lang('App.Create');?></span><?php echo ucfirst($this->lang->line('TEAM'));?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li id="create_league_li"><a href="<?php echo base_url('league'); ?>"
                                        <?php echo ($this->uri->segment(1)=='league' || $this->uri->segment(1)=='league-details')?'class="active"':'';?>><?php echo lang('App.My_League');?></a>
                                </li>
                                <li id="create_team_li"><a href="<?php echo base_url('team'); ?>"
                                        <?php echo ($this->uri->segment(1)=='team' || $this->uri->segment(1)=='team-details')?'class="active"':'';?>><?php echo lang('App.My_Team');?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-right">

                            <ul class="desktop_blk">

                                <?php if($this->uri->segment(1) != 'profile' ){ ?>
                                <li class="ser autofocus-in" id="seric"><img
                                        src="<?= base_url('images/search-icon.png') ?>" alt="search"> </li>
                                <?php } ?>
                                <li class="usrim" style="position:relative;">
                                <?php if($u_data->google_id != '' && $u_data->image == '') { ?> 
                                    <img src="<?php echo $u_data->google_image ? $u_data->google_image : 'noi.jpg'; ?>" alt="User Image" height="25px">
                                <?php } elseif($u_data->google_id != '' && $u_data->image != '') {?> 
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>" alt="User Image" height="25px">
                                    <?php } else { ?> 
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>" alt="User Image" height="25px">
                                <?php } ?>
                                    <!-- <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user" height="25px"> -->
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('profile'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='profile')?'class="active"':'';?>><?php echo lang('App.Profile');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('settings'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='settings')?'class="active"':'';?>><?php echo lang('App.Change_Password');?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url('users/logout'); ?>"><?php echo lang('App.Log_out');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <?php if ($this->session->userdata('u_id')) {  ?>
                                <li class="welcome_li"><?php echo $u_data->name; ?></a></li>
                                <?php } ?>
                                <li class="notify" id="notificationLink">
                                    <img src="<?= base_url('images/notify.png') ?>" alt="notify">
                                    <div class="not">
                                        <p class="ncount"></p>
                                    </div>
                                    <!-- notify popup start--->
                                    <div id="notificationContainer">
                                        <div id="notificationTitle"><?php echo lang('App.Notifications');?>
                                        </div>
                                        <div id="notificationsBody" class="notifications">
                                            <ul class="notifyul" id="notifyul">
                                            </ul>
                                            <div id="notificationFooter"><a href="javascript:void(0);"
                                                    onclick="shownotification();">
                                                    <?php echo lang('App.See_All');?> </a></div>
                                        </div>
                                    </div>
                                    <!-- notify popup end--->
                                </li>
                                <li class="mar">
                                    <i>&nbsp;</i><i>&nbsp;</i><i>&nbsp;</i>
                                    <div class="asd" style="top:5px;">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('help'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='help')?'class="active"':'';?>><?php echo lang('App.Help');?></a>
                                            </li>
                                            <!-- <li><a href="<?php echo base_url('about-us'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='about-us')?'class="active"':'';?>><?php echo lang('App.About_Us');?></a>
                                            </li> -->
                                            <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo lang('App.Privacy_Terms');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'terms') echo "class='active'"; ?>><?php echo lang('App.Terms_condition');?></a>
                                            </li>

                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="menu-right mobile_block">
                        <ul class="desktop_blk">
                            <li class="ser mobile_click_search autofocus-in" id="seric"><img
                                    src="<?= base_url('images/search-icon.png') ?>" alt="search"> </li>
                            <li class="notify mobile_click_notify" id="notificationLink">
                                <img src="<?= base_url('images/notify.png') ?>" alt="notification">
                                <div class="not">
                                    <p class="ncount"></p>
                                </div>
                                <!-- notify popup start--->
                                <div id="notificationContainer" class="notificationContainer_dv">
                                    <div id="notificationTitle"><?php echo lang('App.Notifications');?></div>
                                    <div id="notificationsBody" class="notifications">
                                        <ul class="notifyul" id="notifyul">
                                        </ul>
                                        <div id="notificationFooter"><a href="javascript:void(0);"
                                                onclick="shownotification();">
                                                <?php echo lang('App.See_All');?> </a></div>
                                    </div>
                                </div>
                                <!-- notify popup end--->
                            </li>
                        </ul>
                    </div>
                </div>
                <?php }?>
                <?php if(($this->uri->segment(1)!='' && $this->session->userdata('u_id')=='' && $this->uri->segment(1)!='find') || ( $this->session->userdata('u_id'))) {?>
                <div class="serch" id="serinp">
                    <div class="search-div serlg">
                        <div class="arow" style="right:364px;left:initial;"></div>
                        <div class="search-div-inner">
                            <div class="unit size5of7">
                                <?php $attributes = array('name' => 'searchForm','class'=>'form-horizontal','id'=>'searchForm','method'=>'post');
								echo form_open_multipart('',$attributes); ?>
                                <div class="dropdown callout search_input">
                                    <input type="text" class="dropdown-toggle capitalize ellipsize searchInner "
                                        onclick="ab();" id="popup"
                                        placeholder="<?php echo lang('App.All_Lacanchita');?>">
                                </div>
                                <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a> <a
                                    href="javascript:void(0)" id="icon-keyword-search-glass"
                                    class="icon_search_inner scrollsearch"><i class="icon-search"></i></a>
                                <div><?php echo lang('App.within');?></div>
                                <div class="dropdown callout center" onclick="ab1();">
                                    <a class="dropdown-toggle" id="s_miles">
                                        <?php if($this->input->get('dist')==''){ echo "50 ". $this->lang->line('miles');} else { echo $this->input->get('dist').' miles';}?>
                                    </a>
                                    <ul class="dropdown-menu" id="simple-radius" style="margin-left: -9px;">
                                        <div class="arow"></div>
                                        <li onclick="c_search_dist(10);"><a href="javascript:void(0)">10
                                                <?php echo lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(50);"><a href="javascript:void(0)">50
                                                <?php echo lang('App.miles');?> </a></li>
                                        <li onclick="c_search_dist(100);"><a href="javascript:void(0)">100
                                                <?php echo lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(250);"><a href="javascript:void(0)">250
                                                <?php echo lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(500);"><a href="javascript:void(0)">500
                                                <?php echo lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(1000);"><a href="javascript:void(0)">1000
                                                <?php echo lang('App.miles');?></a></li>
                                    </ul>
                                </div>
                                <div><?php echo lang('App.of');?></div>
                                <div class="dropdown callout center">
                                    <a class="dropdown-toggle" id="curAddress" onclick="ab2();">
                                        <?php
									if($this->input->get('center_location'))
									{
										echo $this->input->get('center_location');
									}
									else 
									{
										 $locations	=	json_decode($this->session->userdata('current_address'),true);
										 if($locations['geoplugin_city'] != ""){
											echo $locations['geoplugin_city']; 
										 }else{
											 echo $this->lang->line('Unknown_City'); 
										 }
										 echo ', 	'.$locations['geoplugin_countryName'];
									}
									?>
                                    </a>
                                    <div class="dropdown-menu" id="simple-location" style="min-width:237px;">
                                        <div class="arow"></div>
                                        <input type="text" size="100" id="gelocation_address_main" maxlength="100"
                                            placeholder="<?php echo lang('App.City_or_postal_code');?>"
                                            class="ui-autocomplete-input searchloc">
                                    </div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                            <div class="btmmen">
                                <ul class="btmmeinli">
                                    <li class="vl scrollsearch" value="Leagues" onClick="c_search('league');">
                                        <p><?php echo ucfirst($this->lang->line('Leagues'));?></p>
                                    </li>
                                    <li class="vl scrollsearch" value="Teams" onClick="c_search('team');">
                                        <p><?php echo ucfirst($this->lang->line('Teams'));?></p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }?>
            </div>
        </div>
        <div class="container">
            <div class="crban crbanlgdes" style="padding-top:7%;"> </div>
        </div>
    </div>