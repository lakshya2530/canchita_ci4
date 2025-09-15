var ajax_search_active = false;
function isNumber(evt) {
  evt = evt ? evt : window.event;
  var charCode = evt.which ? evt.which : evt.keyCode;
  if (charCode > 31 && (charCode < 46 || charCode > 57)) {
    return false;
  }
  return true;
}

function resizeequalheight() {
  equalHeight($("ul.listing li .item_box"));
}
function equalHeight(group) {
  tallest = 0;
  group.height("");
  group.each(function () {
    thisHeight = $(this).height();
    if (thisHeight > tallest) {
      tallest = thisHeight;
    }
  });
  group.height(tallest);
}
$(function () {
  $(window).resize(function () {
    setTimeout("resizeequalheight()", 250);
  });
  setTimeout("resizeequalheight()", 250);
});

function ab() {
  $("#popup").val(""), $("#simple-criteria").toggle();
}

function ab1() {
  $("#simple-radius").toggle();
}

function ab2() {
  $("#simple-location").toggle();
}

function search_tlp() {
  var load_data2 = true;
  var load_more_data2 = true;
  var flag = $(".flag").val();

  if (!load_data2 && !load_more_data2 && flag == 2) {
    return false;
  }

  load_data2 = false;
  $(".flag").val("2");

  val1 = $("#popup").val();
  var keyword = val1.trim();
  var lat_lon = $("#center_lat_lon").val();
  var miles = $("#pptype").val();
  var val = $("#pppage").val();
  if (val == "league") {
    $(".lgdescbox_league").show();
    $(".lgdescbox_team").hide();
  } else if (val == "team") {
    $(".lgdescbox_team").show();
    $(".lgdescbox_league").hide();
  } else {
    $(".lgdescbox_team").show();
    $(".lgdescbox_league").show();
  }
  keyword.length >= 1 &&
    $.ajax({
      url: site_url + "find/ajax_search",
      type: "POST",
      beforeSend: function () {
        $("#g_search_record").html("");
        $("#g_search_record_team").html("");
        $("#g_search_record_league").html("");
        $("#loader").show();
      },
      data: {
        val: val,
        keyword: keyword,
        miles: miles,
        center_lat_lon: lat_lon,
      },
      success: function (res) {
        var r = JSON.parse(res);
        if (r.not_found) {
          load_more_data2 = false;
          $("#loader").hide();
          toastr.info(r.not_found);
        } else {
          res = r.result;
          $(function () {
            setTimeout("resizeequalheight()", 250);
          });
          load_data2 = false;
          load_more_data2 = false;
          // if(u_id	!= ''){
          if (typeof u_id != "undefined") {
            if (val.length != 0) {
              $(".lgdescbox").hide();
              $(".lgdescbox_" + val).show();
              $("#g_search_record").html("");
              $("#g_search_record").addClass("downshift");
              $("#g_search_record_" + val).addClass("downshift");
              $("#g_search_record").html(res);
              $("#g_search_record_" + val).html(res);
              $("#loader").hide();
            } else {
              $(".lgdescbox").show();
              $("#g_search_record").html("");
              $("#g_search_record").addClass("downshift");
              $("#g_search_record").html(res);
              $("#g_search_record_league").html(res);
              $("#g_search_record_league").addClass("downshift");
              $("#loader").hide();
            }
          } else {
            $("#g_search_record").html("");
            $("#g_search_record").addClass("downshift");
            $("#g_search_record").html(res);
            $("#g_search_record_league").html(res);
            $("#g_search_record_league").addClass("downshift");
            $("#loader").hide();
          }
          $(".load_more_click").hide();
          $(".owe_new_heading").hide();
          $("#loader").hide();
          ajax_search_active = "true";
          if (typeof calltoloadmore !== "undefined") {
            calltoloadmore();
          }
        }
        $(".flag").val("1");
      },
    });
  setTimeout(function () {
    $("#loader").hide();
  }, 1000);
}

