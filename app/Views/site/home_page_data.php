<?php 
$currentlang = session('lang') ?? 'English';
$defaultImage = ($currentlang == 'spanish') ? 'spa_noimage.png' : 'eng_noimage.png';
?>

<?php 
// Check if $getData is set and valid
if (isset($getData) && !empty($getData) && is_countable($getData)) {
    $data = count($getData);
    $i = 0;
    $no_img = 0;
    $counter = 0;
    $load_more = 0;
    
    foreach($getData as $getD){
        $lid = $getD->id;
        $uri = $getD->uri;
        $res_time = $getD->time;
        $date_d = date("d", strtotime($res_time));
        $date_m = date("m", strtotime($res_time));
        $date_t = date("h:i A", strtotime($res_time));
        
        if(!empty($type)){
            $getD->type = $type;
            $uid = session('u_id');
            if($type == 'league'){
                $getD->name = $getD->league_name;
                if(isset($uid) && $uid == $getD->uid && $getD->status == 'Created'){
                    $page_url = base_url('league-steps/'.$uri);
                } else {
                    $page_url = base_url('league-details/'.$uri);
                }

                $img_url = file_exists('assets/league_pic/'.$getD->league_image) ? base_url().'image.php?width=280px&height=170px&image='.base_url('assets/league_pic/'.$getD->league_image) : base_url().'image.php?width=280px&height=170px&image='.base_url('assets/league_pic/'.$getD->league_image);
                $file_path = file_exists('assets/league_pic/'.$getD->league_image);

                $getD->image = $getD->league_image;
                $getD->role = $getD->league_role;
                
                $location = "";
                if($getD->country != ''){
                    $location = $getD->country;
                }
                if($getD->city != ''){
                    $location = $getD->city.", ". $getD->country;
                }
                if($getD->city == ''){
                    $location = $getD->state.", ". $getD->country;
                }
                if($getD->city == '' && $getD->state == ''){
                    $location = $getD->country;
                }

            } else if($type == 'team'){
                $page_url = base_url('team-details/'.$uri);
                $getD->name = $getD->t_name;
                
                $img_url = file_exists('assets/team_pic/'.$getD->t_image) ? base_url().'image.php?width=355px&height=170px&image='.base_url('assets/team_pic/'.$getD->t_image) : base_url('assets/team_pic/'.$getD->t_image);
                $file_path = file_exists('assets/team_pic/'.$getD->t_image);

                $getD->image = $getD->t_image;
                $getD->role = $getD->t_role;
                
                $location = "";
                if($getD->t_country != ''){
                    $location = $getD->t_country;
                }
                if($getD->t_city != ''){
                    $location = $getD->t_city.", ". $getD->t_country;
                }
                if($getD->t_city == ''){
                    $location = $getD->t_state.", ". $getD->t_country;
                }
                if($getD->t_city == '' && $getD->t_state == ''){
                    $location = $getD->country;
                }
            }

        } else {
            if($getD->type == 'league'){
                $uid = session('u_id');
                if(isset($uid) && $uid == $getD->user_id && $getD->status == 'Created'){
                    $page_url = base_url('league-steps/'.$uri);
                } else {
                    $page_url = base_url('league-details/'.$uri);
                }

                $img_url = file_exists('assets/league_pic/'.$getD->image) ? base_url().'image.php?width=280px&height=170px&image='.base_url('assets/league_pic/'.$getD->image) : base_url().'image.php?width=280px&height=170px&image='.base_url('assets/league_pic/'.$getD->image);
                $file_path = file_exists('assets/league_pic/'.$getD->image);

            } else if($getD->type == 'team'){
                $page_url = base_url('team-details/'.$uri);
                
                $img_url = file_exists('assets/team_pic/'.$getD->image) ? base_url('assets/team_pic/'.$getD->image) : base_url().'image.php?width=355px&height=170px&image='.base_url('assets/team_pic/'.$getD->image);
                $file_path = file_exists('assets/team_pic/'.$getD->image);
            }
            
            $location = "";
            if($getD->country != ''){
                $location = $getD->country;
            }
            if($getD->cityName != ''){
                $location = $getD->cityName.", ". $getD->country;
            }
            if($getD->cityName == '' && $getD->state == ''){
                $location = $getD->country;
            }
        }
        
        $user_login = session('u_id');
?>
<li class="load_more_<?= $type ?>_<?= $load_more ?>" <?= ($load_more != 0) ? 'style="display:none"' : '' ?>>
    <div class="item_box clearfix">
        <a href="<?= $page_url ?>">
            <figure class="<?= ($file_path && $getD->image) ? 'image_figure' : 'no_image_figure' ?>">
                <?php if($file_path && $getD->image) { ?>
                <img class="img-responsive" src="<?= $img_url ?>" alt="image" />
                <?php } else if($no_img % 2 == 0) { ?>
                <img class="img-responsive" src="<?= base_url('assets/images/'.$defaultImage) ?>" alt="no-image" />
                <?php $no_img++; } else { ?>
                <img class="img-responsive" src="<?= base_url('assets/images/'.$defaultImage) ?>" alt="no-image" />
                <?php $no_img++; } ?>
                <button type="button" class="btn btn-primary league_btn"><?= 
                    (strlen($getD->type) == 4) ? lang('App.Team') : lang('App.League')
                ?></button>
                <div class="blk-div">
                    <div class="icons">
                        <a onclick="postToFeed('<?= $getD->name ?>','<?= $page_url ?>','<?= $getD->description ?>','<?= $img_url ?>');"><i class="f">&nbsp;</i></a> 
                        <a onclick="PopupCenter('http://twitter.com/share?url=<?= $page_url ?>&text=<?= $getD->name ?>', 'myPop1',500,500);" href="javascript:void(0);"><i class="t">&nbsp;</i></a>
                    </div>
                </div>
            </figure>
        </a>
        <a href="<?= $page_url ?>">
            <?php $itemName = $getD->name; ?>
            <h2 title="<?= $itemName ?>"><?= substr($itemName,0,40); if(strlen($getD->name)>40) echo '..'; ?></h2>
        </a>
        <div class="location"><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;<?= $location ?></div>
        <ul class="inner_data clearfix">
            <li>
                <div class="inner_text"><?= lang('App.Sport') ?></div>
            </li>
            <li>
                <div class="inner_text"><?= lang('App.'.trim($getD->sportName)) ?></div>
            </li>
            <?php if(isset($getD->gameType) && $getD->gameType != ''){ ?>
            <li>
                <div class="inner_text"><?= lang('App.Game_Type') ?></div>
            </li>
            <li>
                <div class="inner_text"><?= $getD->gameType ?></div>
            </li>
            <?php } 
            
            if(isset($getD->competition_type) && $getD->competition_type != ''){ ?>
            <li>
                <div class="inner_text"><?= lang('App.Competition_system') ?></div>
            </li>
            <li>
                <div class="inner_text" title="<?= $getD->competition_type ?>">
                    <?= substr($getD->competition_type,0,12); if(strlen($getD->competition_type)>12) echo '..'; ?>
                </div>
            </li>
            <?php } ?>
            <li>
                <div class="inner_text"><?= lang('App.Role') ?></div>
            </li>
            <li>
                <div class="inner_text">
                    <?php  
                    if($getD->role != ''){  
                        $hdjs = array_unique(explode(',', $getD->role));
                        $User_roles = implode(',', $hdjs);
                        echo lang('App.'.$User_roles);
                    } else { 
                        echo lang('App.Guest');
                    }  			
                    ?>
                </div>
            </li>
        </ul>
    </div>
</li>
<?php 
        $counter++;
        
        if(($counter % 8 == 0) && !empty($type)){
            $load_more++;
        }
    } 
    $i++; 
} else {
    // Display message when no data is available
    echo '<li class="no-data-message"><div class="alert alert-info">'.lang('App.No_data_available').'</div></li>';
}
?>