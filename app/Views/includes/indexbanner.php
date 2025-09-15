<div class="banner">
    <div class="banner-text">
        <div class="container">
            <div class="banner-text-inner bnwd">
                <p>Play what you enjoy the most.</p>
            </div>
        </div>
    </div>
    <div class="search-div">
        <div class="container">
            <div class="search-div-inner bnwd">

                <div class="unit size5of7">
                    <?php $attributes = ['name' => 'searchForm', 'class' => 'form-horizontal', 'id' => 'searchForm', 'method' => 'post'];
                    echo form_open_multipart('', $attributes); ?>
                    <div class="dropdown callout search_input">
                        <?php 
                        $sprt = '';
                        if (service('request')->getGet('sport')) { 
                            if (service('request')->getGet('sport') == 1) {
                                $sprt = 'Soccer'; 
                            } else {
                                $sprt = 'Basketball'; 
                            }
                        }
                        ?>
                        <input type="text" class="dropdown-toggle capitalize ellipsize searchOuter"
                            value="<?= $sprt ?>" id="popup" onclick="ab()"
                            placeholder="<?= lang('App.All') ?>">
                    </div>
                    <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a>
                    <a href="javascript:void(0);" id="icon-keyword-search-glass" class="icon_search_outer"><i
                            class="icon-search"></i></a>
                    <div><?= lang('App.within') ?></div>
                    <div class="dropdown callout center" onClick="ab1();"><a class="dropdown-toggle"
                            id="s_miles"><?php 
                            if (service('request')->getGet('dist') == '') { 
                                echo "50 " . lang('App.miles'); 
                            } else { 
                                echo service('request')->getGet('dist') . ' miles';
                            } 
                            ?></a>
                        <ul class="dropdown-menu" id="simple-radius" style="margin-left: -9px;">
                            <div class="arow"></div>
                            <li onclick="c_search_dist(10);"><a href="javascript:void(0)">10
                                    <?= lang('App.miles') ?></a></li>
                            <li onclick="c_search_dist(50);"><a href="javascript:void(0)">50
                                    <?= lang('App.miles') ?> </a></li>
                            <li onclick="c_search_dist(100);"><a href="javascript:void(0)">100
                                    <?= lang('App.miles') ?></a></li>
                            <li onclick="c_search_dist(250);"><a href="javascript:void(0)">250
                                    <?= lang('App.miles') ?></a></li>
                            <li onclick="c_search_dist(500);"><a href="javascript:void(0)">500
                                    <?= lang('App.miles') ?></a></li>
                            <li onclick="c_search_dist(1000);"><a href="javascript:void(0)">1000
                                    <?= lang('App.miles') ?></a></li>

                        </ul>
                    </div>
                    <div><?= lang('App.of') ?></div>
                    <div class="dropdown callout center">

                        <a class="dropdown-toggle" id="curAddress" onClick="ab2();">
                            <?php
                            if (service('request')->getGet('center_location')) {
                                echo service('request')->getGet('center_location');
                            } else {
                                $locations = json_decode(session('current_address'), true);
                                if ($locations['geoplugin_city'] != "") {
                                    echo $locations['geoplugin_city']; 
                                } else {
                                    echo 'Unknown City';
                                }
                                echo ', ' . $locations['geoplugin_countryName'];
                            }
                            ?>
                        </a>
                        <div class="dropdown-menu" id="simple-location" style="min-width:300px;">
                            <div class="arow"></div>
                            <input type="text" size="100" id="gelocation_address_main" maxlength="100"
                                placeholder="<?= lang('App.City_or_postal_code') ?>"
                                class="ui-autocomplete-input searchloc">
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                <div class="btmmen">
                    <input type="button" <?php if (uri_string() == 'league') { ?>style=" background:#000;"
                        <?php } ?> class="blzck" value="<?= lang('App.Leagues') ?>"
                        onClick="c_search('league');">
                    <input type="button" <?php if (uri_string() == 'team') { ?>style=" background:#000;"
                        <?php } ?>class="blzck" value="<?= lang('App.Teams') ?>"
                        onClick="c_search('team');">
                </div>
            </div>
        </div>

    </div>
</div>