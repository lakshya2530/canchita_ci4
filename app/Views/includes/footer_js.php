<?php 
use CodeIgniter\Config\Services;

// Get session and URI services
$session = Services::session();
$uri = service('uri'); // or $uri = current_url(); depending on need

// Check session and URI segment
if (!$session->get('u_id') && $uri->getSegment(1) == '') { ?>
    <script type="text/javascript" src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<?php } ?>
<script type="text/javascript" src="<?= base_url('assets/js/jquery-1.11.1.js') ?>"></script>

<script>
window.fbAsyncInit = function() {
    FB.init({
        appId: '<?= config('App')->facebook_app_id ?>', // Make sure to set in Config\App.php
        autoLogAppEvents: true,
        xfbml: true,
        version: 'v7.0'
    });
};
</script>


<script async defer src="https://connect.facebook.net/en_US/sdk.js"></script>

<script type="text/javascript">
var csrf_value = '<?= csrf_hash() ?>'; // CI4 helper function
var site_url = '<?php echo base_url('/'); ?>';
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            canchita_tokan: csrf_value,
        }
    });
    $("#alreday_account").click(function() {
        $("#ppsup").hide();
        $("#loginppsup").show();
    });
    $('.not').hide();
});

function model_close() {
    $('body').removeClass('signin_open');
    $('.error').text('');
    $('.ussel').val('');
    $('#rememberMe').prop('checked', false);
}

function model_closed() {
    //$('#ppsupstep').hide();
    $('#ppsupstepp').hide();
    $("#loader").hide();
}

