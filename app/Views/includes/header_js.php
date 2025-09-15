<?php if ($this->session->userdata('u_id')) {?>
<script>
	var u_id	=	'<?php echo $this->session->userdata('u_id')?>';
</script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery-1.11.1.js"></script>
<script type="text/javascript">
	var csrf_value = '<?php echo $this->security->get_csrf_hash(); ?>';
	$(document).ready(function() {	
		$.ajaxSetup({
			headers: {
				canchita_tokan: csrf_value,
			}
		});
	});
</script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/site.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/toastr.min.js"></script>
<script type="text/javascript">  
	var site_url = '<?php echo base_url('/'); ?>';
	$(document).ready(function(){
		$('.not').hide();
	});
	var site_url = '<?php echo base_url('/'); ?>';
	var nstatusUrl = "<?php echo  base_url('site/update_notification_status');?>";   
	setInterval(function(){$.post("<?php echo  base_url('site/get_notification');?>",{canchita_tokan: csrf_value},function(res){ if(res>0){ $('.not').show(); $('.ncount').text(res);} else { $('.not').hide(); } });}, 2000);
	function reqAcceptReject(id, reqfor, status, req_id, nid){
		$.post("<?php echo base_url('users/acceptRejectRequest');?>", {status:status, id:id, reqfor:reqfor, req_id:req_id, nid:nid, canchita_tokan:csrf_value}, function(res){ 
		$('#cltb3').html(res); 
			if(res==''){
				window.location.reload();
			}else{
				alert(res);
				return false;		
			}
		}); 
	}
	function shownotification(){
		location.href = "<?php echo base_url('users/showAllNotification'); ?>";
	}	
	
	function redirect_on_page(id,role){
	window.location.href='<?php echo base_url()?>'+role+'/'+role+'_details/'+id;
	}
	
</script>
<?php }else{ ?>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.min.js"></script>
<!--
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery-1.7.2.min.js"></script>
-->
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery-1.11.1.js"></script>

<script type="text/javascript">
	var csrf_value = '<?php echo $this->security->get_csrf_hash(); ?>';
	$(document).ready(function() {	
		$.ajaxSetup({
			headers: {
				canchita_tokan: csrf_value,
			}
		});
	});
</script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/site.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/toastr.min.js"></script>
<script type="text/javascript">
	var site_url = '<?php echo base_url('/'); ?>';
	$(document).ready(function(){
		$('.not').hide();
	});
	  var site_url = '<?php echo base_url('/'); ?>';
	  var nstatusUrl = "<?php echo base_url('site/update_notification_status');?>";
	//~ setInterval(function(){$.post("<?php echo  base_url('site/get_notification');?>",{canchita_tokan: csrf_value}, function(res){ if(res>0){ $('.not').show(); $('#ncount').text(res);} else { $('.not').hide(); } });}, 2000);
	
	function reqAcceptReject(id, reqfor, status, req_id, nid){
		$(this).hide();
		$.post("<?php echo base_url('users/acceptRejectRequest');?>", {status:status, id:id, reqfor:reqfor, req_id:req_id, nid:nid, canchita_tokan: csrf_value}, function(res){
			$('#cltb3').html(res); 
			window.location.reload();
		}); 
	}

	function shownotification(){
		location.href = "<?php echo base_url('users/showAllNotification'); ?>";
	}
</script>
<?php } ?>

<script>
	$(document).click(function(e) {
	  if( e.target.id != 'lagh') {
		$("#gdasd").hide();
	  }
	});
$(document).ready(function(){
	//toastr.error("<?php echo $this->lang->line('Technical_error')?>", 'Error');
	$("#alreday_account").click(function(){
		$("#ppsup").hide();
		$("#loginppsup").show();
	});
});
</script>
