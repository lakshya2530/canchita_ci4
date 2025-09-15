 <link href="css/css.css" rel="stylesheet" type="text/css">
  <link href="bootstrap/css/bootstrap-theme.css" rel="stylesheet" type="text/css">
  <link href="bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="bootstrap/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css">
  <link href="<?php echo base_url()?>assets/css/jquery.multiselect.css" rel="stylesheet" type="text/css">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
  <link href="<?php echo $this->config->item('base_url')?>assets/css/jquery-ui.css" rel="stylesheet" type="text/css">
  <style>
  #notification_li{position:relative}
  #notificationContainer {
   background-color: #fff;
   border: 1px solid rgba(100, 100, 100, .4);
   -webkit-box-shadow: 0 3px 8px rgba(0, 0, 0, .25);
   overflow: visible;
   position: absolute;
   top: 30px;
   margin-left: -170px;
   width: 400px;
   z-index: -1;
   display: none;
  }
  #notificationContainer:before {
   content: '';
   display: block;
   position: absolute;
   width: 0;
   height: 0;
   color: transparent;
   border: 10px solid black;
   border-color: transparent transparent white;
   margin-top: -20px;
   margin-left: 188px;
  }
  #notificationTitle {
   z-index: 1000;
   font-weight: bold;
   padding: 8px;
   font-size: 13px;
   background-color: #ffffff;
   width: 384px;
   border-bottom: 1px solid #dddddd;
  }
  #notificationsBody {
   padding: 33px 0px 0px 0px !important;
   min-height:300px;
  }
  #notificationFooter {
   background-color: #e9eaed;
   text-align: center;
   font-weight: bold;
   padding: 8px;
   font-size: 12px;
   border-top: 1px solid #dddddd;
  }
  #notification_count {
   padding: 3px 7px 3px 7px;
   background: #cc0000;
   color: #ffffff;
   font-weight: bold;
   margin-left: 77px;
   border-radius: 9px;
   position: absolute;
   margin-top: -11px;
   font-size: 11px;
  }
  
  li.userim:hover .asd{display:block;}
  .asdsmall{left:55px;}
  .asdsmall ul{min-width:65px;}

.border-bg {margin-top: 50px;}
.postedcommentonly{ display:block; overflow:hidden; clear:both; margin:10px 0px 0px 0px; padding:7px 0px 7px 0px; background:#f6f7f8; border-radius:4px; border:#dfe0e4 solid 1px;}
.postgreat{ width:100%; float:left; margin:0px; padding:0px; border-bottom:#dddddd solid 1px;}
.postgreat img{ float:left; margin:10px; padding:0px; border:#dddddd solid 1px;}
.postgreat a{float:left; margin:8px 0px 0px; padding:0px; color:#5954b2; font-size:14px; font-weight:bold;}
.postgreat span{ float:left; margin:10px 5px 0px 4px; padding:0px; color:#a5a1a1; font-size:14px; font-weight:normal;}

.pofont p.cbid{ text-align:center;}
.pobid-div{ text-align:center;}
.popup .atnyform h2{ text-align:center;}
.share11{ width:100%; float:left; border-bottom:#ddd solid 1px; margin:0px; padding:0px 0px 5px 0px;}
.share11 span{ float:left; color: #333;font-size: 13px;font-weight: normal;margin:0px 0px 0px 5px;padding: 0;}
.share11 img{ float:left; margin:0px; padding:0px;}
.facebooksharefcb{ width:100%; float:left; margin:5px 0px 5px 0px; padding:0px;}
.onourtimeline{ float:left; margin:-2px 0px 0px 0px; padding:0px;}
.onourtimeline a{ text-decoration:none; margin:0px; color:#000; font-size:13px; font-weight:normal; padding:3px 5px 2px 12px; border:#999999 solid 1px; background:url(images/fcbbg.png) repeat-x;}
.verynice{width:85%; padding:0px; margin:3px 0px 0px 0px; float:left;}
.verynice span{ float:left; margin:0px; padding:0px; font-size:13px; font-weight:normal; color:#3e3e3e;}
.verynice .likewith{ float:left; margin:0px 7px 0px 10px; padding:0px;}
.verynice .likewith img{ float:left;margin:0px 5px 0px 0px; width:auto; height:auto; padding:0px; border:none;}
.verynice .likewith a{color:#5954b2; font-size:14px; font-weight:normal; margin:0px; padding:0px; text-decoration:none;}
.count{float:left; margin:0px 10px 0px 0px; padding:2px 0px 0px 0px;background:url(images/com.png) no-repeat left; border-radius:0px 6px 6px 0px;height:16px; color:#1f2024; width:36px; text-align:center; font-size:11px; font-weight:normal; font-family:Arial;}

.creatvideo{ position:absolute; top:0px; bottom:0px; min-height:45px; left:0px; right:0px; background:#f9f9f9; margin:0px; padding:0px;}
.creatleft{ width:47%; float:left; text-align:center; margin:0px 5px 0px 0px; padding:5px; min-height:54px;}
.creatleft a{text-align:center; width:100%; margin-top:19px; font-size:12px; font-weight:bold; color:#3E3E3E;}
.creatleft a:hover{text-align:center; text-decoration:underline; width:100%; margin-top:19px;font-size:12px; font-weight:bold; color:#3E3E3E;}
.creatright{ width:49%; float:left; margin:0px 0px 0px 5px; padding:5px; min-height:39px;}
.creatright a{text-align:center; width:100%; margin-top:19px;font-size:12px; font-weight:bold; color:#3E3E3E;}
.creatright a:hover{text-align:center; text-decoration:underline; width:100%; margin-top:19px;font-size:12px; font-weight:bold; color:#3E3E3E;}
.rightborder{ float:left; width:2px; margin:0px; min-height:64px; padding:0px;/* background:url(../images/rightborder.png) repeat-y;*/}
.absd {position:absolute;width:160px;background: none repeat scroll 0 0 padding-box rgba(255, 255, 255, 0.98);border: 1px solid rgba(100, 100, 100, 0.4);border-radius: 3px;box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);margin: 0;padding: 0;   right: 7px;top: 15px;}
.absd a{ display:block;clear:both;padding:5px 10px;color:#000;transition:1s;font-size:13px;}
.absd a:hover{background:#1c9217;color:#fff;transition:1s;}
.newchampion{position:relative;}
.sett{position:absolute;right:0px;top:0px;}
</style>