function search_custom_tlp(a) {
  var b = $("#popup").val(),
    c = $("#s_miles").text().trim(),
    d = b.trim();
  d.length >= 0 &&
    $.ajax({
      type: "POST",
      url: site_url + "site/search_custom_tlp",
      data: {
        table: a,
        keyword: d,
        dis: c,
        canchita_tokan: csrf_value,
      },
      success: function (a) {
        $("#g_search_record").html(a);
      },
    });
}

function search_user_tlp() {
  val1 = $("#popup").val();
  var a = val1.trim(),
    b = $("#s_miles").text().trim();
  a.length >= 1 &&
    $.ajax({
      url: site_url + "users/search_user_tlp",
      type: "post",
      data: {
        keyword: a,
        dis: b,
        canchita_tokan: csrf_value,
      },
      success: function (a) {
        $("#g_search_record").html(a);
      },
    });
}

function search_user_custom_tlp(a) {
  val1 = $("#popup").val();
  var b = $("#s_miles").text().trim(),
    c = val1.trim();
  c.length >= 0 &&
    $.ajax({
      type: "POST",
      url: site_url + "users/search_user_custom_tlp",
      data: {
        table: a,
        keyword: c,
        dis: b,
        canchita_tokan: csrf_value,
      },
      success: function (a) {
        $("#g_search_record").html(a);
      },
    });
}

function sportSearch(a) {
  var b = a.trim();
  b.length >= 1 &&
    $.ajax({
      url: site_url + "site/search_user_sport",
      type: "post",
      data: {
        keyword: b,
        canchita_tokan: csrf_value,
      },
      success: function (a) {
        $("#g_search_record").html(a);
      },
    });
}

function search_loc(a) {
  a.length > 2
    ? $.ajax({
        url: site_url + "site/autoSearch",
        type: "post",
        data: {
          keyword: a,
          canchita_tokan: csrf_value,
        },
        success: function (a) {
          $(".loc_seach").show(), a && $("#loc_seach_ul").html(a);
        },
      })
    : $("#loc_seach_ul").html("");
}