$(function() {
    $('#login_form').validate({
        rules: {
            uname: {
                required: true
            },
            pass: {
                required: true
            }
        },
        messages: {
            uname: {
                required: "<?php echo lang('Messages.This_field_is_required') ?>"
            },
            pass: {
                required: "<?php echo lang('Messages.This_field_is_required') ?>"
            }
        },
        submitHandler: function(login_form) {
            var formData = new FormData($("form#login_form")[0]);
            $.ajax({
                url: "<?php echo base_url('login'); ?>",
                type: "POST",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    if (data == 1) {
                        location.href = "<?php echo base_url(); ?>";
                    } else if (data == 2) {
                        location.href = "<?php echo base_url('users/my_league'); ?>";
                    } else if (data == 3) {
                        toastr.error("<?php echo lang('Messages.verify_emai_id'); ?>");
                        $("#loader").hide();
                    } else if (data == 4) {
                        $("#loginfail").remove();
                        if ($('#username').parent('.usrnm').find('.error').length !== 0) {
                            $('#username').parent('.usrnm').find(".error").remove();
                        }
                        $('.user_cardiansal_error').html(
                            '<label for="username" generated="true" class="error"><?php echo lang('Messages.Email_or_username_wrong') ?></label>'
                        );
                        $("#loader").hide();
                    } else if (data == 0) {
                        $("#loginfail").remove();
                        if ($('#username').parent('.usrnm').find('.error').length !== 0) {
                            $('#username').parent('.usrnm').find(".error").remove();
                        }
                        $('.user_cardiansal_error').html(
                            ' <label for="username" generated="true" class="error"><?php echo lang('Messages.Email_or_username_wrong') ?></label>'
                        );
                        $("#loader").hide();
                    } else {
                        toastr.error("<?php echo lang('Messages.Technical_error') ?>");
                        $("#loader").hide();
                    }
                }
            });
        }
    });
})();
    // signup step 1
    $('#signupstep1').validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8,
                pwcheck: true
            },
            confirm_password: {
                required: true,
                equalTo: '#reg_password'
            }
        },
        messages: {
            email: {
                required: "<?php echo lang('App.Please_enter_email_address')?>",
                email: "<?php echo lang('App.Please_enter_a_valid_email_address')?>"
            },
            password: {
                required: "<?php echo lang('App.Please_enter_password_form')?>",
                minlength: "<?php echo lang('App.Please_enter_atleast_8_characters')?>",
                pwcheck: "<?php echo lang('App.Please_enter_atleast_1_lower')?>"
            },
            confirm_password: {
                required: "<?php echo lang('App.Please_enter_confirm_password')?>",
                equalTo: "<?php echo lang('App.The_passwords_do_not_match')?>"
            }
        },
        submitHandler: function(signupstep1) {
            var formData = new FormData($("form#signupstep1")[0]);
            $.ajax({
                url: "<?php echo base_url('site/signup'); ?>",
                type: "POST",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    if (data == "failed") {
                        toastr.error(
                            "<?php echo lang('Technical_error')?>");
                        $("#loader").hide();
                    } else if (data != 0) {
                        $('#register_user_id').val(data);
                        $('#ppsup').hide();
                        $('#ppsupstep').show();
                        $("#loader").hide();
                        $('#name').focus(); // by shyam
                    } else if (data == 0) {
                        $("#email_error").html(
                            "<?php echo lang('The_email_address_provided_is_already')?>"
                        );
                        $("#loader").hide();
                    }
                }
            });
        }
    });
    $.validator.addMethod("pwcheck",
        function(value, element) {
            return /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,20}$/.test(value);
        });


    $("input#ussel_username").on({
        keydown: function(e) {
            if (e.which === 32)
                return false;
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
        }
    });


    // signup step 1
    $('#signupstep2').validate({
        rules: {
            name: {
                required: true
            },
            uname: {
                required: true,
                minlength: 3
            },
            dob: {
                required: true
            },
            address: {
                required: true
            }
        },
        messages: {
            name: {
                required: "<?php echo lang('This_field_is_required')?>"
            },
            uname: {
                required: "<?php echo lang('This_field_is_required')?>",
                minlength: "<?php echo lang('Please_enter_atleast_3_characters')?>"
            },
            dob: {
                required: "<?php echo lang('This_field_is_required')?>"
            },
            address: {
                required: "<?php echo lang('This_field_is_required')?>"
            }
        },
        submitHandler: function(signupstep2) {
            var formData = new FormData($("form#signupstep2")[0]);

            $.ajax({
                url: "<?php echo base_url('site/signupStep2'); ?>",
                type: "POST",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {
                    var jsArray = JSON.parse(data);
                    //if(data == 1){
                    if (jsArray.result == 1) {
                        $('#ppsupstep').hide();
                        //$('#ppsupstepp').show(); 
                        $("#loader").hide();
                        //***work done for change msg after register for invited user by for league by shyam start***
                        if ($('.invtcn').val() == 1) {
                            // by shyam
                            //document.getElementById("finalpopupmsg").innerHTML = ;
                            toastr.success(
                                "<?php echo lang('signup_successfully')?> ",
                                '<?php echo lang('registration_completed')?>'
                            );
                        } else {
                            //document.getElementById("finalpopupmsg").innerHTML =  ;
                            toastr.success(
                                "<?php echo lang('we_have_to_sent_you_email')?> : " +
                                jsArray.email +
                                ". <?php echo lang('we_have_to_sent_you_email2')?>",
                                '<?php echo lang('registration_completed')?>'
                            );
                        }
                        //***work done for change msg after register for invited user by for league by shyam end***
                        setTimeout(function() {
                            window.location.href = '<?=base_url()?>';
                        }, 5000);
                        //location.href = "<?php echo base_url(); ?>";
                    } else if (jsArray.result == 0) {
                        $("#step2failed").text("");
                        $("#username_error").remove();
                        if ($('#ussel_username').parent('.usrnm').find('.error')
                            .length !== 0) {
                            $('#ussel_username').parent('.usrnm').find(".error")
                                .remove();
                        }
                        $('#ussel_username').parent('.usrnm').append(
                            '<label for="ussel_username" generated="true" class="error"><?php echo lang('Username_already_registered')?></label>'
                        );
                        $("#loader").hide();

                    } else {
                        $("#username_error").text("");
                        toastr.error(
                            "<?php echo lang('Technical_error')?>");
                        $("#loader").hide();
                    }
                }
            });
        }
    });


    // signupForgot password	
    $('#reset_password_form').validate({
        rules: {
            uemail: {
                required: true,
                email: true
            },
        },
        messages: {
            uemail: {
                required: "<?php echo lang('This_field_is_required')?>",
                email: "<?php echo lang('Please_enter_a_valid_email_address')?>"
            },

        },
        submitHandler: function(reset_password_form) {
            var formData = new FormData($("form#reset_password_form")[0]);
            $.ajax({
                url: "<?php echo base_url('site/send_code_reset_password'); ?>",
                type: "POST",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $("#loader").show();
                },
                success: function(data) {

                    if (data == 1) {
                        window.location.reload();
                    } else if (data == 0) {

                        $("#forgot_password_error").html(
                            "<?php echo lang('Invalid_email_address'); ?>"
                        );
                        $("#loader").hide();
                    } else {
                        toastr.error(
                            "<?php echo lang('Technical_error')?>",
                            'Error', {
                                timeOut: 5000
                            });
                        $("#loader").hide();
                    }
                }
            });
        }
    });

});

// date picker
$(document).ready(function() {
    $("#dobId").datepicker({
        changeMonth: true,
        changeYear: true,
        dateFormat: "d-mm-yy",
        yearRange: "-100:+0"
    });
});
$(document).on('change', '#dobId', function() {
    if ($(this).val != '') {
        $('.calc label.error').attr('style', 'display:none;');
    }
});


