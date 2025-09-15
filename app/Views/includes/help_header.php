<?php
header("Access-Control-Allow-Origin: *");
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
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no" />
    <?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
    <title> <?php echo $pageTitle; ?></title>
    <meta name="description" content="<?php echo $page_data[0]->page_meta_description; ?>">
    <meta name="keywords" content="<?php echo $page_data[0]->page_meta_tag; ?>">
    <?php $this->load->view('includes/header_css'); ?>
    <?php if ($this->uri->segment(1) != '') { ?>
    <script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.min.js"></script>
    <?php } ?>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
</head>

<body>
    <div id="loader" style="z-index:999999999999 !important">
        <center><img src="<?php echo base_url('assets/images/loading.gif')?>"></center>
    </div>
    <?php	$getLanData=$this->site_model->fetch_language_data();  ?>

    <div class="wrapper">
        <div class="header">
            <div class="container">
                <?php $u_data=$this->db->get_where('user',array('u_id'=>$this->session->userdata('u_id')))->row(); ?>
                <?php if($this->session->userdata('u_id')=='') {?>
                <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                            src="<?= base_url('images/logo.png') ?>" alt="logo"></a></div>
                <nav class="navbar navbar-default navbar-static-top hdbg">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed">
                            <span class="sr-only"><?php $this->lang->line('Toggle_navigation');?></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div id="navbar" class="navbar-collapse collapse header-inner hdovwd">
                        <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                    src="<?php echo base_url()?>assets/images/logo.png" height="100" alt="logo" /></a>
                        </div>
                        <div class="nav hdovwd">
                            <!-- <div class="menu-left nav navbar-nav">
                                <ul>
                                    <li><a href="<?php echo base_url('create-league'); ?>"
                                            <?php echo ($this->uri->segment(1)=='create-league')?'class="active"':'';?>><?php echo $this->lang->line('Create_a');?>
                                            <?php echo $this->lang->line('LEAGUE');?></a></li>
                                    <li><a href="<?php echo base_url('create-team'); ?>"
                                            <?php echo ($this->uri->segment(1)=='create-team')?'class="active"':'';?>><?php echo $this->lang->line('Create_a');?>
                                            <?php echo $this->lang->line('TEAM');?></a></li>
                                </ul>
                            </div> -->
                            <div class="nav navbar-nav navbar-right menu-right">
                                <?php 		
										$userid=$this->session->userdata('myid');
										 $user_test_id=$this->session->userdata('my_fb_id');
										 $user_name=$this->session->userdata('myname');					
									?>
                                <ul>
                                    <?php if ($this->session->userdata('u_id')!='' || $userid!='') { ?>
                                    <li><a class="bttn1"
                                            href="<?php echo base_url('users/my_league'); ?>"><?php echo $u_data->name; ?></a>
                                    </li>
                                    <li><a class="bttn"
                                            href="<?php echo base_url('users/logout'); ?>"><?php echo $this->lang->line('Log_out');?></a>
                                    </li>
                                    <?php } else { if($this->uri->segment(1)!='' && $this->uri->segment(1)!='find') { ?>
                                    <li id="seric" class="ser mobile_hide autofocus-in"><img
                                            src="<?php echo base_url()?>assets/images/search-icon.png" alt="search">
                                    </li>
                                    <?php } ?>
                                    <li><a class="bttn model_open" href="javascript:;"
                                            id="snsignin"><?php echo $this->lang->line('SIGN_IN');?></a> </li>
                                    <li><a class="bttn model_open" href="javascript:;"
                                            id="snop"><?php echo $this->lang->line('SIGN_UP');?></a></li>
                                    <?php } ?>
                                    <?php if ($this->session->userdata('u_id') == ''){ ?>
                                    <li onClick="$('#gdasd').toggle();">
                                        <a class="bttn" href="javascript:;"
                                            id="lagh"><?php echo $this->lang->line('Language'); ?></a>
                                        <style>
                                        .asd11 {
                                            position: absolute;
                                            top: 0px;
                                            right: 0px;
                                            padding: 0px 0px 0px 0px;
                                            margin-right: -12px;
                                            display: none;
                                            margin-top: 28px;
                                            width: 134px;
                                        }

                                        .asd11 ul {
                                            padding: 5px;
                                            border-radius: 5px;
                                            background: #fff;
                                            box-shadow: 0px 0px 3px 0px #333;
                                            min-width: 90px;
                                        }

                                        .asd11 li {
                                            float: none;
                                            display: block;
                                            font-size: 12px;
                                            color: #5b5b5b;
                                            margin: 0px;
                                            cursor: pointer;
                                        }
                                        </style>
                                        <div class="asd11" id="gdasd">
                                            <ul>
                                                <li><a
                                                        href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities($this->lang->line('English'))?></a>
                                                </li>
                                                <li><a
                                                        href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities($this->lang->line('Spanish'))?></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <?php }?>
                                    <li class="mar">
                                        <i></i><i></i><i></i>
                                        <div class="asd" style="top:5px;">
                                            <ul>
                                                <div class="arow"></div>
                                                <li><a href="<?php echo base_url('help'); ?>"
                                                        <?php if($this->uri->segment(1) == 'help') echo "class='active'"; ?>><?php echo $this->lang->line('Help');?></a>
                                                </li>
                                                <!-- <li><a href="<?php echo base_url('about-us'); ?>"
                                                        <?php if($this->uri->segment(1) == 'about-us') echo "class='active'"; ?>><?php echo $this->lang->line('About_Us');?></a>
                                                </li> -->
                                                <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                        <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo $this->lang->line('Privacy_Terms');?></a>
                                                </li>

                                                <li><a href="<?php echo base_url('terms'); ?>"
                                                        <?php if($this->uri->segment(1) == 'terms') echo "class='active'"; ?>><?php echo $this->lang->line('Terms_condition');?></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <?php if ($this->session->userdata('u_id')!='' || $userid!='') {  } else { if($this->uri->segment(1)!='' && $this->uri->segment(1)!='find') { ?>
                <div id="seric" class="ser mobile_show autofocus-in"><img
                        src="<?php echo base_url()?>assets/images/search-icon.png" alt="search-icon"></div>
                <?php } } ?>
                <?php } else { ?>
                <div class="header-inner" style="position:relative;">
                    <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                                src="<?php echo base_url()?>assets/images/logo.png" alt="logo"></a></div>
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed">
                            <span class="sr-only"><?php $this->lang->line('Toggle_navigation');?></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                src="<?php echo base_url()?>assets/images/logo.png" height="100" alt="logo"></a></div>
                    <?php if($this->uri->segment(1) != 'privacy-terms' && $this->uri->segment(1) != 'about-us' && $this->uri->segment(1) != 'help'){ ?>
                    <div class="menu" style="width:86%; ">
                        <div class="menu-leftlogin">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);"><?php echo $this->lang->line('Create');?></a>
                                    <div class="asd asdcr">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('create-league'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-league')?'class="active"':'';?>><?php echo ucfirst($this->lang->line('LEAGUE'));?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('create-team'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-team')?'class="active"':'';?>><?php echo ucfirst($this->lang->line('TEAM'));?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li id="create_league_li"><a href="<?php echo base_url('league'); ?>"
                                        <?php echo ($this->uri->segment(1)=='league')?'class="active"':'';?>><?php echo $this->lang->line('My_League');?></a>
                                </li>
                                <li id="create_team_li"><a href="<?php echo base_url('team'); ?>"
                                        <?php echo ($this->uri->segment(1)=='team')?'class="active"':'';?>><?php echo $this->lang->line('My_Team');?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-right">
                            <ul>
                                <?php if ($this->session->userdata('u_id')) {  ?>
                                <li><?php echo $u_data->name; ?></a></li>
                                <?php } ?>
                                <li class="ser autofocus-in" id="seric"><img
                                        src="<?php echo base_url()?>assets/images/search-icon.png" alt="search-icon">
                                </li>
                                <li class="notify" id="notificationLink">
                                    <img src="<?php echo base_url()?>assets/images/notify.png" alt="notify">
                                    <div class="not">
                                        <p id="ncount"></p>
                                    </div>
                                    <!-- notify popup start--->
                                    <div id="notificationContainer">
                                        <div id="notificationTitle"><?php echo $this->lang->line('Notifications');?>
                                        </div>
                                        <div id="notificationsBody" class="notifications">
                                            <ul class="notifyul" id="notifyul">
                                            </ul>
                                            <div id="notificationFooter"><a href="javascript:void(0);"
                                                    onclick="shownotification();">
                                                    <?php echo $this->lang->line('See_All');?> </a></div>
                                        </div>
                                    </div>
                                    <!-- notify popup end--->
                                </li>
                                <li class="usrim" style="position:relative;">
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user">
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a
                                                    href="<?php echo base_url('profile'); ?>"><?php echo $this->lang->line('Profile');?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url('settings'); ?>"><?php echo $this->lang->line('Change_Password');?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url('users/logout'); ?>"><?php echo $this->lang->line('Log_out');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <?php if ($this->session->userdata('u_id') == '' || $userid == ''){ ?>
                                <li onClick="$('#gdasd').toggle();">
                                    <a class="bttn" href="javascript:;"
                                        id="lagh"><?php echo $this->lang->line('Language'); ?></a>
                                    <style>
                                    .asd11 {
                                        position: absolute;
                                        top: 0px;
                                        right: 0px;
                                        padding: 0px 0px 0px 0px;
                                        margin-right: -12px;
                                        display: none;
                                        margin-top: 28px;
                                        width: 134px;
                                    }

                                    .asd11 ul {
                                        padding: 5px;
                                        border-radius: 5px;
                                        background: #fff;
                                        box-shadow: 0px 0px 3px 0px #333;
                                        min-width: 90px;
                                    }

                                    .asd11 li {
                                        float: none;
                                        display: block;
                                        font-size: 12px;
                                        color: #5b5b5b;
                                        margin: 0px;
                                        cursor: pointer;
                                    }
                                    </style>
                                    <div class="asd11" id="gdasd">
                                        <ul>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities($this->lang->line('English'))?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities($this->lang->line('Spanish'))?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <?php }?>
                                <li class="mar">
                                    <i>&nbsp;</i><i>&nbsp;</i><i>&nbsp;</i>
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('help'); ?>"
                                                    <?php if($this->uri->segment(1) == 'help') echo "class='active'"; ?>><?php echo $this->lang->line('Help');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('about-us'); ?>"
                                                    <?php if($this->uri->segment(1) == 'about-us') echo "class='active'"; ?>><?php echo $this->lang->line('About_Us');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo $this->lang->line('Privacy_Terms');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'terms') echo "class='active'"; ?>><?php echo $this->lang->line('Terms_condition');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="menu" style="width:86%;" id="navbar">
                        <div class="mobile_dv">
                            <div class="imge_dv">
                                <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                    alt="user">
                            </div>
                            <?php if ($this->session->userdata('u_id')) {  ?>
                            <div class="welcome_li_first"><?php echo $u_data->name; ?></div>
                            <?php } ?>
                        </div>
                        <div class="menu-leftlogin">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);"
                                        class="only_desktop_show"><?php echo $this->lang->line('Create');?></a>
                                    <div class="asd asdcr">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('create-league'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-league')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?php echo $this->lang->line('Create');?></span><?php echo ucfirst($this->lang->line('LEAGUE'));?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('create-team'); ?>"
                                                    <?php echo ($this->uri->segment(1)=='create-team')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?php echo $this->lang->line('Create');?></span><?php echo ucfirst($this->lang->line('TEAM'));?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li id="create_league_li"><a href="<?php echo base_url('league'); ?>"
                                        <?php echo ($this->uri->segment(1)=='league')?'class="active"':'';?>><?php echo $this->lang->line('My_League');?></a>
                                </li>
                                <li id="create_team_li"><a href="<?php echo base_url('team'); ?>"
                                        <?php echo ($this->uri->segment(1)=='team')?'class="active"':'';?>><?php echo $this->lang->line('My_Team');?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-right">
                            <ul class="desktop_blk">
                                <?php if ($this->session->userdata('u_id')) {  ?>
                                <li class="welcome_li"><?php echo $u_data->name; ?></a></li>
                                <?php } ?>
                                <li class="ser autofocus-in" id="seric"><img
                                        src="<?php echo base_url()?>assets/images/search-icon.png" alt="search-icon">
                                </li>
                                <li class="notify" id="notificationLink">
                                    <img src="<?php echo base_url()?>assets/images/notify.png" alt="notify">
                                    <div class="not">
                                        <p id="ncount"></p>
                                    </div>
                                    <!-- notify popup start--->
                                    <div id="notificationContainer">
                                        <div id="notificationTitle"><?php echo $this->lang->line('Notifications');?>
                                        </div>
                                        <div id="notificationsBody" class="notifications">
                                            <ul class="notifyul" id="notifyul">
                                            </ul>
                                            <div id="notificationFooter"><a href="javascript:void(0);"
                                                    onclick="shownotification();">
                                                    <?php echo $this->lang->line('See_All');?> </a></div>
                                        </div>
                                    </div>
                                    <!-- notify popup end--->
                                </li>
                                <li class="usrim" style="position:relative;">
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="noi">
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('profile'); ?>">Profile</a></li>
                                            <li><a
                                                    href="<?php echo base_url('settings'); ?>"><?php echo $this->lang->line('Change_Password');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('users/logout'); ?>">Log out</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <?php if ($this->session->userdata('u_id') == ''){ ?>
                                <li onClick="$('#gdasd').toggle();">
                                    <a class="bttn" href="javascript:;"
                                        id="lagh"><?php echo $this->lang->line('Language'); ?></a>
                                    <div class="asd11" id="gdasd">
                                        <ul>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities($this->lang->line('English'))?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities($this->lang->line('Spanish'))?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <?php } ?>
                                <li class="mar">
                                    <i>&nbsp;</i><i>&nbsp;</i><i>&nbsp;</i>
                                    <div class="asd" style="top:5px;">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('help'); ?>"
                                                    <?php if($this->uri->segment(1) == 'help') echo "class='active'"; ?>><?php echo $this->lang->line('Help');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('about-us'); ?>"
                                                    <?php if($this->uri->segment(1) == 'about-us') echo "class='active'"; ?>><?php echo $this->lang->line('About_Us');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'privacy-terms') echo "class='active'"; ?>><?php echo $this->lang->line('Privacy_Terms');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('terms'); ?>"
                                                    <?php if($this->uri->segment(1) == 'terms') echo "class='active'"; ?>><?php echo $this->lang->line('Terms_condition');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php }?>
                <?php if(($this->uri->segment(1)!='' && $this->session->userdata('u_id')=='' && $this->uri->segment(1)!='find') || ( $this->session->userdata('u_id'))) {?>
                <div class="serch" id="serinp">
                    <div class="search-div serlg">
                        <div class="arow" style="right:370px;left:initial;"></div>
                        <div class="search-div-inner">
                            <div class="unit size5of7">
                                <?php $attributes = array('name' => 'searchForm','class'=>'form-horizontal','id'=>'searchForm','method'=>'post');
										echo form_open_multipart('',$attributes); ?>
                                <div class="dropdown callout search_input">
                                    <input type="text" class="dropdown-toggle capitalize ellipsize searchInner"
                                        onclick="ab();" id="popup"
                                        placeholder="<?php echo $this->lang->line('All_Lacanchita');?>">
                                </div>
                                <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a>
                                <a href="javascript:void(0)" id="icon-keyword-search-glass"
                                    class="icon_search_inner scrollsearch"><i class="icon-search"></i></a>
                                <div><?php echo $this->lang->line('within');?></div>
                                <div class="dropdown callout center" onclick="ab1();">
                                    <a class="dropdown-toggle"
                                        id="s_miles"><?php if($this->input->get('dist')==''){ echo "50 ". $this->lang->line('miles');} else { echo $this->input->get('dist').' miles';}?></a>
                                    <ul class="dropdown-menu" id="simple-radius" style="margin-left: -9px;">
                                        <div class="arow"></div>
                                        <li onclick="c_search_dist(10);"><a href="javascript:void(0)">10
                                                <?php echo $this->lang->line('miles');?></a></li>
                                        <li onclick="c_search_dist(50);"><a href="javascript:void(0)">50
                                                <?php echo $this->lang->line('miles');?> </a></li>
                                        <li onclick="c_search_dist(100);"><a href="javascript:void(0)">100
                                                <?php echo $this->lang->line('miles');?></a></li>
                                        <li onclick="c_search_dist(250);"><a href="javascript:void(0)">250
                                                <?php echo $this->lang->line('miles');?></a></li>
                                        <li onclick="c_search_dist(500);"><a href="javascript:void(0)">500
                                                <?php echo $this->lang->line('miles');?></a></li>
                                        <li onclick="c_search_dist(1000);"><a href="javascript:void(0)">1000
                                                <?php echo $this->lang->line('miles');?></a></li>
                                    </ul>
                                </div>
                                <div><?php echo $this->lang->line('of');?> </div>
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
                                            placeholder="<?php echo $this->lang->line('City_or_postal_code');?>"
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
            <div class="crban crbanlgdes" style="padding-top:7%;">
            </div>
        </div>
    </div>