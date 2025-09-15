<?php  $this->load->view('includes/user_header');
header('Content-Type: text/html; charset=ISO-8859-1');
$getLanData=$this->site_model->fetch_language_data();
?>
<div class="container">
    <ul class="listing match_list_items" id="g_search_record">
        <div class="main-section">
            <div class="main-section-inner">
                <div class="border-bg"></div>
                <script>
                setTimeout(function() {
                    //window.location.href = 'http://canchita.stage01.obdemo.com';
                    $("#loginppsup").show();
                }, 2000);
                </script>

                <div class="crlgmmain">
                    <div class='col-md-12' style="margin-top: 200px; margin-left: 300px;">
                        <div id="content">
                            <?php if($account_verified==1){ 
								echo '<h1>'.$this->lang->line('account_already_verified').'</h1>'; 
							}else{ 
								echo '<h1>'.$this->lang->line('account_verified').'</h1>'; 
							}?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ul>
</div>
<?php $this->load->view('includes/footer_js'); ?>
<?php $this->load->view('includes/loginpopup'); ?>
<?php $this->load->view('includes/autocomplete_inner_page_js'); ?>