$('#dobIdweefde').datepicker({
    dateFormat: "dd-mm-yy"
});
$("#dobIdddec").datepicker('setDate', 'today');
// check user name 
$('#uname').blur(function() {
    var un = $(this).val();
    $.post("<?= base_url('site/checkUserName') ?>", {
        uname: un,
        canchita_tokan: csrf_value
    }, function(res) {
        if (res == '0') {
            $('#ufail').text(
                '<?php echo lang('The_username_provided_is_already_associated')?>');
            $('#uname').css('color', 'red');
        } else {
            $('#ufail').text('');
            $('#uname').css('color', 'green');
        }
    });
});
/* for login trigger */
function loginTrigger() {
    $('#lpasserror').text('');
    if (event.keyCode == 13) {
        $('#loginId').trigger('click');
    }
}
</script>

<script type="text/javascript" src="<?php echo base_url()?>assets/js/site.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/toastr.min.js"></script>
<script>
toastr.options.timeOut = 10000; // BY SHYAM
</script>
<?= $this->include('includes/toast_message') ?>

<?php if (session()->get('u_id')) { ?>
<script type="text/javascript">
var nstatusUrl = "<?php echo  base_url('site/update_notification_status');?>";
setInterval(function() {
    $.post("<?php echo  base_url('site/get_notification');?>", {
        canchita_tokan: csrf_value
    }, function(res) {
        if (res > 0) {
            $('.not').show();
            $('.ncount').text(res);
        } else {
            $('.not').hide();
        }
    });
}, 2000);

function reqAcceptReject(id, reqfor, status, req_id, nid) {
    var currentLang = '<?php echo session()->get('lang');?>';
    $.confirm({
        title: '<?php echo lang('Confirm'); ?>',
        content: status == '1' ? '<?php echo lang('are_you_sure_accept_join_request'); ?>' :
            '<?php echo lang('are_you_sure_reject_join_request'); ?>',
        type: 'green',
        typeAnimated: true,
        buttons: {
            yes: {
                text: (currentLang == 'spanish') ? 'Si' : 'Yes',
                btnClass: 'btn btn-green',
                action: function() {
                    $.post("<?php echo base_url('users/acceptRejectRequest');?>", {
                        status: status,
                        id: id,
                        reqfor: reqfor,
                        req_id: req_id,
                        nid: nid,
                        canchita_tokan: csrf_value
                    }, function(res) {
                        $('#cltb3').html(res);
                        if (res.replace(/\s/g, "") == '') {
                            window.location.reload();
                        } else {

                            return false;
                        }
                    });
                }
            },
            no: {
                text: (currentLang == 'spanish') ? 'No' : 'No',
                btnClass: 'btn btn-red',
                action: function() {

                }
            }
        }
    });



}

function shownotification() {
    location.href = "<?php echo base_url('users/showAllNotification'); ?>";
}

function redirect_on_page(id, role) {
    window.location.href = '<?php echo base_url()?>' + role + '/' + role + '_details/' + id;
}
</script>
<script type="text/javascript" src="<?= base_url('assets/js/malsup_form.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.multiselect.js') ?>"></script>
<script src="<?php echo base_url()?>assets/js/bootstrap.min.js"></script>
<script type="text/javascript">
$('.slct_multiple').multiselect({
    columns: 4,
    placeholder: 'Select options'
});
$(document).ready(function() {
    $(".navbar-toggle").on("click", function() {
        $(this).toggleClass("toggled");
        $(".menu").toggleClass("show");
        $("body").toggleClass("menu_open");
    });

    if (screen.width < 767) {
        $(".mobile_click_notify").on("click", function() {
            $("#serinp").hide();
            $(".notificationContainer_dv").slideToggle();
        });

        $(".mobile_click_search").on("click", function() {
            $("#serinp").slideToggle();
            $(".notificationContainer_dv").hide();
        });
    }

    $(".ser.autofocus-in").on("click", function() {
        $(".search-div.serlg").toggleClass("in");
        $(".search-div.serlg.in input").focus();
    });
});
</script>
<?php $this->load->view('includes/autocomplete_header_js'); ?>
<?php }else{ ?>
<script type="text/javascript">
var nstatusUrl = "<?php echo base_url('site/update_notification_status');?>";

function reqAcceptReject(id, reqfor, status, req_id, nid) {
    alert('second');
    return false;
    $(this).hide();
    $.post("<?php echo base_url('users/acceptRejectRequest');?>", {
        status: status,
        id: id,
        reqfor: reqfor,
        req_id: req_id,
        nid: nid,
        canchita_tokan: csrf_value
    }, function(res) {
        $('#cltb3').html(res);
        window.location.reload();
    });
}

function shownotification() {
    location.href = "<?php echo base_url('users/showAllNotification'); ?>";
}
</script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<script type="text/javascript" src="<?= base_url('assets/js/malsup_form.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.multiselect.js') ?>"></script>

<script type="text/javascript">
$('.slct_multiple').multiselect({
    columns: 4,
    placeholder: 'Select options'
});
$(document).ready(function() {
    $(".navbar-toggle").on("click", function() {
        $(this).toggleClass("toggled");
        $("#navbar").toggleClass("show");
        $("body").toggleClass("menu_open");
    });
    if (screen.width < 767) {
        $(".ser.mobile_show").on("click", function() {
            $("#serinp").slideToggle();
        });

        $(".hasDatepicker").focus(function() {
            $(this).blur()
        })
    }

    $(".ser.autofocus-in").on("click", function() {
        $(".search-div.serlg").toggleClass("in");
        $(".search-div.serlg.in input").focus();
    });

});
</script>
<?php } ?>
<script>
var serachval;
var load_data = true;
var load_more_data = true;

