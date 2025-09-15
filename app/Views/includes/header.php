<?php
// Allow CORS
header("Access-Control-Allow-Origin: *");

// Load helpers & services
use CodeIgniter\HTTP\URI;

// Get URI segment
$uri = current_url(true);
$segment1 = $uri->getSegment(1);

if(empty($segment1)){
    $segment1 = 'home';
}

// Load model
$pageModel = new \App\Models\AdminModel();
$page_data = $pageModel->SinglePageDataFetch($segment1);

$pageTitle = !empty($page_data) ? $page_data[0]->page_title : config('App')->siteName;

// Function to convert Spanish accents
function span_accent($wordz) { 
    $replace = [
        "Á"=>"&Aacute;", "É"=>"&Eacute;", "Í"=>"&Iacute;", "Ó"=>"&Oacute;", "Ú"=>"&Uacute;", "Ñ"=>"&Ntilde;", "Ü"=>"&Uuml;",
        "á"=>"&aacute;", "é"=>"&eacute;", "í"=>"&iacute;", "ó"=>"&oacute;", "ú"=>"&uacute;", "ñ"=>"&ntilde;", "ü"=>"&uuml;",
        "¿"=>"&iquest;", "¡"=>"&iexcl;", "€"=>"&euro;", "«"=>"&laquo;", "»"=>"&raquo;", "‹"=>"&lsaquo;", "›"=>"&rsaquo;"
    ];
    return strtr($wordz, $replace);
}

// Load session service
$session = \Config\Services::session();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no" />

    <title><?= esc($pageTitle); ?></title>
    <meta name="description" content="<?= esc($page_data[0]->page_meta_description ?? ''); ?>">
    <meta name="keywords" content="<?= esc($page_data[0]->page_meta_tag ?? ''); ?>">

    <?php if (service('uri')->getSegment(1) !== 'help') : ?>
        <base href="<?= base_url('assets/'); ?>">
    <?php endif; ?>

    <?php echo view('includes/header_css') ?>

    <?php if (service('uri')->getSegment(1) !== '') : ?>
        <script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
</head>

