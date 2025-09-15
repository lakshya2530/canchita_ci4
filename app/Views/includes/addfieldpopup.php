<!-- Add Field Popup start here -->
	<div class="mp" id="addfielsppsup">
<div align="center" class="ppot">
  					<div style="display:table; height:100%;">
						<div style=" display:table-cell; vertical-align:middle;">
                        <div class="logb">
                            <img src="<?php echo base_url()?>assets/images/cl.png" class="cl" alt="cl">

    <div class="logbim">
      <h1><?php echo $this->lang->line('Add_Fields');?></h1>
      
      </div>
      <div class="logbim logbim2">
        
      <div class="l">
      <div class="usrnm">
      <label><?php echo $this->lang->line('Field_Name');?> :</label>
      <input class="ussel" type="text" placeholder="" id="fName" name="fName">
      
      </div>
      </div>
      <div class="l">
      <div class="usrnm" style="margin-bottom:20px;">
      <label><?php echo $this->lang->line('Location');?> :</label>
      <input class="ussel" type="text" placeholder=""  id="fLocation" name="fLocation">
     
      </div>
      </div> 
      </div>  
      <div class="usrnm usrnmbt">
        <input type="submit" value="<?php echo $this->lang->line('Add_Fields');?>" class="btn btn-red btnfull" style="float:right;margin-top:0px;margin-right:0px;" id="addField"/>
      </div>   
      </div>
                      </div>
  					</div>
</div>
<div class="ppotout">
</div>
</div>

<!-- Add Field Popup end here -->

<script>

$("#addField").click(function () { 
    var fieldname = $('#fName').val();
	var fieldlocation = $('#fLocation').val();
	var league_id = '<?php echo $this->uri->segment('2');?>';
	var page_name = '<?php echo $this->uri->segment('2');?>';
	
	$.ajax({
	type: 'POST',
	url: '<?php echo base_url();?>league/add_fields',
	data:{league_id : league_id, fieldname : fieldname, fieldlocation : fieldlocation },
	success: function(res)
	{
		if(fieldname != '' || fieldlocation != ''){
			if(page_name == 'league_details'){
				$("#tableMain").append("<tr><td>"+fieldname+"</td><td>"+fieldlocation+"</td><td><input type='checkbox' name='fieldName[]' value = '"+res+"' onClick='update_field(this.value)'></td></tr>");
					$('#blankTr').hide();
			}else{
				$("#tableMain").append("<tr><td>"+fieldname+"</td><td>"+fieldlocation+"</td><td><input type='checkbox' name='fieldName[]' value = '"+res+"'></td></tr>");
					
			}
				
		}
			
	 $("#addfielsppsup").hide(); 
	 $('#fName').val('');
	 $('#fLocation').val('');
	 
	}
	});
	 return false;
 });

function update_field(id){
$('#succesMsg1').html('');
	var league_id = '<?php echo $this->uri->segment('2');?>';
	$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>league/insert_leg_fld_mapping',
		data: {leagueId:league_id, field_id:id},
		success: function(res)
		{
		 	$('#succesMsg1').html('<?php echo $this->lang->line('Status_is_Updated');?>');
		}
	
	
	});
}

function chk_field_box(val,status){
$('#succesMsg1').html('');
	var league_id = '<?php echo $this->uri->segment('2');?>';
	var status;
		 if(status == 1) {
			status = 0;
		} else {
			status = 1;
		}
          //alert(status); return false;
			$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>league/update_leg_fld_mapping',
		data: {leagueId:league_id, field_id:val, status:status},
		success: function(res)
		{
		 	$('#succesMsg1').html('<?php echo $this->lang->line('Status_is_Updated');?>');
		}
        });
		
}

</script>