function c_search(val) {
    console.log(111);
    $('#pppage').val(val);
    var miles = $('#pptype').val();
    var sport_type = $('#sstype').val();
    var lat_lon = $('#center_lat_lon').val();
    var keyword = $('#popup').val();
    <?php if(session()->get('u_id')){?>
    if (val == 'league') {
        $('.lgdescbox_league').show();
        $('.lgdescbox_team').hide();
    } else if (val == 'team') {
        $('.lgdescbox_team').show();
        $('.lgdescbox_league').hide();
    } else {
        $('.lgdescbox_team').show();
        $('.lgdescbox_league').show();
    }
    <?php } ?>
    //$('#pppage').val(val);
    $.ajax({
        url: '<?php echo base_url()?>find/ajax_search',
        data: {
            val: val,
            miles: miles,
            center_lat_lon: lat_lon,
            keyword: keyword
        },
        type: 'POST',
        beforeSend: function() {
            $('#g_search_record').html('');
            $('#g_search_record_team').html('');
            $('#g_search_record_league').html('');
            $('#loader').show();
        },
        success: function(res) { //alert(res); 
            var r = JSON.parse(res);
            if (r.not_found) {
                load_more_data = false;
                $('#loader').hide();
                toastr.info(r.not_found);
            } else {
                res = r.result;
                $(function() {
                    setTimeout('resizeequalheight()', 250)
                });
                load_data = true;
                <?php if(!empty(session()->get('u_id'))){ ?>

                if (val.length != 0) {
                    $('.lgdescbox').hide();
                    $('.lgdescbox_' + val).show();
                    $('#g_search_record').html("");
                    $('#g_search_record_team').html('');
                    $('#g_search_record_league').html('');
                    $('#g_search_record').addClass("downshift");
                    $('#g_search_record_' + val).addClass("downshift");
                    $('#g_search_record').html(res);
                    $('#g_search_record_' + val).html(res);
                    $('.crlgm').hide();
                    $('#loader').hide();
                } else {
                    $('.lgdescbox').show();
                    $('#g_search_record').html("");
                    $('#g_search_record_team').html('');
                    $('#g_search_record_league').html('');
                    $('#g_search_record').addClass("downshift");
                    $('#g_search_record').html(res);
                    $('.crlgm').hide();
                    $('#g_search_record_' + val).html(res);
                    $('#g_search_record_' + val).addClass("downshift");
                    $('#loader').hide();
                }
                <?php }else{ ?>
                $('#g_search_record').html("");
                $('#g_search_record_team').html('');
                $('#g_search_record_league').html('');
                $('#g_search_record').addClass("downshift");
                $('#g_search_record').html(res);
                $('.crlgm').hide();
                $('#loader').hide();
                <?php } ?>
            }
            $('.load_more_click').hide();
            $('.owe_new_heading').hide();
            ajax_search_active = "true";
            if (typeof calltoloadmore !== "undefined") {
                calltoloadmore();
            }

            $('.flag').val('1');
        }
    });

}

function c_search_dist(miles) {
    var val = $('#pppage').val();
    var lat_lon = $('#center_lat_lon').val();
    var keyword = $('#popup').val();

    $('#pptype').val(miles);
    $.ajax({
        url: '<?php echo base_url(); ?>find/ajax_search',
        data: {
            val: val,
            miles: miles,
            center_lat_lon: lat_lon,
            keyword: keyword
        },
        type: 'POST',
        beforeSend: function() {
            $('#g_search_record_team').html('');
            $('#g_search_record_league').html('');
            $('#g_search_record').html('');
            $('#loader').show();
        },
        success: function(res) { //alert(res); 
            var r = JSON.parse(res);
            if (r.not_found) {
                load_more_data = false;
                $('#loader').hide();
                toastr.info(r.not_found);
            } else {
                res = r.result;
                $(function() {
                    setTimeout('resizeequalheight()', 250)
                });
                load_data = true;
                $('#g_search_record_league').html(res);
                $('#g_search_record').html(res);
                $('#loader').hide();
            }
            $('.flag').val('1');
        }
    });
}

