$(function() {
    $("#cl2").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").show(1e3), $("#cltb3").hide(1e3), $("#cltb6").hide(1e3), $("#cltb7").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }), $("#cl1").click(function() {
        $(this).addClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").show(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb6").hide(1e3), $("#cltb7").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }), $("#cl3").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").show(1e3), $("#cltb6").hide(1e3), $("#cltb7").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }), $("#cl4").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb6").hide(1e3), $("#cltb7").hide(1e3), $("#mcltb4").show(1e3), $("#cltb5").show(1e3), $("#mcltb5").hide(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }), $("#cl5").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb6").hide(1e3), $("#cltb7").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").show(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }),$("#cl7").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb6").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#cltb7").show(), $("#sim").hide(1e3)
    }), $("#stim").click(function() {
        $("#cl2").addClass("active"), $("#cl1").removeClass("active"), $("#cl3").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").show(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#cl7").removeClass("active"), $("#sim").show(2500), $("html, body").animate({
            scrollTop: $("#sim").offset().top
        }, 2500)
    }), $("#plmi").click(function() {
        $("#cl1").addClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb4").hide(1e3), $("#sim").hide(1e3), $("#cl7").removeClass("active")
    }), $("#cl1,#cl2,#cl3").click(function() {
        $("#cltb5").hide()
    }), $("#cl1,#cl2,#cl3,cl4").click(function() {
        $("#pcltb,.grnd").hide()
    }), $("#invitePlayer").click(function() {
        $('#player-register').hide();
        $('#pEmailId').val('');
        $('#pEmailId').next('label.error').hide();
        $("#invitePlayerppsup").show();
        $('#search_reg_user_input').val('');
        $('#main_address').val(''); //by shyam**
        get_reg_user()
    }), $("#cl6").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb5").hide(1e3), $("#cltb6").show(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#sim").hide(1e3),$("#cltb7").hide(1e3), $("#cl7").removeClass("active")
    }), setInterval(function() {
        $.ajax({
            type: "POST",
            url: "../team/loadTeamPosts",
            data: {
                team_id: team_id,
                canchita_tokan: csrf_value
            },
            success: function(e) {
                $(".totlaPosts").html(e)
            }
        })
    }, 7e4)
});
