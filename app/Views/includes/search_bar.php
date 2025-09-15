<div class="banner">
    <div class="banner-text">
        <div class="container">
            <div class="banner-text-inner bnwd">
                <h1><?php echo $this->lang->line('Lacanchita_are');?></h1>
                <p><?php echo $this->lang->line('neighbors');?><br><?php echo $this->lang->line('something');?></p>
            </div>
        </div>
    </div>
    <div class="search-div">
        <div class="container">
            <div class="search-div-inner bnwd">
                <div class="unit size5of7">
                    <?php $attributes = array('name' => 'searchForm','class'=>'form-horizontal','id'=>'searchForm','method'=>'post');
				echo form_open_multipart('',$attributes); ?>
                    <div class="dropdown callout">

                        <input type="hidden" value="" id="pppage">
                        <input type="hidden" value="" id="pptype">
                        <input type="hidden" value="" id="sstype">
                        <input type="hidden" value="" id="center_lat_lon">


                        <?php if($this->input->get('sport')){ if($this->input->get('sport')==1) $sprt='Soccer'; else $sprt='Basketbal'; } else{ $sprt='';}?>
                        <input type="text" class="dropdown-toggle capitalize ellipsize searchOuter"
                            value="<?php echo $sprt ?>" id="popup" onclick="ab()"
                            placeholder="<?php echo $this->lang->line('All');?>">
                        <ul class="dropdown-menu" id="simple-criteria" style="width:273px;">
                            <div class="arow"></div>
                            <li onclick="c_search_sport('All')"><a
                                    href="javascript:void(0);"><b><?php echo $this->lang->line('Sports');?></b></a></li>
                            <?php foreach($sports as $spt){ ?>
                            <!--
									<li onclick = "sportSearch('<?=$spt->sportName;?>')"><a href="javascript:void(0);" ><?=$spt->sportName;?></a></li>                
									-->
                            <li onclick="c_search_sport('<?=$spt->sportId;?>')"><a
                                    href="javascript:void(0);"><?=$spt->sportName;?></a></li>
                            <?php }?>

                        </ul>
                    </div>
                    <a href="#" id="icon-keyword-x" class="hidden"><i class="icon-circle-x"></i></a>
                    <a href="javascript:void(0);" id="icon-keyword-search-glass" class="icon_search_outer"><i
                            class="icon-search"></i></a>
                    <div><?php echo $this->lang->line('within');?></div>
                    <div class="dropdown callout center" onClick="ab1();"><a class="dropdown-toggle"
                            id="s_miles"><?php if($this->input->get('dist')==''){ echo $this->lang->line('any_distance');} else { echo $this->input->get('dist').' miles';}?></a>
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
                        <a class="dropdown-toggle" id="curAddress" onClick="ab2();">
                            <?php
				if($this->input->get('center_location'))
				{
					echo $this->input->get('center_location');
				}
				else 
				{
				echo urldecode($this->session->userdata('curAddress'));
				 }?>
                        </a>
                        <div class="dropdown-menu" id="simple-location" style="min-width:300px;">
                            <div class="arow"></div>
                            <input type="text" size="100" id="searchingLoc" onkeyup="search_loc(this.value);"
                                maxlength="100" placeholder="<?php echo $this->lang->line('City_or_postal_code');?>"
                                class="ui-autocomplete-input searchloc">
                            <style>
                            .loc_seach {
                                background: #c2c2c2;
                                display: block;
                            }

                            .loc_seach_ul li {
                                cursor: pointer;
                            }

                            .loc_seach_ul li:hover {
                                background: #000;
                            }
                            </style>
                            <div class="loc_seach">
                                <ul class="loc_seach_ul" id="loc_seach_ul"></ul>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                </div>
                <div class="btmmen">
                    <input type="button" <?php if($this->uri->segment(2)=='league') {?>style=" background:#000;"
                        <?php }?> class="blzck" value="<?php echo $this->lang->line('Leagues')?>"
                        onClick="c_search('league');">
                    <input type="button" <?php if($this->uri->segment(2)=='team') {?>style=" background:#000;"
                        <?php }?>class="blzck" value="<?php echo $this->lang->line('Teams')?>"
                        onClick="c_search('team');">
                </div>
            </div>
        </div>
    </div>
</div>
</div>