function s_location(lat_lon) {
    var miles = $('#pptype').val();
    var val = $('#pppage').val();
    var keyword = $('#popup').val();

    if (lat_lon) {
        $.ajax({
            url: '<?php echo base_url()?>find/ajax_search',
            data: {
                val: val,
                miles: miles,
                center_lat_lon: lat_lon,
                keyword: keyword
            },
            type: 'POST',
            beforeSend: function() {

                $('#g_search_record_team').html('');
                $('#g_search_record_league').html('');
                $('#g_search_record').html('');

                $('#loader').show();
            },
            success: function(res) { //alert(res); 
                var r = JSON.parse(res);
                if (r.not_found) {
                    load_more_data = false;
                    $('#loader').hide();
                    toastr.info(r.not_found);
                } else {
                    res = r.result;
                    $(function() {
                        setTimeout('resizeequalheight()', 250)
                    });
                    load_data = true;
                    $('#g_search_record_league').html(res);
                    $('#g_search_record').html(res);
                    $('#loader').hide();
                }
                $('#searchingLoc_g').val('');
                $('#loc_seach_ul').empty('');
                //work done for create flag for ajax search by shyam start***-->
                $('.flag').val('1');
                //work done for create flag for ajax search by shyam end***-->
            }
        });
    }
}

$(document).ready(function() {
    $(document).click(function(e) {
        if (e.target.id != 'lagh') {
            $("#gdasd").hide();
        }
    });

    $('.facebook_login').click(function(e) {
        FB.login(function(response) {
            if (response.authResponse) {
                parent.location =
                    '<?php echo base_url('facebook-login'); ?>'; //redirect uri after closing the facebook popup
            }
        }, {
           // scope: 'email,read_stream,publish_stream,user_birthday,user_location,user_work_history,user_hometown,user_photos'
        }); //permissions for facebook
    });

    $('.google_login').click(function(e) {
        parent.location =
                    '<?php echo base_url('google-login'); ?>'; 
    });

    $('.apple_login').click(function(e) {
        parent.location =
                    '<?php echo base_url('apple-login'); ?>'; 
    });

    // $('.google_login').click(function(e) {
    //     e.preventDefault();
    //     var url = '<?php echo base_url('google-login'); ?>';
    //     openInNewWindow(url);
    // });

    // $('.apple_login').click(function(e) {
    //     e.preventDefault();
    //     var url = '<?php echo base_url('apple-login'); ?>';
    //     openInNewWindow(url);
    // });

    // function openInNewWindow(url) {
    //     var newWindow = window.open(url, '_blank', 'width=800,height=600,toolbar=0,location=0,menubar=0'); // Adjust width and height as needed
    //     if (!newWindow) {
    //         alert('Popup blocker is preventing opening the window. Please check browser settings.');
    //     }
    // }

});
var $dropzone = $('.image_picker'),
    $dropzone_profile = $('.image_picker_profile'),
    $droptarget = $('.drop_target'),
    $dropinput = $('#inputFile'),
    $dropinput_profile = $('#inputFile_profile'),
    $dropimg = $('.image_preview'),
    $remover = $('[data-action="remove_current_image"]');
$remover_img = $('#remove_logo_image');


$dropzone_profile.on('dragover', function() {
    $droptarget.addClass('dropping');
    return false;
});

$dropzone_profile.on('dragend dragleave', function() {
    $droptarget.removeClass('dropping');
    return false;
});

$dropzone_profile.on('drop', function(e) {
    $droptarget.removeClass('dropping');
    $droptarget.addClass('dropped');
    $remover.removeClass('disabled');
    e.preventDefault();

    var file = e.originalEvent.dataTransfer.files[0],
        reader = new FileReader();

    reader.onload = function(event) {
        $dropimg.css('background-image', 'url(' + event.target.result + ')');
    };


    var form_data = new FormData();
    if (file != undefined) {
        $('#loader').show();
        form_data.append('file', file);
        $.ajax({
            url: '<?php echo  base_url() ?>site/check_image_type',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            async: false,
            data: form_data,
            type: 'post',
            success: function(res) {
                if (res != 1) {
                    $('#imageError').html(res);
                    $('#imageval').val(res);
                    $droptarget.removeClass('dropped');
                    $remover.addClass('disabled');
                    $dropimg.css('background-image', '');
                    $remover_img.hide();
                    $('#loader').hide();
                } else {
                    $droptarget.addClass('dropped');
                    $remover.removeClass('disabled');
                    $('.image_title input').val('');
                    reader.onload = function(event) {
                        $dropimg.css('background-image', 'url(' + event.target.result + ')');
                    }
                    reader.readAsDataURL(file);
                    $('#imageError').html('');
                    $('#imageval').val();
                    $remover_img.show();
                    form_data.append('uimage', file);
                    $.ajax({
                        url: '<?php echo  base_url() ?>' + 'users/update_profile_image/',
                        dataType: 'text',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        type: 'post',
                        success: function(res) {
                            $('#leauge_image_name').val(res);
                        },
                        complete: function() {
                            $('#loader').hide();
                        },
                        async: false,
                    });
                }
            },
            error: function() {
                $('#loader').hide();
            },

        });
    }
    return false;
});