function search_loc_g(a) {
  if (a.length > 0) {
    $.ajax({
      url: site_url + "find/autoSearch_for_search",
      type: "post",
      data: {
        keyword: a,
        canchita_tokan: csrf_value,
      },
      success: function (a) {
        $(".loc_seach").show(), a && $("#loc_seach_ul").html(a);
      },
    });
  } else {
    $("#loc_seach_ul").html("");
  }
}
$(document).ready(function () {
  $(window).scroll(function () {
    $(window).scrollTop() > 480
      ? $(".search-div").addClass("fixed-search")
      : $(".search-div").removeClass("fixed-search");
  }),
    $(".home_icon").click(function () {
      $(window).scrollTop(0);
    }),
    $("#serinp").click(function () {
      $("body").toggleClass("searhShowIcon"), console.log("adding");
    }),
    $("#snop").click(function () {
      $("#ppsup").show(),
        $("#uemail").val(""),
        $("#uemailerror").text(""),
        $("#passerror").text(""),
        $("#pass").val(""),
        $(".error").text("");
    }),
    $(".cl").click(function () {
      $("#ppsup").hide(),
        $("#loginppsup").hide(),
        $("#forgppp").hide(),
        $("#ppsupstep").hide(),
        $("#addfielsppsup").hide(),
        $("#addrefreeppsup").hide(),
        $("#invitePlayerppsup").hide(),
        $("#joinTeamppsup").hide(),
        $("#sharepopups").hide();
    }),
    $("#snsignin").click(function () {
      $("#loginfail").text(""),
        $("#username").val(""),
        $("#password").val(""),
        $("#loginppsup").show(),
        $("#password").val("");
    }),
    $("#snsignin_1").click(function () {
      $("#loginfail").text(""),
        $("#username").val(""),
        $("#password").val(""),
        $("#forgppp").hide(),
        $("#loginppsup").show(),
        $("#password").val(""),
        $("#username").val() ? $("#password").focus() : $("#username").focus();
    }),
    $("#splin").click(function () {
      $("#ppsup").show(),
        $("#loginppsup").hide(),
        $(".ussel").val(""),
        $("#uemailerror").text(""),
        $("#passerror").text(""),
        $("#pass").val(""),
        $(".error").text("");
    }),
    $("#ffcl").click(function () {
      $("#forgppp").show(),
        $("#resmail").val(""),
        $("#resmail").focus(),
        $("#reset_password_input").val(""),
        $("#reset_password_input").next("label").html(""),
        $("#forgot_password_error").empty(),
        $("#forgot_password_error").empty(),
        $("#loginppsup").hide();
    }),
    $("#canc").click(function () {
      $("#forgppp").hide();
    }),
    $("#rem").click(function () {
      $("#forgppp").hide(), $("#loginppsup").show();
    }),
    $("#seric").click(function () {
      $("#serinp").slideToggle(300);
    }),
    $("#textcl").click(function () {
      $("#textclop").slideToggle(500);
    }),
    $("#frcl").click(function () {
      $("#teamslopt").slideToggle(300);
    }),
    $("#notificationLink").click(function () {
      return (
        $.post(
          nstatusUrl,
          {
            canchita_tokan: csrf_value,
          },
          function (a) {
            $("#ncount").text(""), $("#notifyul").html(a); /*console.log(a)*/ //by shyam**
          }
        ),
        $("#notificationContainer").toggle("show"),
        $("#notification_count").fadeOut("slow"),
        !1
      );
    }),
    $(".mobile_click_notify").click(function () {
      return (
        $.post(
          nstatusUrl,
          {
            canchita_tokan: csrf_value,
          },
          function (a) {
            $(".ncount").text(""),
              $(".notificationContainer_dv .notifyul").html(
                a
              ); /*console.log(a)*/ //by shyam**
          }
        ),
        $("#notificationContainer").toggle("show"),
        $("#notification_count").fadeOut("slow"),
        !1
      );
    }),
    $(document).click(function () {
      $("#notificationContainer").hide();
    }),
    $("#notificationContainer").click(function () {
      return !1;
    });
}),
  $(function () {
    $(".icon_search_outer").click(function () {
      $("#simple-criteria").hide(),
        search_tlp(),
        $(".flag").val("1"),
        (load_more_data = true);
    }),
      $(".searchOuter").keypress(function (a) {
        13 == a.which &&
          ($("#simple-criteria").hide(),
          search_tlp(),
          $(".flag").val("1"),
          (load_more_data = true));
      }),
      $("ul[id*=simple-radius] li").click(function () {
        var a = $(this).text();
        $("#s_miles").text(a);
      }),
      $(document).click(function (a) {
        "" == a.target.id &&
          ($("#simple-criteria").hide(),
          $("#simple-radius").hide(),
          $("#simple-location").hide());
      });
  }),
  $(function () {
    $(".icon_search_inner").click(function () {
      $("#simple-criteria").hide(),
        search_tlp(),
        $(".flag").val("1"),
        (load_more_data = true);
    }),
      $(".searchInner").keypress(function (a) {
        13 == a.which &&
          ($("#simple-criteria").hide(),
          search_tlp(),
          $(".flag").val("1"),
          (load_more_data = true));
      }),
      $("ul[id*=simple-radius] li").click(function () {
        var a = $(this).text();
        $("#s_miles").text(a);
      });
  }),
  $(function () {
    $("#searchingLoc").keypress(function (a) {
      if (13 == a.which) {
        var b = $(this).val();
        b.length > 0 &&
          $.ajax({
            url: site_url + "site/setCurAddress",
            type: "post",
            data: {
              address: b,
              canchita_tokan: csrf_value,
            },
            success: function (a) {
              $("#curAddress").html(b), $("#simple-location").hide();
            },
          });
      }
    });
  });
