<?php header('Content-Type: text/html; charset=ISO-8859-1'); ?>
<!------------------------------Start Share Div---------------------------------->
<div class="mp" id="sharepopups">
    <div align="center" class="ppot">
        <div style="display:table; height:100%;">
            <div style=" display:table-cell; vertical-align:middle;">
                <div class="logb" style="padding:0px;">
                    <img src="<?php echo base_url()?>assets/images/cl.png" class="cl" onclick="closePopup();" alt="cl">
                    
                    <div class="logbim" style="background:#1c9217;padding:0px;">
                        <h1 style="padding:10px;color:#fff;"><?php echo $this->lang->line('Write_Your_Post');?>Share The Link</h1>

                    </div>
                    <div style="padding:15px;">
					 <?php $attributes = array('name' => 'shareval','class'=>'form-horizontal','id'=>'shareval','method'=>'post');
						echo form_open_multipart('',$attributes); ?> 
                        <div class="logbim logbim2" style="padding:0px;border:0px;">
							<div class="1">
                           <div class="writeyourmessage" style="border-bottom:#ddd dotted 1px;" >
                <div class="share11" style="border-bottom:0px;padding-bottom:10px;">
                
                <img src="<?php echo base_url()?>assets/images/share.png" alt="share"> 
                <span><?php echo $this->lang->line('Share');?>:</span>
                <div style="float:left; margin:0px 0px 0px 10px; padding:0px; position:relative;">
                <select name="sharetype"  id="owntime"  style="background:#fff;border:1px solid #ddd;color:#797979;float:left;margin:0px;padding:0px;margin:-5px 10px 0px 0px;padding:4px 4px 4px 10px;border-radius:2px;width:290%;font-size:13px;">
                 <option value="public"><?php echo $this->lang->line('Public');?></option>
                 <option value="friends"><?php echo $this->lang->line('Friends');?></option>
                 <option value="onlyme"><?php echo $this->lang->line('Only_me');?></option>
                </select>
                </div>
                </div>
                          </div>  </div>
                            <div class="l"><div class="usrnm" style="width:100%; text-align:left;padding:10px 0px;">
                 		<textarea id="sharemsg" name="sharemsg" placeholder="<?php echo $this->lang->line('Write_Your_Post');?>" style="resize:none;width:100%;border:1px solid #ddd;padding:10px;height:70px;"></textarea>
				 			</div> 
                            </div> 
                        </div>  
                        <div class="usrnm usrnmbt" style="overflow:visible;clear:both;padding:0px;">
						<div class="facebooksharefcb" id="ss3"  value="">
				
			</div>  
                            <div class="fcbbutton">
              <p>            
			<input type="button" value="<?php echo $this->lang->line('Share_Status');?>" name="share" id="share" onClick="sharestatus();" class="btn btn-green" style="font-size:12px;padding:8px 15px; margin-right:10px;">
			<input type="button" value="<?php echo $this->lang->line('Cancel');?>" class="btn btn-green" onclick="closePopup();" style="font-size:12px;padding:8px 15px;">
              </p>
              </div>
                        </div>
                  <?php echo form_close(); ?>
					</div> 
                </div>
            </div>
        </div>
		<div id="loading" style="position: absolute;left: 0px;right: 0px;top:45%;bottom: 0px;display:none;" ><img src='images/loader.gif' alt="loader"></div>						
    </div>
    <div class="ppotout">
    </div>
</div>
<!------------------------------End Share Div---------------------------------->