$dropinput_profile.change(function(e) {
    var file = $dropinput_profile.get(0).files[0],
        reader = new FileReader();
    var form_data = new FormData();
    $('#loader').show();
    if (file != undefined) {
        form_data.append('file', file);
        $.ajax({
            url: '<?php echo  base_url() ?>site/check_image_type',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(res) {
                if (res != 1) {
                    $('#imageError').html(res);
                    $('#imageval').val(res);
                    $droptarget.removeClass('dropped');
                    $remover.addClass('disabled');
                    $dropimg.css('background-image', '');
                    $remover_img.hide();
                    $('#loader').hide();
                } else {
                    $droptarget.addClass('dropped');
                    $remover.removeClass('disabled');
                    $('.image_title input').val('');
                    reader.onload = function(event) {
                        $dropimg.css('background-image', 'url(' + event.target.result + ')');
                    }
                    reader.readAsDataURL(file);
                    $('#imageError').html('');
                    $('#imageval').val();
                    $remover_img.show();
                    form_data.append('uimage', file);
                    $.ajax({
                        url: '<?php echo  base_url() ?>' + 'users/update_profile_image/',
                        dataType: 'text',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        type: 'post',
                        success: function(res) {

                            $('#leauge_image_name').val(res);
                        },
                        complete: function() {
                            $('#loader').hide();
                        },
                        async: false,
                    });
                }
            },
            error: function() {
                $('#loader').hide();
            },
            async: false,
        });
    }
});



/***/






$dropzone.on('dragover', function() {
    $droptarget.addClass('dropping');
    return false;
});

$dropzone.on('dragend dragleave', function() {
    $droptarget.removeClass('dropping');
    return false;
});

$dropzone.on('drop', function(e) {
    $droptarget.removeClass('dropping');
    $droptarget.addClass('dropped');
    $remover.removeClass('disabled');
    e.preventDefault();

    var file = e.originalEvent.dataTransfer.files[0],
        reader = new FileReader();

    reader.onload = function(event) {
        $dropimg.css('background-image', 'url(' + event.target.result + ')');
    };


    var form_data = new FormData();
    if (file != undefined) {
        $('#loader').show();
        form_data.append('file', file);
        $.ajax({
            url: '<?php echo  base_url() ?>site/check_image_type',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            async: false,
            data: form_data,
            type: 'post',
            success: function(res) {
                if (res != 1) {
                    $('#imageError').html(res);
                    $('#imageval').val(res);
                    $droptarget.removeClass('dropped');
                    $remover.addClass('disabled');
                    $dropimg.css('background-image', '');
                    $remover_img.hide();
                    $('#loader').hide();
                } else {
                    $droptarget.addClass('dropped');
                    $remover.removeClass('disabled');
                    $('.image_title input').val('');
                    reader.onload = function(event) {
                        $dropimg.css('background-image', 'url(' + event.target.result + ')');
                    }
                    reader.readAsDataURL(file);
                    $('#imageError').html('');
                    $('#imageval').val();
                    $remover_img.show();
                    var imagetype = $('#image_type').val();
                    var league_team_id = $('#league_team_id').val();
                    if (imagetype == 'league') {
                        form_data.append('leagueImage', file);
                    } else if (imagetype == 'team') {
                        form_data.append('teamLogo', file);
                    }

                    if (league_team_id.length == 0) {
                        $.ajax({
                            url: '<?php echo  base_url() ?>' + imagetype + '/update_image/',
                            dataType: 'text',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            type: 'post',
                            success: function(res) {
                                if (imagetype == 'league') {
                                    $('#leauge_image_name').val(res);
                                } else if (imagetype == 'team') {
                                    $('#team_image_name').val(res);
                                }
                                //$("#image_banner").attr("src",response);
                            },
                            complete: function() {
                                $('#loader').hide();
                            },
                            async: false,
                        });
                    } else {
                        $.ajax({
                            url: '<?php echo  base_url() ?>' + imagetype +
                                '/update_image/' + league_team_id,
                            dataType: 'text',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            type: 'post',
                            success: function(res) {
                                $("#image_banner").attr("src", response);
                            },
                            complete: function() {
                                $('#loader').hide();
                            },
                            async: false,
                        });
                    }
                }

            },
            error: function() {
                $('#loader').hide();
            },
        });
    }
    return false;
});

