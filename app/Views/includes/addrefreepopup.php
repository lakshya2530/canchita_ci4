<!-- Add Refree Popup start here -->
<div class="mp" id="addrefreeppsup">
  <div align="center" class="ppot">
    <div style="display:table; height:100%;">
      <div style=" display:table-cell; vertical-align:middle;">
        <div class="logb"> <img src="<?php echo base_url()?>assets/images/cl.png" class="cl" alt="cl">
          <div class="logbim">
            <h1><?php echo $this->lang->line('Add_Refree');?></h1>
          </div>
          <div class="logbim logbim2">
		  <?php $attributes = array('name' => 'frmRefree','class'=>'form-horizontal','id'=>'frmRefree','method'=>'post');
				echo form_open_multipart('',$attributes); ?>                  
            <div class="l"  id="addName">
              <div class="usrnm">
                <label><?php echo $this->lang->line('Name');?>:</label>
                <input class="ussel" type="text" id="rName" name="rName" value=""/>
              </div>
            </div>
            </div>
            <div class="usrnm usrnmbt">
              <input type="button" id="submitRefree" value="<?php echo $this->lang->line('Add_Refree');?>" class="btn btn-red btnfull" style="float:right;margin-top:0px;margin-right:0px;" />
            </div>
          <?php echo form_close(); ?> 
        </div>
      </div>
    </div>
  </div>
  <div class="ppotout"> </div>
</div>
<!-- Add Field Popup end here -->

<script>


$("#submitRefree").click(function () { 
    var rname = $('#rName').val();
	var league_id = '<?php echo $this->uri->segment('2');?>';
	var page_name = '<?php echo $this->uri->segment('2');?>';
	$.ajax({
	type: 'POST',
	url: '<?php echo base_url();?>league/add_refree',
	data:{league_id : league_id, rname : rname },
	success: function(res)
	{
	if(rname != ''){
	if(page_name == 'league_details'){
		$("#divMain").append("<tr><td>"+rname+"</td><td><input type='checkbox' name='refreeName[]' value = '"+res+"' onClick='update_refree(this.value)'></td></tr>");
		$('#blankTr2').hide();
		}
	else{
		$("#divMain").append("<tr><td>"+rname+"</td><td><input type='checkbox' name='refreeName[]' value = '"+res+"'></td></tr>");
	}
	}
	$("#addrefreeppsup").hide(); 
	$('#rName').val('');
	}
	});
	 return false;
 });

function update_refree(id){
$('#succesMsg').html('');
	var league_id = '<?php echo $this->uri->segment('2');?>';
	$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>league/insert_leg_ref_mapping',
		data: {leagueId:league_id, refree_id:id},
		success: function(res)
		{
		 	$('#succesMsg').html('<?php echo $this->lang->line('Status_is_Updated');?>');
		}
	});
}

function chk_refree_box(val,st){
$('#succesMsg').html('');

	var league_id = '<?php echo $this->uri->segment('2');?>';
	var status;
	//alert(st); return false;
		if(st == 1) {
			status = 0;
		} else {
			status = 1;
		}
		$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>league/update_leg_ref_mapping',
		data: {leagueId:league_id, refree_id:val, status:status},
		success: function(res)
		{
		 	$('#succesMsg').html('<?php echo $this->lang->line('Status_is_Updated');?>');
		}
        });
}

</script>