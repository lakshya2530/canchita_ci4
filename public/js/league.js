function addFields() {
    $("#fi1open").hide(1e3), $("#field_id,#fieldname,#location").val(""), $('#add_field_lbl').text('Add Field'), $('#fld_btn').html('<input type="button" class="btn btn-red marz btnredwi" value="Save" id="addF" style="float:right;" onclick="addF();" >'), $("#fieldname").focus(), $("#fi2open").show(1e3)
}

function addReferee() {
    $("#ref1open").hide(1e3), $("#refreeid,#refereename,#rname,#remail").val(""),$('#add_refree_lbl').text('Add Referee'), $('#ref_btn').html('<input type="button" class="btn btn-red marz btnredwi" value="Save" id="addR" style="float:right;" onclick="addR();">'), $("#refereename").focus(), $("#ref2open").show(1e3)
}

function getMatchData(a) {
    $.ajax({
        type: "post",
        url: "../league/getMatch",
        data: {
            id: a,
            canchita_tokan: csrf_value
        },
        success: function(a) {
            $("#us1open").html(a)
        }
    })
}

$(function() {
    $("#cl2").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").show(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#cl1").click(function() {
        $(this).addClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").show(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").hide(1e3), $("#sim").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#cl3").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").show(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").hide(1e3), $("#sim").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#cl4").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl5").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#mcltb4").show(1e3), $("#cltb5").show(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").hide(1e3), $("#sim").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#cl5").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl6").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").show(1e3), $("#mcltb6").hide(1e3), $("#sim").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#cl6").click(function() {
        $(this).addClass("active"), $("#cl1").removeClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cl5").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").show(1e3), $("#us1open").hide(), $("#mms1open").hide(), $("#sim").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#stim").click(function() {
        $("#cl2").addClass("active"), $("#cl1").removeClass("active"), $("#cl3").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").show(1e3), $("#cltb3").hide(1e3), $("#mcltb4").hide(1e3), $("#mcltb5").hide(1e3), $("#mcltb6").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#plmi").click(function() {
        $("#cl1").addClass("active"), $("#cl2").removeClass("active"), $("#cl3").removeClass("active"), $("#cl4").removeClass("active"), $("#cltb1").hide(1e3), $("#cltb2").hide(1e3), $("#cltb3").hide(1e3), $("#cltb4").hide(1e3), $("#sim").hide(1e3), $("#pcltb").show(1e3), $("#cat1open").hide(1e3)
    }), $("#bs1").click(function() {
        $("#bs1").addClass("active"),$("#cat1").removeClass("active"), $("#ls1").removeClass("active"), $("#fi1").removeClass("active"), $("#ref1").removeClass("active"), $("#bs1open").show(1e3), $("#ls11open").hide(1e3), $("#fi1open").hide(1e3), $("#fi2open").hide(1e3), $("#ref1open").hide(1e3), $("#ref2open").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#ls1").click(function() {
        $("#bs1").removeClass("active"),$("#cat1").removeClass("active"), $("#ls1").addClass("active"), $("#fi1").removeClass("active"), $("#ref1").removeClass("active"), $("#bs1open").hide(1e3), $("#ls11open").show(1e3), $("#fi1open").hide(1e3), $("#fi2open").hide(1e3), $("#ref1open").hide(1e3), $("#ref2open").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#fi1").click(function() {
        $("#bs1").removeClass("active"),$("#cat1").removeClass("active"), $("#ls1").removeClass("active"), $("#fi1").addClass("active"), $("#ref1").removeClass("active"), $("#bs1open").hide(1e3), $("#ls11open").hide(1e3), $("#fi1open").show(1e3), $("#fi2open").hide(1e3), $("#ref1open").hide(1e3), $("#ref2open").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#ref1").click(function() {
        $("#bs1").removeClass("active"),$("#cat1").removeClass("active"), $("#ls1").removeClass("active"), $("#fi1").removeClass("active"), $("#ref1").addClass("active"), $("#bs1open").hide(1e3), $("#ls11open").hide(1e3), $("#fi1open").hide(1e3), $("#fi2open").hide(1e3), $("#ref2open").hide(1e3), $("#cat1open").hide(1e3), $("#ref1open").show(1e3)
    }), $("#ms1").click(function() {
        $("#us1").removeClass("active"),$("#cat1").removeClass("active"), $("#mms1").removeClass("active"), $("#ms1").addClass("active"), $("#ms1open").show(1e3), $("#us1open").hide(1e3), $("#mms1open").hide(1e3), $("#cat1open").hide(1e3)
    }), $("#us1").click(function() {
        $("#us1").addClass("active"), $("#cat1").removeClass("active"),$("#ms1").removeClass("active"), $("#mms1").removeClass("active"), $("#ms1open").hide(1e3), $("#mms1open").hide(1e3), $("#cat1open").hide(1e3), $("#us1open").show(1e3)
    }), $("#mms1").click(function() {
        $("#mms1").addClass("active"),$("#cat1").removeClass("active"), $("#ms1").removeClass("active"), $("#us1").removeClass("active"), $("#ms1open").hide(1e3), $("#us1open").hide(1e3), $("#cat1open").hide(1e3), $("#mms1open").show(1e3)
    }), $("#cat1").click(function() {
        $("#cat1").addClass("active"), $("#bs1").removeClass("active"), $("#ls1").removeClass("active"), $("#ls1").removeClass("active"), $("#ref1").removeClass("active"), $("#mms1").removeClass("active"), $("#ms1").removeClass("active"), $("#us1").removeClass("active"), $("#fi1").removeClass("active"), $("#ms1open").hide(1e3), $("#us1open").hide(1e3), $("#mms1open").hide(1e3), $("#bs1open").hide(1e3), $("#cat1open").show(1e3), $("#bs1open").hide(1e3), $("#ls11open").hide(1e3), $("#fi1open").hide(1e3), $("#fi2open").hide(1e3), $("#ref1open").hide(1e3), $("#ref2open").hide(1e3)
    }), $("#smm").click(function() {
        $("#smm").addClass("active"),$("#cat1").removeClass("active"), $("#mms1").removeClass("active"), $("#ms1").removeClass("active"), $("#us1").removeClass("active"), $("#fi1").removeClass("active"), $("#ms1open").hide(1e3), $("#us1open").hide(1e3), $("#mms1open").hide(1e3), $("#bs1open").hide(1e3), $("#us1open").show(1e3), $("#bs1open").hide(1e3), $("#ls11open").hide(1e3), $("#fi1open").hide(1e3), $("#fi2open").hide(1e3), $("#ref1open").hide(1e3), $("#ref2open").hide(1e3)
    }), $("#smm").click(function() {
        $("#smm").addClass("active"), $("#ms1_g").removeClass("active"), $("#mms1").removeClass("active"), $("#ms1open_g").hide(1e3), $("#mms1open").hide(1e3), $("#cat1open").hide(1e3), $("#us1open_g").show(1e3)
    }), $("#ms1_g").click(function() {
        $("#ms1_g").addClass("active"), $("#smm").removeClass("active"), $("#mms1").removeClass("active"), $("#us1open_g").hide(1e3), $("#mms1open").hide(1e3), $("#cat1open").hide(1e3), $("#ms1open_g").show(1e3)
    }), $("#alrpart").click(function() {
        $("#alrpartopen").slideDown(1e3), $("#teamwanjoiopen").slideUp(1e3)
    }), $("#teamwanjoi").click(function() {
        $("#alrpartopen").slideUp(1e3), $("#teamwanjoiopen").slideDown(1e3)
    }), 
	$("#joinTeam").click(function() {
		$('#join_league_search').val('');
		$('#join_league_search').focus();
		$('#team_not_reg').hide();
		$('#search_email').next('label.error').hide();
        $("#joinTeamppsup").show();
		search_team();
		$('#search_email').val('');
    }), $("#mmtime").timepicker({
        timeFormat: "hh:mm tt"
    }), $(".mdate").datepicker()
}), $("#comptId").on("change", function() {
    3 == $(this).val() ? $("#showHideRound").hide() : $("#showHideRound").show()
}), $("#match").click(function() {
    var a = $("#matchSchedulerId").serialize();
    $.ajax({
        type: "post",
        url: "../league/matchScheduler",
        data: {
            a
        },
        success: function(a) {
            window.alert("Match Schedule Generate Successfully .")
        }
    })
}), $("#createMatch").click(function() {
    var a = $("#manualMatchScheduleId").serialize();
    $.ajax({
        type: "post",
        url: "../league/manualMatchSchedulerStepOne",
        data: {
            a
        },
        success: function(a) {
            console.log(a), $("#mms1open").html(a)
        }
    })
});