$dropinput.change(function(e) {

    var file = $dropinput.get(0).files[0],
        reader = new FileReader();
    var form_data = new FormData();
    if (file != undefined) {
        $('#loader').show();
        form_data.append('file', file);
        $.ajax({
            url: '<?php echo  base_url() ?>site/check_image_type',
            dataType: 'text',
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            type: 'post',
            success: function(res) {
                if (res != 1) {
                    $('#imageError').html(res);
                    $('#imageval').val(res);
                    $droptarget.removeClass('dropped');
                    $remover.addClass('disabled');
                    $dropimg.css('background-image', '');
                    $remover_img.hide();
                    $('#loader').hide();
                } else {
                    $droptarget.addClass('dropped');
                    $remover.removeClass('disabled');
                    $('.image_title input').val('');
                    reader.onload = function(event) {
                        $dropimg.css('background-image', 'url(' + event.target.result + ')');
                        $('#loader').hide();
                    }
                    reader.readAsDataURL(file);
                    $('#imageError').html('');
                    $('#imageval').val();
                    $remover_img.show();
                    $("#imageform").ajaxForm({
                        async: false,
                        success: function(response) {
                            $("#image_banner").attr("src", response);
                            $('#loader').hide();
                        },
                        complete: function() {
                            $('#loader').hide();
                        },
                    }).submit();
                }

            },
            error: function() {
                $('#loader').hide();
            },
            async: false,
        });
    }
});

$remover.on('click', function() {
    $dropimg.css('background-image', '');
    $droptarget.removeClass('dropped');
    $remover.addClass('disabled');
    $('.image_title input').val('');
});
$remover_img.on('click', function() {
    $dropimg.css('background-image', '');
    $droptarget.removeClass('dropped');
    $remover.addClass('disabled');
    $('.image_title input').val('');
    $remover_img.hide();
});
$('.image_title input').blur(function() {
    if ($(this).val() != '') {
        $droptarget.removeClass('dropped');
    }
});

jQuery('.model_open').on('click', function() {
    jQuery('body').addClass('signin_open');
});




//Read the baseurl from the config.php file
(function(d){
	var js, id = 'facebook-jssdk', ref = d.getElementsByTagName('script')[0];
	if (d.getElementById(id)) {return;}
	js = d.createElement('script'); js.id = id; js.async = true;
	js.src = site_url+"assets/js/fb.js";
	ref.parentNode.insertBefore(js, ref);
}(document)); */

function search_location(keyword = '') {
    if (keyword) {
        $.ajax({
            url: site_url + "site/autoSearch",
            type: "post",
            data: {
                keyword: keyword
            },
            success: function(res) {
                if (res) {
                    $(".loc_seach").show();
                    $("#loc_seach_ul_gd").html(res);
                } else {
                    $(".loc_seach").hide();
                    $("#loc_seach_ul_gd").html("");
                }
            }
        });
    } else {
        $("#loc_seach_ul_gd").html("");
        $(".loc_seach").hide();
    }
}

function count_current_records() {
    var counter = $(".listing > li").length;
    return counter;
}

function get_ajax_home_data(count_scroll_down) {
    if (!load_data && !load_more_data) {
        return false;
    }
    load_data = false;

    //*var val 			= 	$('#pppage').val();
    var val = $('#pppage').val();
    var miles = $('#pptype').val();
    var c_lat_lon = $('#center_lat_lon').val();
    var keyword = $('#popup').val();
    var count_records = count_current_records();
    $.ajax({
        url: '<?php echo base_url(); ?>find/ajax_search',
        data: {
            count_scroll_down: count_scroll_down,
            miles: miles,
            val: val,
            center_lat_lon: c_lat_lon,
            keyword: keyword
        },
        type: 'POST',
        beforeSend: function() {
            $('#loader').show();
        },
        success: function(res) { //alert(res); 
            var r = JSON.parse(res);
            if (r.not_found) {
                load_more_data = false;
            } else {
                res = r.result;
                load_data = true;
                $('#g_search_record').append(res);
                if (val)
                    $('#g_search_record_' + val).append(res);
                else
                    $('#g_search_record_league').append(res);
                $(function() {
                    setTimeout('resizeequalheight()', 250)
                });
                //*resizeequalheight();
            }
            // <!--***work done for create flag for ajax search by shyam start***-->
            $('.flag').val('1');
            // <!--***work done for create flag for ajax search by shyam end***-->
        },
        complete: function() {
            $('#loader').hide();
        },
    });
    setTimeout(function() {
        $('#loader').hide();
    }, 1000);

}

function get_location_address(address = '', full_address = '') {
    var arr_exp = full_address.split(",");
    if (!address) {
        address = arr_exp[2];
    }
    $("#form_add_detail").hide();
    $("#view_add_detail").show();
    $("#add_view").text(address);
    $("#add_view_link").text(address);
    $("#loc_seach_ul_gd").text('');
    $("#citysearch").val('');
    $("#address_gaje").val(address);
}