<body>
    <div id="loader" style="z-index:999999999999 !important">
        <center><img src="<?= base_url('images/loading.gif') ?>"></center>
    </div>
    
    <?php 
    $siteModel = new \App\Models\SiteModel();
    $getLanData = $siteModel->fetch_language_data(); 
    ?>

    <div class="wrapper">
        <div class="header">
            <div class="container">
                <?php 
                $db = \Config\Database::connect();
                $u_data = $db->table('user')->where('u_id', session()->get('u_id'))->get()->getRow();
                ?>
                
                <?php if(session()->get('u_id') == '') {?>
                <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                            src="<?= base_url('images/logo.png') ?>" alt="logo"></a></div>
                <nav class="navbar navbar-default navbar-static-top hdbg">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed">
                            <span class="sr-only"><?= lang('App.Toggle_navigation');?></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div id="navbar" class="navbar-collapse collapse header-inner hdovwd">
                        <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                    src="<?= base_url('images/logo.png') ?>" height="100" alt="logo" /></a>
                        </div>
                        <div class="nav hdovwd">
                            <div class="nav navbar-nav navbar-right menu-right">
                                <?php 		
                                $userid = session()->get('myid');
                                $user_test_id = session()->get('my_fb_id');
                                $user_name = session()->get('myname');					
                                ?>
                                <ul>
                                    <?php if (session()->get('u_id') != '' || $userid != '') { ?>
                                    <li><a class="bttn1"
                                            href="<?php echo base_url('users/my_league'); ?>"><?php echo $u_data->name; ?></a>
                                    </li>
                                    <li><a class="bttn"
                                            href="<?php echo base_url('users/logout'); ?>"><?= lang('App.Log_out');?></a>
                                    </li>
                                    <?php } else { if(service('uri')->getSegment(1) != '' && service('uri')->getSegment(1) != 'find') { ?>
                                    <li id="seric" class="ser mobile_hide autofocus-in"><img
                                            src="<?= base_url('images/search-icon.png') ?>" alt="search">
                                    </li>
                                    <?php } ?>
                                    <li><a class="bttn model_open" href="javascript:;"
                                            id="snsignin"><?= lang('App.SIGN_IN');?></a> </li>
                                    <?php } ?>
                                    <?php if (session()->get('u_id') == ''){ ?>
                                    <li onClick="$('#gdasd').toggle();">
                                        <a class="bttn" href="javascript:;"
                                            id="lagh"><?= lang('App.Language'); ?></a>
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
                                                        href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities(lang('App.English'))?></a>
                                                </li>
                                                <li><a
                                                        href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities(lang('App.Spanish'))?></a>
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
                                                        <?php if(service('uri')->getSegment(1) == 'help') echo "class='active'"; ?>><?= lang('App.Help');?></a>
                                                </li>
                                                <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                        <?php if(service('uri')->getSegment(1) == 'privacy-terms') echo "class='active'"; ?>><?= lang('App.Privacy_Terms');?></a>
                                                </li>

                                                <li><a href="<?php echo base_url('terms'); ?>"
                                                        <?php if(service('uri')->getSegment(1) == 'terms') echo "class='active'"; ?>><?= lang('App.Terms_condition');?></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                <?php if (session()->get('u_id') != '' || $userid != '') {  } else { if(service('uri')->getSegment(1) != '' && service('uri')->getSegment(1) != 'find') { ?>
                <div id="seric" class="ser mobile_show autofocus-in"><img
                        src="<?= base_url('images/search-icon.png') ?>" alt="search-icon"></div>
                <?php } } ?>
                <?php } else { ?>
                <div class="header-inner" style="position:relative;">
                    <div class="mobile_logo"><a href="<?php echo base_url();?>"><img
                                src="<?= base_url('images/logo.png') ?>" alt="logo"></a></div>
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed">
                            <span class="sr-only"><?= lang('App.Toggle_navigation');?></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div class="logo"><a href="<?php echo base_url(); ?>"><img
                                src="<?= base_url('images/logo.png') ?>" height="100" alt="logo"></a></div>
                    <?php if(service('uri')->getSegment(1) != 'privacy-terms' && service('uri')->getSegment(1) != 'about-us' && service('uri')->getSegment(1) != 'help'){ ?>
                    <div class="menu" style="width:86%; ">
                        <div class="menu-leftlogin">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);"><?= lang('App.Create');?></a>
                                    <div class="asd asdcr">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('create-league'); ?>"
                                                    <?php echo (service('uri')->getSegment(1)=='create-league')?'class="active"':'';?>><?= ucfirst(lang('App.LEAGUE'));?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('create-team'); ?>"
                                                    <?php echo (service('uri')->getSegment(1)=='create-team')?'class="active"':'';?>><?= ucfirst(lang('App.TEAM'));?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li id="create_league_li"><a href="<?php echo base_url('league'); ?>"
                                        <?php echo (service('uri')->getSegment(1)=='league')?'class="active"':'';?>><?= lang('App.My_League');?></a>
                                </li>
                                <li id="create_team_li"><a href="<?php echo base_url('team'); ?>"
                                        <?php echo (service('uri')->getSegment(1)=='team')?'class="active"':'';?>><?= lang('App.My_Team');?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-right">
                            <ul>
                                <?php if (session()->get('u_id')) {  ?>
                                <li><?php echo $u_data->name; ?></a></li>
                                <?php } ?>
                                <li class="ser autofocus-in" id="seric"><img
                                        src="<?= base_url('images/search-icon.png.png') ?>" alt="search-icon">
                                </li>
                                <li class="notify" id="notificationLink">
                                    <img src="<?= base_url('images/notify.png') ?>" alt="notify">
                                    <div class="not">
                                        <p id="ncount"></p>
                                    </div>
                                    <!-- notify popup start--->
                                    <div id="notificationContainer">
                                        <div id="notificationTitle"><?= lang('App.Notifications');?>
                                        </div>
                                        <div id="notificationsBody" class="notifications">
                                            <ul class="notifyul" id="notifyul">
                                            </ul>
                                            <div id="notificationFooter"><a href="javascript:void(0);"
                                                    onclick="shownotification();">
                                                    <?= lang('App.See_All');?> </a></div>
                                        </div>
                                    </div>
                                    <!-- notify popup end--->
                                </li>
                                <li class="usrim" style="position:relative;">
                                     <?php if (service('uri')->getSegment(1) == 'help') { ?>
                                       <img src="assets/users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user">
                                   <?php  }?>
                                    <?php if (service('uri')->getSegment(1) != 'help') { ?>
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user">
                                      <?php  }?>
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a
                                                    href="<?php echo base_url('profile'); ?>"><?= lang('App.Profile');?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url('settings'); ?>"><?= lang('App.Change_Password');?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url('users/logout'); ?>"><?= lang('App.Log_out');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <?php if (session()->get('u_id') == ''){ ?>
                                <li onClick="$('#gdasd').toggle();">
                                    <a class="bttn" href="javascript:;"
                                        id="lagh"><?= lang('App.Language'); ?></a>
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
                                                    href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities(lang('App.English'))?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities(lang('App.Spanish'))?></a>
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
                                                    <?php if(service('uri')->getSegment(1) == 'help') echo "class='active'"; ?>><?= lang('App.Help');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('about-us'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'about-us') echo "class='active'"; ?>><?= lang('App.About_Us');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'privacy-terms') echo "class='active'"; ?>><?= lang('App.Privacy_Terms');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('terms'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'terms') echo "class='active'"; ?>><?= lang('App.Terms_condition');?></a>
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
                                
                               <?php if (service('uri')->getSegment(1) == 'help') { ?>
                                   <img src="assets/users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                    alt="user">
                               <?php  }?>
                                <?php if (service('uri')->getSegment(1) != 'help') { ?>
                                <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                    alt="user">
                                <?php  }?>
                               
                            </div>
                            <?php if (session()->get('u_id')) {  ?>
                            <div class="welcome_li_first"><?php echo $u_data->name; ?></div>
                            <?php } ?>
                        </div>
                        <div class="menu-leftlogin">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);"
                                        class="only_desktop_show"><?= lang('App.Create');?></a>
                                    <div class="asd asdcr">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('create-league'); ?>"
                                                    <?php echo (service('uri')->getSegment(1)=='create-league')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?= lang('App.Create');?></span><?= ucfirst(lang('App.LEAGUE'));?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('create-team'); ?>"
                                                    <?php echo (service('uri')->getSegment(1)=='create-team')?'class="active"':'';?>><span
                                                        class="only_mobile_text "><?= lang('App.Create');?></span><?= ucfirst(lang('App.TEAM'));?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li id="create_league_li"><a href="<?php echo base_url('league'); ?>"
                                        <?php echo (service('uri')->getSegment(1)=='league')?'class="active"':'';?>><?= lang('App.My_League');?></a>
                                </li>
                                <li id="create_team_li"><a href="<?php echo base_url('team'); ?>"
                                        <?php echo (service('uri')->getSegment(1)=='team')?'class="active"':'';?>><?= lang('App.My_Team');?></a>
                                </li>
                            </ul>
                        </div>
                        <div class="menu-right">
                            <ul class="desktop_blk">
                                <?php if (session()->get('u_id')) {  ?>
                                <li class="welcome_li"><?php echo $u_data->name; ?></a></li>
                                <?php } ?>
                                <li class="ser autofocus-in" id="seric"><img
                                        src="<?= base_url('images/search-icon.png') ?>" alt="search-icon">
                                </li>
                                <li class="notify" id="notificationLink">
                                    <img src="<?= base_url('images/notify.png') ?>" alt="notify">
                                    <div class="not">
                                        <p id="ncount"></p>
                                    </div>
                                    <!-- notify popup start--->
                                    <div id="notificationContainer">
                                        <div id="notificationTitle"><?= lang('App.Notifications');?>
                                        </div>
                                        <div id="notificationsBody" class="notifications">
                                            <ul class="notifyul" id="notifyul">
                                            </ul>
                                            <div id="notificationFooter"><a href="javascript:void(0);"
                                                    onclick="shownotification();">
                                                    <?= lang('App.See_All');?> </a></div>
                                        </div>
                                    </div>
                                    <!-- notify popup end--->
                                </li>
                                <li class="usrim" style="position:relative;">
                                    <?php if (service('uri')->getSegment(1) == 'help') { ?>
                                       <img src="assets/users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user">
                                   <?php  }?>
                                    <?php if (service('uri')->getSegment(1) != 'help') { ?>
                                    <img src="users_pic/<?php echo $u_data->image ? $u_data->image : 'noi.jpg'; ?>"
                                        alt="user">
                                      <?php  }?>
                                    <div class="asd">
                                        <ul>
                                            <div class="arow"></div>
                                            <li><a href="<?php echo base_url('profile'); ?>">Profile</a></li>
                                            <li><a
                                                    href="<?php echo base_url('settings'); ?>"><?= lang('App.Change_Password');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('users/logout'); ?>">Log out</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <?php if (session()->get('u_id') == ''){ ?>
                                <li onClick="$('#gdasd').toggle();">
                                    <a class="bttn" href="javascript:;"
                                        id="lagh"><?= lang('App.Language'); ?></a>
                                    <div class="asd11" id="gdasd">
                                        <ul>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/english"><?php echo htmlentities(lang('App.English'))?></a>
                                            </li>
                                            <li><a
                                                    href="<?php echo base_url()?>site/language_change/spanish"><?php echo htmlentities(lang('App.Spanish'))?></a>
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
                                                    <?php if(service('uri')->getSegment(1) == 'help') echo "class='active'"; ?>><?= lang('App.Help');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('about-us'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'about-us') echo "class='active'"; ?>><?= lang('App.About_Us');?></a>
                                            </li>
                                            <li><a href="<?php echo base_url('privacy-terms'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'privacy-terms') echo "class='active'"; ?>><?= lang('App.Privacy_Terms');?></a>
                                            </li>

                                            <li><a href="<?php echo base_url('terms'); ?>"
                                                    <?php if(service('uri')->getSegment(1) == 'terms') echo "class='active'"; ?>><?= lang('App.Terms_condition');?></a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php }?>
                <?php if((service('uri')->getSegment(1) != '' && session()->get('u_id') == '' && service('uri')->getSegment(1) != 'find') || (session()->get('u_id'))) {?>
                <div class="serch" id="serinp">
                    <div class="search-div serlg">
                        <div class="arow" style="right:370px;left:initial;"></div>
                        <div class="search-div-inner">
                            <div class="unit size5of7">
                                <?php $attributes = ['name' => 'searchForm', 'class' => 'form-horizontal', 'id' => 'searchForm', 'method' => 'post'];
                                echo form_open_multipart('',$attributes); ?>
                                <div class="dropdown callout search_input">
                                    <input type="text" class="dropdown-toggle capitalize ellipsize searchInner"
                                        onclick="ab();" id="popup"
                                        placeholder="<?= lang('App.All_Lacanchita');?>">
                                </div>
                                <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a>
                                <a href="javascript:void(0)" id="icon-keyword-search-glass"
                                    class="icon_search_inner scrollsearch"><i class="icon-search"></i></a>
                                <div><?= lang('App.within');?></div>
                                <div class="dropdown callout center" onclick="ab1();">
                                    <a class="dropdown-toggle"
                                        id="s_miles"><?php if(service('request')->getGet('dist') == ''){ echo "50 ". lang('App.miles');} else { echo service('request')->getGet('dist').' miles';}?></a>
                                    <ul class="dropdown-menu" id="simple-radius" style="margin-left: -9px;">
                                        <div class="arow"></div>
                                        <li onclick="c_search_dist(10);"><a href="javascript:void(0)">10
                                                <?= lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(50);"><a href="javascript:void(0)">50
                                                <?= lang('App.miles');?> </a></li>
                                        <li onclick="c_search_dist(100);"><a href="javascript:void(0)">100
                                                <?= lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(250);"><a href="javascript:void(0)">250
                                                <?= lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(500);"><a href="javascript:void(0)">500
                                                <?= lang('App.miles');?></a></li>
                                        <li onclick="c_search_dist(1000);"><a href="javascript:void(0)">1000
                                                <?= lang('App.miles');?></a></li>
                                    </ul>
                                </div>
                                <div><?= lang('App.of');?> </div>
                                <div class="dropdown callout center">
                                    <a class="dropdown-toggle" id="curAddress" onclick="ab2();">
                                        <?php
                                        if(service('request')->getGet('center_location'))
                                        {
                                            echo service('request')->getGet('center_location');
                                        }
                                        else 
                                        {
                                            $locations = json_decode(session()->get('current_address'), true);
                                            if($locations['geoplugin_city'] != ""){
                                                echo $locations['geoplugin_city']; 
                                            }else{
                                                echo lang('App.Unknown_City'); 
                                            }
                                            echo ', 	'.$locations['geoplugin_countryName'];
                                        }
                                        ?>
                                    </a>
                                    <div class="dropdown-menu" id="simple-location" style="min-width:237px;">
                                        <div class="arow"></div>
                                        <input type="text" size="100" id="gelocation_address_main" maxlength="100"
                                            placeholder="<?= lang('App.City_or_postal_code');?>"
                                            class="ui-autocomplete-input searchloc">
                                    </div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                            <div class="btmmen">
                                <ul class="btmmeinli">
                                    <li class="vl scrollsearch" value="Leagues" onClick="c_search('league');">
                                        <p><?= ucfirst(lang('App.Leagues'));?></p>
                                    </li>
                                    <li class="vl scrollsearch" value="Teams" onClick="c_search('team');">
                                        <p><?= ucfirst(lang('App.Teams'));?></p>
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