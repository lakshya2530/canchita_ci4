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
  <script type="text/javascript" src="<?php echo $this->config->item('base_url')?>assets/js/malsup_form.js"></script> 
  <script type="text/javascript">
   var site_url = '<?php echo base_url('/'); ?>';
  </script>
 <script src="<?php echo base_url()?>assets/js/jquery.validate.min.js"></script>
<script src="<?php echo base_url()?>assets/js/jquery-ui.js"></script>
<script>
function ab () {
	document.getElementById('simple-criteria').style.display="block";
	}
$(document).ready(function(){

   $("body").click
(
 function (e)
 {
   if(e.target.id != "simple-criteria" && e.target.id != "popup")
   {
     $("#simple-criteria").hide();
   }
 }
);
   });

function ab1 () {document.getElementById('simple-radius').style.display="block";}
function ab2 () {document.getElementById('simple-location').style.display="block";}

$(document).ready(function(){
	
	$(window).scroll(function(){
		if($(window).scrollTop()>80){
			$(".search-div").addClass('fixed-search');
		}else{
			$(".search-div").removeClass('fixed-search');
		}
	});		
	$("#snop").click(function()
	{
		$("#ppsup").show();
	}
	);
	$(".cl").click(function(){
		$("#ppsup").hide();
		$("#loginppsup").hide();
		$("#forgppp").hide();
		$("#addfielsppsup").hide();
		$("#addrefreeppsup").hide();
		$("#invitePlayerppsup").hide();
		$("#joinTeamppsup").hide();
		$("#sharepopups").hide();
	});
	$("#snsignin").click(function(){
		console.log(33);
		$("#loginfail").text('');
		$("#username").val('');
		$("#password").val('');
		$("#loginppsup").show();
	});
	$("#addFields").click(function(){
		$("#addfielsppsup").show();
	});
	$("#addRefree").click(function(){
		$("#addrefreeppsup").show();
	});
	$("#invitePlayer").click(function(){
		$("#invitePlayerppsup").show();
	});
	$("#joinTeam").click(function(){
		$("#joinTeamppsup").show();
	});
	
	$("#splin").click(function(){
		$("#ppsup").show();
		$("#loginppsup").hide();
	});
	$("#ffcl").click(function(){
		$("#forgppp").show();
		$("#loginppsup").hide();	
	});
	$("#canc").click(function(){
		$("#forgppp").hide();
	});
	
	$("#textcl").click(function(){
		$("#textclop").slideToggle(500);
		});
	$("#rem").click(function(){
		$("#forgppp").hide();
		$("#loginppsup").show();
	});
	
<?php if($this->uri->segment(2) == 'league_steps') { ?>	
	$(function(){	
  $("#cl2,#cl3,#cl1").click(function(event){

		var form = $("#leagueSteps");
		form.validate({
			rules: {
				lname: {required: true},
				category: {required: true},
				catCountry: {required: true},
				catState: {required: true},
				catGtype: {required:true},
				catTeams: {required: true},
				players: {required: true},
				matchSchedule: {required: true},
				rounds: {required: true},
				publicLeague: {required: true},
				openDate: {required: true},
				closeDate: {required: true},
				startDate: {required: true},
				endDate: {required: true},
	
			}
		});
		if (form.valid() == true){		
				if(event.target.id == 'cl2'){
					$(this).addClass("active")
					$("#cl1").removeClass("active")
					$("#cl3").removeClass("active")
					$("#cltb1").hide(1000);
					$("#cltb2").show(1000);
					$("#cltb3").hide(1000);
					$("#sim").hide(1000);
				}
				if(event.target.id == 'cl3'){
					$(this).addClass("active")
					$("#cl1").removeClass("active")
					$("#cl2").removeClass("active")
					$("#cltb1").hide(1000);
					$("#cltb2").hide(1000);
					$("#cltb3").show(1000);
					$("#sim").hide(1000);
				}
				if(event.target.id == 'cl1'){
					$(this).addClass("active")
					$("#cl2").removeClass("active")
					$("#cl3").removeClass("active")
					$("#cltb1").show(1000);
					$("#cltb2").hide(1000);
					$("#cltb3").hide(1000);
					$("#sim").hide(1000);
				}
		
			}
			
	});
	});
	
	
	$("#stim").click(function(){
		$("#cl2").addClass("active")
		$("#cl1").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").hide(1000);
		$("#sim").show(1000);
		});
	<?php } else { ?>	
		$("#cl2").click(function(){
		$(this).addClass("active")
		$("#cl1").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cl4").removeClass("active")
		$("#cl5").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").show(1000);
		$("#cltb3").hide(1000);
		$("#mcltb4").hide(1000);
		$("#mcltb5").hide(1000);
		$("#sim").hide(1000);
		});
	$("#cl1").click(function(){
		$(this).addClass("active")
		$("#cl2").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cl4").removeClass("active")
		$("#cl5").removeClass("active")
		$("#cltb1").show(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").hide(1000);
		$("#mcltb4").hide(1000);
		$("#mcltb5").hide(1000);
		$("#sim").hide(1000);
		});
	$("#cl3").click(function(){
		$(this).addClass("active")
		$("#cl1").removeClass("active")
		$("#cl2").removeClass("active")
		$("#cl4").removeClass("active")
		$("#cl5").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").show(1000);
		$("#mcltb4").hide(1000);
		$("#mcltb5").hide(1000);
		$("#sim").hide(1000);
		});
	$("#cl4").click(function(){
		$(this).addClass("active")
		$("#cl1").removeClass("active")
		$("#cl2").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cl5").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").hide(1000);
		$("#mcltb4").show(1000);
		$("#mcltb5").hide(1000);
		$("#sim").hide(1000);
		});
	$("#cl5").click(function(){
		$(this).addClass("active")
		$("#cl1").removeClass("active")
		$("#cl2").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cl4").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").hide(1000);
		$("#mcltb4").hide(1000);
		$("#mcltb5").show(1000);
		$("#sim").hide(1000);
		});
	$("#stim").click(function(){
		$("#cl2").addClass("active")
		$("#cl1").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").show(1000);
		$("#cltb3").hide(1000);
		$("#mcltb4").hide(1000);
		$("#mcltb5").hide(1000);
		$("#sim").show(2500);
		$('html, body').animate({
        scrollTop: $("#sim").offset().top
   			 }, 2500);
		});	
		$("#bs1").click(function(){
		$("#bs1").addClass("active")
		$("#ls1").removeClass("active")
		$("#fi1").removeClass("active")
		$("#ref1").removeClass("active")
		$("#bs1open").show(1000);
		$("#ls11open").hide(1000);
		$("#fi1open").hide(1000);
		$("#ref1open").hide(1000);
		});
	$("#ls1").click(function(){
		$("#bs1").removeClass("active")
		$("#ls1").addClass("active")
		$("#fi1").removeClass("active")
		$("#ref1").removeClass("active")
		$("#bs1open").hide(1000);
		$("#ls11open").show(1000);
		$("#fi1open").hide(1000);
		$("#ref1open").hide(1000);
		});	
	$("#fi1").click(function(){
		$("#bs1").removeClass("active")
		$("#ls1").removeClass("active")
		$("#fi1").addClass("active")
		$("#ref1").removeClass("active")
		$("#bs1open").hide(1000);
		$("#ls11open").hide(1000);
		$("#fi1open").show(1000);
		$("#ref1open").hide(1000);
		});		
	$("#ref1").click(function(){
		$("#bs1").removeClass("active")
		$("#ls1").removeClass("active")
		$("#fi1").removeClass("active")
		$("#ref1").addClass("active")
		$("#bs1open").hide(1000);
		$("#ls11open").hide(1000);
		$("#fi1open").hide(1000);
		$("#ref1open").show(1000);
		});
		$("#alrpart").click(function(){
		$("#alrpartopen").slideDown(1000);
		$("#teamwanjoiopen").slideUp(1000);
		});
	$("#teamwanjoi").click(function(){
		$("#alrpartopen").slideUp(1000);
		$("#teamwanjoiopen").slideDown(1000);
		});
		

	$("#plmi").click(function(){
		$("#cl1").addClass("active")
		$("#cl2").removeClass("active")
		$("#cl3").removeClass("active")
		$("#cl4").removeClass("active")
		$("#cltb1").hide(1000);
		$("#cltb2").hide(1000);
		$("#cltb3").hide(1000);
		$("#cltb4").hide(1000);
		$("#sim").hide(1000);
		$("#pcltb").show(1000);
		});			
		<?php } ?>
	$("#seric").click(function(){
		$("#serinp").slideToggle(300);
	});
	
			
	$("#frcl").click(function(){
		$("#teamslopt").slideToggle(300);
		});
		
		
		
});

</script>
<script src="<?php echo base_url()?>assets/js/jquery.multiselect.js"></script>
<script>
$('select[multiple]').multiselect({
    columns: 4,
    placeholder: 'Select options'
});
$(document).ready(function() {     
	$(".navbar-toggle").on("click",function() {
	 
		$(this).toggleClass("toggled");
		$("#navbar").toggleClass("show");
		$("body").toggleClass("menu_open"); 
    }); 	
});
</script>