function get_location_full_address(address = '') {

    var arr_exp = address.split(",");

    $("#leagueCity").val(arr_exp[0]);
    $("#leagueState").val(arr_exp[1]);
    $("#leagueCountry").val(arr_exp[2]);

    $("#addressForm").ajaxForm({}).submit();
}

function postToFeed(title, url, description, image) {

    FB.getLoginStatus(function(response) {
        if (response.authResponse) {
            FB.ui({
                method: 'share_open_graph',
                action_type: 'og.shares',
                action_properties: JSON.stringify({
                    object: {
                        'og:url': url, // your url to share
                        'og:title': title,
                        'og:description': description,
                        'og:image': image
                    }
                }),
                display: 'popup',
            }, function(response) {
                if (!response.error_message)
                    toastr.success("You have posted successfully.");
            });
        } else {
            FB.login(function(response) {
                if (response.authResponse) {
                    FB.ui({
                        method: 'share_open_graph',
                        action_type: 'og.shares',
                        action_properties: JSON.stringify({
                            object: {
                                'og:url': url, // your url to share
                                'og:title': title,
                                'og:description': description,
                                'og:image': image
                            }
                        }),
                        display: 'popup',
                    }, function(response) {
                        if (!response.error_message)
                            toastr.success("You have posted successfully.");
                    });
                }
            }, true);
        }
    }, true);
}


function resizeequalheight() {
    equalHeight($("ul.listing li .item_box"));
    setTimeout(function() {
        $('#loader').hide();
        $('ul.listing').css('visibility', 'visible');
    }, 1000);
}

function equalHeight(group) {
    tallest = 0;
    group.height('');
    group.each(function() {
        thisHeight = $(this).height();
        if (thisHeight > tallest) {
            tallest = thisHeight;
        }
    });
    group.height(tallest);
}
$(function() {
    $(window).resize(function() {
        setTimeout('resizeequalheight()', 250);
    });
    setTimeout('resizeequalheight()', 250);
});



/****/
function get_ajax_home_data_loggedin(type) {
    if (!load_data && !load_more_data) {
        return false;
    }
    load_data = false;

    var val = $('.pppage' + type).val();
    var miles = $('.pptype' + type).val();
    var c_lat_lon = $('.center_lat_lon_' + type).val();
    var keyword = $('#popup').val();
    var count_records = count_current_records(type);
    $.ajax({
        url: '<?php echo base_url(); ?>find/ajax_search',
        data: {
            count_scroll_down: count_records,
            miles: miles,
            val: val,
            center_lat_lon: c_lat_lon,
            keyword: keyword
        },
        type: 'POST',
        beforeSend: function() {
            $('#loader').show();
        },
        success: function(res) { //alert(res); 
            var r = JSON.parse(res);
            if (r.not_found) {
                load_more_data = false;
                $('.load_more_btn_' + type).hide();
            } else {
                res = r.result;
                load_data = true;
                $('#g_search_record.listing_' + type).append(res);
                var len = parseInt($('#g_search_record.listing_' + type + '>li').length);
                if (len % 4 != 0) {
                    $('.load_more_btn_' + type).hide();
                }
                $(function() {
                    setTimeout('resizeequalheight()', 250)
                });
            }
            // <!--***work done for create flag for ajax search by shyam start***-->
            $('.flag').val('1');
            // <!--***work done for create flag for ajax search by shyam end***-->
        },
        complete: function() {
            $('#loader').hide();
        },
    });
}

function count_current_records(type) {
    var counter = $(".listing_" + type + " > li").length;
    return counter;
}

$(document).keyup(function(e) {
    if (e.keyCode == 27) {
        $('#form_add_detail').hide();
        $('#view_add_detail').show();
    }
});



$(".load_more_click").click(function() {
    var type = jQuery(this).attr('data-type');
    var counter = jQuery(this).attr('data-counter');
    var text = jQuery(this).attr('data-text');
    var totalcount = jQuery(this).attr('data-totalcount');
    $('.load_more_' + type + '_' + counter).css('display', 'block');
    $(function() {
        setTimeout('resizeequalheight()', 250)
    });
    counter++;
    jQuery(this).attr('data-counter', counter);

    addcount = 8 * counter;

    if (addcount >= totalcount) {
        $('.load_more_btn_' + text).css('display', 'none');
    }

});

<?php if(!empty($_GET['join_team'])){ ?>
setTimeout(function() {
    //window.location.href = 'http://canchita.stage01.obdemo.com';
    var joinPlyer_id = '<?php echo $_GET['join_team']; ?>';
    $.ajax({
        url: '<?php echo base_url(); ?>site/get_pleyer_email_id/' + joinPlyer_id,
        type: 'POST',
        beforeSend: function() {
            $('#loader').show();
        },
        success: function(res) {
            $('#loader').hide();
            $("#loginppsup").show();
            $('#username').val(res);
            $('#password').val('');
        }
    });
}, 2000);

<?php } ?>
</script>