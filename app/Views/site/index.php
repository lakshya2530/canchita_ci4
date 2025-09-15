<?php
$session = session();
$currentlang = $session->get('lang') ?? 'English';
$defaultImage = ($currentlang == 'spanish') ? 'spa_noimage.png' : 'eng_noimage.png';

$obj = new \App\Models\LeagueModel();

if ($session->get('u_id')) {
    echo view('includes/user_header');
} else {
    echo view('includes/header');
    echo view('includes/indexbanner');
}

if ($session->get('current_address')) {
    $lat_lan = json_decode($session->get('current_address'), true);
    $lat     = $lat_lan['geoplugin_latitude'] ?? 0;
    $lon     = $lat_lan['geoplugin_longitude'] ?? 0;
    $lat_lon = $lat . "_" . $lon;
}
?>

<script>
var ajax_search_active = "";
</script>

<div class="main-section mgtp <?= $session->get('u_roles') ? 'baner_login_class' : '' ?>">
    <div class="container">

        <?php if ($session->get('u_id')): 
            $data['getData']  = $getData['league'] ?? [];
            $data1['getData'] = $getData['team'] ?? [];
            $data['type']     = 'league';
            $data1['type']    = 'team';
            $league_count     = count($data['getData']);
            $team_count       = count($data1['getData']);
        ?>

        <div class="upcoming-leagues <?= service('uri')->getSegment(1) == '' ? 'home_page_league_teams' : '' ?>">
            <div class="row">
                <div class="col-sm-12">

                    <div class="lgdescbox lgdescbox_league">
                        <input type="hidden" value="" class="pppageL" id="pppage">
                        <input type="hidden" value="50" class="pptypeL" id="pptype">
                        <input type="hidden" value="" class="sstypeL" id="sstype">
                        <input type="hidden" value="<?= $lat_lon ?? '' ?>" class="center_lat_lon_L" id="center_lat_lon">

                        <ul class="listing listing_T clearfix match_list_items" id="g_search_record_league" style="margin:0px">
                            <h1 class="mbt10 owe_new_heading"><?= lang('App.My_League') ?></h1>

                            <?php 
                            $data['getData'] = array_slice($data['getData'], 0);
                            if(!empty($data['getData'])): ?>
                                <ul class="listing listing_L clearfix match_list_items">
                                    <?= view('site/home_page_data', $data) ?>
                                </ul>
                                <?php if($league_count > 8): ?>
                                    <div class="text-right mbt10">
                                        <button class="load_more_btn btn-green load_more_btn_L load_more_click"
                                                data-totalcount="<?= $league_count ?>" data-text="L"
                                                data-type="league" data-counter="1">
                                            <?= lang('App.Load_more') ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="imgcontant">
                                    <ul class="listing listing_T clearfix match_list_items">
                                        <p><?= lang('App.league_not_found') ?></p>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="border-bg"></div>

                    <div class="lgdescbox lgdescbox_team">
                        <input type="hidden" value="" class="pppageT" id="pppage">
                        <input type="hidden" value="50" class="pptypeT" id="pptype">
                        <input type="hidden" value="" class="sstypeT" id="sstype">
                        <input type="hidden" value="<?= $lat_lon ?? '' ?>" class="center_lat_lon_T" id="center_lat_lon">

                        <ul class="listing listing_T clearfix match_list_items" id="g_search_record_team" style="margin:0px">
                            <h1 class="mbtall10 owe_new_heading"><?= lang('App.My_Team') ?></h1>

                            <?php if(!empty($data1['getData'])): ?>
                                <ul class="listing listing_T clearfix match_list_items">
                                    <?= view('site/home_page_data', $data1) ?>
                                </ul>
                                <?php if($team_count > 8): ?>
                                    <div class="text-right mbt10">
                                        <button class="load_more_btn btn-green load_more_btn_T load_more_click"
                                                data-totalcount="<?= $team_count ?>" data-text="T"
                                                data-type="team" data-counter="1">
                                            <?= lang('App.Load_more') ?>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="imgcontant">
                                    <ul class="listing listing_T clearfix match_list_items">
                                        <p><?= lang('App.team_not_found') ?></p>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <?php else: ?>
            <input type="hidden" value="" id="pppage">
            <input type="hidden" value="50" id="pptype">
            <input type="hidden" value="" id="sstype">
            <input type="hidden" value="<?= $lat_lon ?? '' ?>" id="center_lat_lon">

            <ul class="listing listing_T clearfix match_list_items" id="g_search_record">
                <?= view('site/home_page_data') ?>
            </ul>
        <?php endif; ?>

    </div>
</div>

<input type="hidden" value="1" class="flag">

<?= view('includes/footer') ?>
<?= view('includes/loginpopup') ?>
<?php if(!$session->get('u_id')): ?>
    <?= view('includes/autocomplete_header_js') ?>
<?php endif; ?>

<script>
$(document).ready(function(){
    var uemail = '<?= $uemail ?? '' ?>';
    var teamid = '<?= $teamid ?? '' ?>';
    var leagueId = '<?= $leagueId ?? '' ?>';
    var language = '<?= $language ?? '' ?>';
    if(uemail && (teamid || leagueId)){ 
        setTimeout(function(){
            $("#ppsup").show();
            $('#email').val(uemail);
            $('#language').val(language);

            if(leagueId){
                $('#leagueId').val(leagueId);
            } else {
                $('#teamid').val(teamid);
            }

            $('#uid').val('<?= $uid ?? '' ?>');
            $('#role').val('<?= $role ?? '' ?>');
            $('#from').val('<?= $from ?? '' ?>');
            $('#cname').val('<?= $cname ?? '' ?>');

        }, 1000);
    }
});

$(document).ready(function(){
    $('#loader').show();
    $('ul.listing').css('visibility','hidden');
});

// Facebook login
$('#facebook_login, #facebook_signup').click(function(e) {
    FB.login(function(response) {
        if(response.authResponse) {
            parent.location = '<?= base_url('facebook-login') ?>';
        }
    }, {scope: 'email,read_stream,publish_stream,user_birthday,user_location,user_work_history,user_hometown,user_photos'});
});

function PopupCenter(pageURL, title, w, h) {
    var left = (screen.width/2)-(w/2);
    var top = (screen.height/2)-(h/2);
    window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}

function resizeequalheight() {
    equalHeight($("ul.listing li .item_box"));
}

function equalHeight(group) {
    let tallest = 0;
    group.height('');
    group.each(function() {
        let thisHeight = $(this).height();
        if(thisHeight > tallest) tallest = thisHeight;
    });
    group.height(tallest);
    $('#loader').hide();
    $('ul.listing').css('visibility','visible');
}

<?php if($session->get('u_id')): ?>
// Your scroll/ajax logic for logged-in user
<?php else: ?>
$(document).ready(function() {
    let starts = count_current_records_home();
    get_ajax_home_data(starts);
});

$(window).scroll(function(){
    let c1 = $(window).scrollTop();
    let c2 = $('#g_search_record').height();
    let lih = $('#g_search_record li').height();
    let flag = $('.flag').val();

    if(c2 && (c1+lih >= c2) && flag==1){
        $('.flag').val('2');
        setTimeout(resizeequalheight, 250);
        let starts = count_current_records_home();            
        get_ajax_home_data(starts);
    }
});
<?php endif; ?>

function count_current_records_home(){
    return $(".listing > li:visible").length;
}

<?php if(!empty($udata)): ?>
$(document).ready(function() {
    setTimeout(function() {
        $("#snop").trigger('click');
    }, 10);
});
<?php endif; ?>
</script>
