<?= view('includes/header'); ?>

<?php 
$session = session();

if ($session->has('current_address')) {
    $lat_lan = json_decode($session->get('current_address'), true);
    $lat     = isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
    $lon     = isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
    $lat_lon = $lat . "_" . $lon;
}
?>


<style>
        .lst-kix_nrhoe0tgzbb1-1>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-1
        }
        ul.lst-kix_32cudkqai1np-7{
            list-style-type:none
        }
        ul.lst-kix_32cudkqai1np-8{
            list-style-type:none
        }
        ul.lst-kix_32cudkqai1np-5{
            list-style-type:none
        }
        ul.lst-kix_32cudkqai1np-6{
            list-style-type:none
        }
        ul.lst-kix_32cudkqai1np-4{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-2>li:before{
            content:"\0025a0 "
        }
        ul.lst-kix_32cudkqai1np-1{
            list-style-type:none
        }
        ul.lst-kix_32cudkqai1np-2{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-3>li:before{
            content:"\0025cf "
        }
        ul.lst-kix_32cudkqai1np-0{
            list-style-type:none
        }
        ol.lst-kix_nrhoe0tgzbb1-1.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-1 0
        }
        ol.lst-kix_nrhoe0tgzbb1-7.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-7 0
        }
        .lst-kix_mnqik6kmrd0v-1>li:before{
            content:"\0025cb "
        }
        .lst-kix_uk3mc2l6qots-6>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-6
        }
        ol.lst-kix_dq7spvfr6oxu-4.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-4 0
        }
        .lst-kix_mnqik6kmrd0v-0>li:before{
            content:"\0025cf "
        }
        .lst-kix_99ggf8olabmx-1>li{
            counter-increment:lst-ctn-kix_99ggf8olabmx-1
        }
        .lst-kix_99ggf8olabmx-3>li:before{
            content:"- "
        }
        .lst-kix_ti48pfw4iug1-7>li:before{
            content:"\0025cb "
        }
        .lst-kix_ti48pfw4iug1-8>li:before{
            content:"\0025a0 "
        }
        .lst-kix_99ggf8olabmx-1>li:before{
            content:"" counter(lst-ctn-kix_99ggf8olabmx-1,decimal) ". "
        }
        .lst-kix_99ggf8olabmx-5>li:before{
            content:"- "
        }
        .lst-kix_ti48pfw4iug1-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_99ggf8olabmx-2>li:before{
            content:"- "
        }
        .lst-kix_99ggf8olabmx-6>li:before{
            content:"- "
        }
        .lst-kix_99ggf8olabmx-7>li:before{
            content:"- "
        }
        .lst-kix_uk3mc2l6qots-8>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-8
        }
        ol.lst-kix_dq7spvfr6oxu-1{
            list-style-type:none
        }
        ol.lst-kix_dq7spvfr6oxu-0{
            list-style-type:none
        }
        ol.lst-kix_dq7spvfr6oxu-5{
            list-style-type:none
        }
        ol.lst-kix_dq7spvfr6oxu-4{
            list-style-type:none
        }
        .lst-kix_ti48pfw4iug1-6>li:before{
            content:"\0025cf "
        }
        .lst-kix_99ggf8olabmx-0>li:before{
            content:"- "
        }
        .lst-kix_99ggf8olabmx-8>li:before{
            content:"- "
        }
        ol.lst-kix_dq7spvfr6oxu-3{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-0>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-0
        }
        ol.lst-kix_dq7spvfr6oxu-2{
            list-style-type:none
        }
        ol.lst-kix_dq7spvfr6oxu-8{
            list-style-type:none
        }
        .lst-kix_ti48pfw4iug1-0>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_dq7spvfr6oxu-7{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-5.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-5 0
        }
        ol.lst-kix_dq7spvfr6oxu-6{
            list-style-type:none
        }
        .lst-kix_uk3mc2l6qots-8>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-8,lower-roman) ". "
        }
        .lst-kix_ti48pfw4iug1-1>li:before{
            content:"\0025cb "
        }
        .lst-kix_uk3mc2l6qots-6>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-6,decimal) ". "
        }
        .lst-kix_ti48pfw4iug1-3>li:before{
            content:"\0025cf "
        }
        .lst-kix_ti48pfw4iug1-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_uk3mc2l6qots-5>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-5,lower-roman) ". "
        }
        .lst-kix_uk3mc2l6qots-7>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-7,lower-latin) ". "
        }
        .lst-kix_r9kzn2vfofxo-2>li{
            counter-increment:lst-ctn-kix_r9kzn2vfofxo-2
        }
        .lst-kix_ti48pfw4iug1-2>li:before{
            content:"\0025a0 "
        }
        .lst-kix_99ggf8olabmx-4>li:before{
            content:"- "
        }
        ol.lst-kix_uk3mc2l6qots-4.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-4 0
        }
        .lst-kix_uk3mc2l6qots-2>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-2,lower-roman) ". "
        }
        .lst-kix_941afp6thb13-0>li:before{
            content:"\0025cf "
        }
        .lst-kix_pg24kzwnpsb0-3>li:before{
            content:"- "
        }
        .lst-kix_pg24kzwnpsb0-4>li:before{
            content:"- "
        }
        .lst-kix_uk3mc2l6qots-1>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-1,lower-latin) ". "
        }
        .lst-kix_uk3mc2l6qots-3>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-3,decimal) ". "
        }
        ol.lst-kix_dq7spvfr6oxu-5.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-5 0
        }
        .lst-kix_uk3mc2l6qots-4>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-4,lower-latin) ". "
        }
        .lst-kix_uk3mc2l6qots-0>li:before{
            content:"" counter(lst-ctn-kix_uk3mc2l6qots-0,decimal) ". "
        }
        ol.lst-kix_nrhoe0tgzbb1-6.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-6 0
        }
        .lst-kix_pg24kzwnpsb0-7>li:before{
            content:"- "
        }
        .lst-kix_pg24kzwnpsb0-5>li:before{
            content:"- "
        }
        .lst-kix_pg24kzwnpsb0-6>li:before{
            content:"- "
        }
        ol.lst-kix_v29f48mqxp4f-4.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-4 0
        }
        ol.lst-kix_uk3mc2l6qots-5.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-5 0
        }
        ol.lst-kix_r9kzn2vfofxo-2.start{
            counter-reset:lst-ctn-kix_r9kzn2vfofxo-2 0
        }
        .lst-kix_dq7spvfr6oxu-7>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-7
        }
        .lst-kix_pg24kzwnpsb0-8>li:before{
            content:"- "
        }
        .lst-kix_nrhoe0tgzbb1-5>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-5
        }
        ul.lst-kix_ychzmusdpsl6-8{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-7{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-6{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-5{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-4{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-3{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-2{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-1{
            list-style-type:none
        }
        ul.lst-kix_ychzmusdpsl6-0{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-4>li:before{
            content:"\0025cb "
        }
        ul.lst-kix_5cosbrhxydzs-6{
            list-style-type:none
        }
        ul.lst-kix_5cosbrhxydzs-5{
            list-style-type:none
        }
        ul.lst-kix_5cosbrhxydzs-4{
            list-style-type:none
        }
        ol.lst-kix_32cudkqai1np-3.start{
            counter-reset:lst-ctn-kix_32cudkqai1np-3 0
        }
        ul.lst-kix_5cosbrhxydzs-3{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-5>li:before{
            content:"\0025a0 "
        }
        ul.lst-kix_5cosbrhxydzs-8{
            list-style-type:none
        }
        ul.lst-kix_5cosbrhxydzs-7{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-8>li:before{
            content:"\0025a0 "
        }
        .lst-kix_v29f48mqxp4f-6>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-6
        }
        .lst-kix_mnqik6kmrd0v-6>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_dq7spvfr6oxu-0.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-0 0
        }
        ul.lst-kix_5cosbrhxydzs-2{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-3>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-3
        }
        ul.lst-kix_5cosbrhxydzs-1{
            list-style-type:none
        }
        .lst-kix_mnqik6kmrd0v-7>li:before{
            content:"\0025cb "
        }
        ul.lst-kix_5cosbrhxydzs-0{
            list-style-type:none
        }
        .lst-kix_uk3mc2l6qots-4>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-4
        }
        ul.lst-kix_r9kzn2vfofxo-8{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-4>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-4
        }
        ul.lst-kix_r9kzn2vfofxo-7{
            list-style-type:none
        }
        ul.lst-kix_r9kzn2vfofxo-6{
            list-style-type:none
        }
        .lst-kix_uk3mc2l6qots-1>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-1
        }
        ul.lst-kix_r9kzn2vfofxo-5{
            list-style-type:none
        }
        ul.lst-kix_r9kzn2vfofxo-4{
            list-style-type:none
        }
        ul.lst-kix_r9kzn2vfofxo-3{
            list-style-type:none
        }
        ul.lst-kix_r9kzn2vfofxo-1{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-7>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-7,lower-latin) ". "
        }
        ul.lst-kix_r9kzn2vfofxo-0{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-7>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-7
        }
        .lst-kix_32cudkqai1np-8>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_99ggf8olabmx-1{
            list-style-type:none
        }
        .lst-kix_ychzmusdpsl6-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_ychzmusdpsl6-7>li:before{
            content:"\0025cb "
        }
        ol.lst-kix_nrhoe0tgzbb1-7{
            list-style-type:none
        }
        ol.lst-kix_nrhoe0tgzbb1-8{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-2{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-3{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-0{
            list-style-type:none
        }
        .lst-kix_705f6a4906ti-0>li:before{
            content:"- "
        }
        ul.lst-kix_705f6a4906ti-1{
            list-style-type:none
        }
        .lst-kix_705f6a4906ti-4>li:before{
            content:"- "
        }
        .lst-kix_uk3mc2l6qots-2>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-2
        }
        .lst-kix_nrhoe0tgzbb1-3>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-3,decimal) ". "
        }
        ul.lst-kix_705f6a4906ti-6{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-7{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-4{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-5{
            list-style-type:none
        }
        ul.lst-kix_705f6a4906ti-8{
            list-style-type:none
        }
        .lst-kix_705f6a4906ti-2>li:before{
            content:"- "
        }
        .lst-kix_dq7spvfr6oxu-4>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-4
        }
        .lst-kix_nrhoe0tgzbb1-5>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-5,lower-roman) ". "
        }
        ol.lst-kix_7xse17vtytr0-2{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-1>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-1,lower-latin) ". "
        }
        .lst-kix_705f6a4906ti-8>li:before{
            content:"- "
        }
        .lst-kix_dq7spvfr6oxu-6>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-6
        }
        .lst-kix_dq7spvfr6oxu-3>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-3,decimal) ". "
        }
        .lst-kix_v29f48mqxp4f-5>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-5
        }
        ol.lst-kix_941afp6thb13-2{
            list-style-type:none
        }
        .lst-kix_uk3mc2l6qots-3>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-3
        }
        ol.lst-kix_941afp6thb13-3{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-1.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-1 0
        }
        .lst-kix_705f6a4906ti-6>li:before{
            content:"- "
        }
        .lst-kix_v29f48mqxp4f-4>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-4,lower-latin) ". "
        }
        .lst-kix_dq7spvfr6oxu-7>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-7,lower-latin) ". "
        }
        .lst-kix_dq7spvfr6oxu-5>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-5,lower-roman) ". "
        }
        .lst-kix_v29f48mqxp4f-2>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-2,lower-roman) ". "
        }
        ol.lst-kix_nrhoe0tgzbb1-0.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-0 0
        }
        ol.lst-kix_nrhoe0tgzbb1-3.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-3 0
        }
        .lst-kix_v29f48mqxp4f-0>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-0,decimal) ". "
        }
        .lst-kix_941afp6thb13-3>li{
            counter-increment:lst-ctn-kix_941afp6thb13-3
        }
        .lst-kix_pg24kzwnpsb0-1>li:before{
            content:"- "
        }
        ul.lst-kix_mnqik6kmrd0v-2{
            list-style-type:none
        }
        .lst-kix_941afp6thb13-2>li:before{
            content:"" counter(lst-ctn-kix_941afp6thb13-2,decimal) ". "
        }
        ul.lst-kix_mnqik6kmrd0v-1{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-0{
            list-style-type:none
        }
        ol.lst-kix_nrhoe0tgzbb1-2.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-2 0
        }
        ol.lst-kix_dq7spvfr6oxu-2.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-2 0
        }
        .lst-kix_941afp6thb13-4>li:before{
            content:"\0025cb "
        }
        ol.lst-kix_99ggf8olabmx-1.start{
            counter-reset:lst-ctn-kix_99ggf8olabmx-1 0
        }
        .lst-kix_32cudkqai1np-3>li{
            counter-increment:lst-ctn-kix_32cudkqai1np-3
        }
        .lst-kix_941afp6thb13-6>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_uk3mc2l6qots-8.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-8 0
        }
        .lst-kix_941afp6thb13-8>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_v29f48mqxp4f-6{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-6>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-6
        }
        ol.lst-kix_v29f48mqxp4f-7{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-4{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-5{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-5>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-5
        }
        ol.lst-kix_dq7spvfr6oxu-3.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-3 0
        }
        ol.lst-kix_v29f48mqxp4f-8{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-0.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-0 0
        }
        ul.lst-kix_mnqik6kmrd0v-6{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-5{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-4{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-3{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-2{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-3{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-0{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-8{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-1{
            list-style-type:none
        }
        ul.lst-kix_mnqik6kmrd0v-7{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-0>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-0
        }
        ol.lst-kix_uk3mc2l6qots-7.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-7 0
        }
        .lst-kix_uk3mc2l6qots-7>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-7
        }
        ol.lst-kix_v29f48mqxp4f-2.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-2 0
        }
        .lst-kix_r9kzn2vfofxo-7>li:before{
            content:"\0025cb "
        }
        .lst-kix_r9kzn2vfofxo-6>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_dq7spvfr6oxu-7.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-7 0
        }
        .lst-kix_r9kzn2vfofxo-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_r9kzn2vfofxo-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_r9kzn2vfofxo-8>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_nrhoe0tgzbb1-4.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-4 0
        }
        ol.lst-kix_v29f48mqxp4f-8.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-8 0
        }
        ol.lst-kix_uk3mc2l6qots-1.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-1 0
        }
        .lst-kix_nrhoe0tgzbb1-2>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-2
        }
        .lst-kix_uk3mc2l6qots-5>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-5
        }
        .lst-kix_5cosbrhxydzs-0>li:before{
            content:"\0025cf "
        }
        .lst-kix_r9kzn2vfofxo-2>li:before{
            content:"" counter(lst-ctn-kix_r9kzn2vfofxo-2,decimal) ". "
        }
        ol.lst-kix_32cudkqai1np-3{
            list-style-type:none
        }
        .lst-kix_5cosbrhxydzs-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_5cosbrhxydzs-6>li:before{
            content:"\0025cf "
        }
        .lst-kix_r9kzn2vfofxo-3>li:before{
            content:"\0025cb "
        }
        .lst-kix_5cosbrhxydzs-1>li:before{
            content:"\0025cb "
        }
        .lst-kix_5cosbrhxydzs-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_r9kzn2vfofxo-0>li:before{
            content:"\0025cf "
        }
        .lst-kix_5cosbrhxydzs-2>li:before{
            content:"\0025a0 "
        }
        .lst-kix_r9kzn2vfofxo-1>li:before{
            content:"\0025cb "
        }
        .lst-kix_5cosbrhxydzs-3>li:before{
            content:"\0025cf "
        }
        .lst-kix_7xse17vtytr0-1>li:before{
            content:"\0025cb "
        }
        ul.lst-kix_7xse17vtytr0-0{
            list-style-type:none
        }
        .lst-kix_7xse17vtytr0-2>li:before{
            content:"" counter(lst-ctn-kix_7xse17vtytr0-2,decimal) ". "
        }
        .lst-kix_7xse17vtytr0-3>li:before{
            content:"\0025cb "
        }
        .lst-kix_7xse17vtytr0-5>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_941afp6thb13-2.start{
            counter-reset:lst-ctn-kix_941afp6thb13-2 0
        }
        .lst-kix_5cosbrhxydzs-8>li:before{
            content:"\0025a0 "
        }
        .lst-kix_nrhoe0tgzbb1-4>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-4
        }
        .lst-kix_7xse17vtytr0-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_5cosbrhxydzs-7>li:before{
            content:"\0025cb "
        }
        .lst-kix_v29f48mqxp4f-5>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-5,lower-roman) ". "
        }
        .lst-kix_7xse17vtytr0-7>li:before{
            content:"\0025cb "
        }
        .lst-kix_v29f48mqxp4f-6>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-6,decimal) ". "
        }
        .lst-kix_v29f48mqxp4f-7>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-7,lower-latin) ". "
        }
        .lst-kix_7xse17vtytr0-6>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_dq7spvfr6oxu-1.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-1 0
        }
        ul.lst-kix_7xse17vtytr0-4{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-8>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-8,lower-roman) ". "
        }
        ul.lst-kix_7xse17vtytr0-3{
            list-style-type:none
        }
        ul.lst-kix_7xse17vtytr0-1{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-1>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-1
        }
        ul.lst-kix_7xse17vtytr0-8{
            list-style-type:none
        }
        ul.lst-kix_7xse17vtytr0-7{
            list-style-type:none
        }
        ul.lst-kix_7xse17vtytr0-6{
            list-style-type:none
        }
        ul.lst-kix_7xse17vtytr0-5{
            list-style-type:none
        }
        .lst-kix_7xse17vtytr0-8>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_dq7spvfr6oxu-6.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-6 0
        }
        .lst-kix_ychzmusdpsl6-0>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_941afp6thb13-3.start{
            counter-reset:lst-ctn-kix_941afp6thb13-3 2
        }
        ol.lst-kix_nrhoe0tgzbb1-5.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-5 0
        }
        .lst-kix_ychzmusdpsl6-2>li:before{
            content:"\0025a0 "
        }
        ol.lst-kix_nrhoe0tgzbb1-1{
            list-style-type:none
        }
        ol.lst-kix_nrhoe0tgzbb1-2{
            list-style-type:none
        }
        .lst-kix_ychzmusdpsl6-1>li:before{
            content:"\0025cb "
        }
        .lst-kix_ychzmusdpsl6-3>li:before{
            content:"\0025cf "
        }
        .lst-kix_nrhoe0tgzbb1-0>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-0,decimal) ". "
        }
        ol.lst-kix_nrhoe0tgzbb1-0{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-6.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-6 0
        }
        .lst-kix_32cudkqai1np-1>li:before{
            content:"\0025cb "
        }
        ol.lst-kix_nrhoe0tgzbb1-5{
            list-style-type:none
        }
        ol.lst-kix_nrhoe0tgzbb1-6{
            list-style-type:none
        }
        .lst-kix_32cudkqai1np-0>li:before{
            content:"\0025cf "
        }
        ol.lst-kix_nrhoe0tgzbb1-3{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-1>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-1,lower-latin) ". "
        }
        ol.lst-kix_nrhoe0tgzbb1-4{
            list-style-type:none
        }
        .lst-kix_32cudkqai1np-3>li:before{
            content:"" counter(lst-ctn-kix_32cudkqai1np-3,decimal) ". "
        }
        .lst-kix_32cudkqai1np-2>li:before{
            content:"\0025a0 "
        }
        .lst-kix_32cudkqai1np-6>li:before{
            content:"\0025cf "
        }
        .lst-kix_v29f48mqxp4f-0>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-0
        }
        ol.lst-kix_v29f48mqxp4f-3.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-3 0
        }
        .lst-kix_32cudkqai1np-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_7xse17vtytr0-0>li:before{
            content:"\0025cf "
        }
        .lst-kix_32cudkqai1np-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_941afp6thb13-2>li{
            counter-increment:lst-ctn-kix_941afp6thb13-2
        }
        ul.lst-kix_99ggf8olabmx-7{
            list-style-type:none
        }
        .lst-kix_7xse17vtytr0-2>li{
            counter-increment:lst-ctn-kix_7xse17vtytr0-2
        }
        .lst-kix_32cudkqai1np-7>li:before{
            content:"\0025cb "
        }
        ul.lst-kix_99ggf8olabmx-6{
            list-style-type:none
        }
        ul.lst-kix_99ggf8olabmx-8{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-8>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-8,lower-roman) ". "
        }
        ul.lst-kix_941afp6thb13-1{
            list-style-type:none
        }
        ul.lst-kix_941afp6thb13-0{
            list-style-type:none
        }
        .lst-kix_ychzmusdpsl6-6>li:before{
            content:"\0025cf "
        }
        ul.lst-kix_941afp6thb13-5{
            list-style-type:none
        }
        .lst-kix_705f6a4906ti-1>li:before{
            content:"- "
        }
        .lst-kix_705f6a4906ti-3>li:before{
            content:"- "
        }
        ul.lst-kix_941afp6thb13-4{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-2>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-2,lower-roman) ". "
        }
        .lst-kix_nrhoe0tgzbb1-4>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-4,lower-latin) ". "
        }
        ol.lst-kix_uk3mc2l6qots-3.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-3 0
        }
        .lst-kix_ychzmusdpsl6-4>li:before{
            content:"\0025cb "
        }
        .lst-kix_ychzmusdpsl6-8>li:before{
            content:"\0025a0 "
        }
        ul.lst-kix_941afp6thb13-7{
            list-style-type:none
        }
        ul.lst-kix_941afp6thb13-6{
            list-style-type:none
        }
        ul.lst-kix_941afp6thb13-8{
            list-style-type:none
        }
        .lst-kix_nrhoe0tgzbb1-6>li:before{
            content:"" counter(lst-ctn-kix_nrhoe0tgzbb1-6,decimal) ". "
        }
        ol.lst-kix_uk3mc2l6qots-0.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-0 0
        }
        .lst-kix_nrhoe0tgzbb1-8>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-8
        }
        .lst-kix_dq7spvfr6oxu-0>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-0,decimal) ". "
        }
        .lst-kix_dq7spvfr6oxu-3>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-3
        }
        .lst-kix_dq7spvfr6oxu-2>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-2,lower-roman) ". "
        }
        .lst-kix_dq7spvfr6oxu-4>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-4,lower-latin) ". "
        }
        .lst-kix_705f6a4906ti-5>li:before{
            content:"- "
        }
        .lst-kix_705f6a4906ti-7>li:before{
            content:"- "
        }
        .lst-kix_v29f48mqxp4f-2>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-2
        }
        .lst-kix_uk3mc2l6qots-0>li{
            counter-increment:lst-ctn-kix_uk3mc2l6qots-0
        }
        .lst-kix_dq7spvfr6oxu-6>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-6,decimal) ". "
        }
        ol.lst-kix_dq7spvfr6oxu-8.start{
            counter-reset:lst-ctn-kix_dq7spvfr6oxu-8 0
        }
        ul.lst-kix_99ggf8olabmx-0{
            list-style-type:none
        }
        ul.lst-kix_99ggf8olabmx-3{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-3>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-3,decimal) ". "
        }
        ul.lst-kix_99ggf8olabmx-2{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-8>li:before{
            content:"" counter(lst-ctn-kix_dq7spvfr6oxu-8,lower-roman) ". "
        }
        ul.lst-kix_99ggf8olabmx-5{
            list-style-type:none
        }
        ul.lst-kix_99ggf8olabmx-4{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-1>li:before{
            content:"" counter(lst-ctn-kix_v29f48mqxp4f-1,lower-latin) ". "
        }
        .lst-kix_pg24kzwnpsb0-0>li:before{
            content:"- "
        }
        .lst-kix_pg24kzwnpsb0-2>li:before{
            content:"- "
        }
        ul.lst-kix_pg24kzwnpsb0-0{
            list-style-type:none
        }
        .lst-kix_v29f48mqxp4f-1>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-1
        }
        .lst-kix_941afp6thb13-1>li:before{
            content:"\0025cb "
        }
        ol.lst-kix_v29f48mqxp4f-7.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-7 0
        }
        ol.lst-kix_uk3mc2l6qots-2.start{
            counter-reset:lst-ctn-kix_uk3mc2l6qots-2 0
        }
        ol.lst-kix_7xse17vtytr0-2.start{
            counter-reset:lst-ctn-kix_7xse17vtytr0-2 0
        }
        .lst-kix_941afp6thb13-3>li:before{
            content:"" counter(lst-ctn-kix_941afp6thb13-3,decimal) ". "
        }
        .lst-kix_941afp6thb13-5>li:before{
            content:"\0025a0 "
        }
        .lst-kix_v29f48mqxp4f-7>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-7
        }
        .lst-kix_dq7spvfr6oxu-8>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-8
        }
        .lst-kix_941afp6thb13-7>li:before{
            content:"\0025cb "
        }
        .lst-kix_v29f48mqxp4f-8>li{
            counter-increment:lst-ctn-kix_v29f48mqxp4f-8
        }
        ul.lst-kix_pg24kzwnpsb0-8{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-6{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-7{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-5{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-6{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-8{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-5{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-7{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-4{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-2{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-3{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-1{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-2{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-4{
            list-style-type:none
        }
        ul.lst-kix_pg24kzwnpsb0-1{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-3{
            list-style-type:none
        }
        ol.lst-kix_uk3mc2l6qots-0{
            list-style-type:none
        }
        ol.lst-kix_v29f48mqxp4f-6.start{
            counter-reset:lst-ctn-kix_v29f48mqxp4f-6 0
        }
        ol.lst-kix_r9kzn2vfofxo-2{
            list-style-type:none
        }
        li.li-bullet-0:before{
            margin-left:-18pt;
            white-space:nowrap;
            display:inline-block;
            min-width: 15pt;
            font-weight: 600;
        }
        ol.lst-kix_nrhoe0tgzbb1-8.start{
            counter-reset:lst-ctn-kix_nrhoe0tgzbb1-8 0
        }
        .lst-kix_nrhoe0tgzbb1-3>li{
            counter-increment:lst-ctn-kix_nrhoe0tgzbb1-3
        }
        ul.lst-kix_ti48pfw4iug1-7{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-8{
            list-style-type:none
        }
        .lst-kix_dq7spvfr6oxu-2>li{
            counter-increment:lst-ctn-kix_dq7spvfr6oxu-2
        }
        ul.lst-kix_ti48pfw4iug1-3{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-4{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-5{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-6{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-0{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-1{
            list-style-type:none
        }
        ul.lst-kix_ti48pfw4iug1-2{
            list-style-type:none
        }
        ol{
            margin:0;
            padding:0
        }
        table td,table th{
            padding:0
        }
        .c36{
            border-right-style:solid;
            padding-top:0pt;
            border-top-width:0pt;
            border-right-width:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.4482758620689655;
            border-left-width:0pt;
            border-top-style:solid;
            background-color:transparent;
            margin-left:36pt;
            border-left-style:solid;
            border-bottom-width:0pt;
            border-bottom-style:solid;
            orphans:2;
            widows:2;
            text-align:left;
            padding-right:0pt
        }
        .c46{
            border-right-style:solid;
            padding-top:0pt;
            border-top-width:0pt;
            border-right-width:0pt;
            padding-bottom:0pt;
            line-height:1.4482758620689655;
            border-left-width:0pt;
            border-top-style:solid;
            background-color:transparent;
            margin-left:72pt;
            border-left-style:solid;
            border-bottom-width:0pt;
            border-bottom-style:solid;
            orphans:2;
            widows:2;
            text-align:left;
            padding-right:0pt
        }
        .c18{
            border-right-style:solid;
            padding-top:0pt;
            border-top-width:0pt;
            border-right-width:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.4482758620689655;
            border-top-style:solid;
            background-color:transparent;
            margin-left:84pt;
            border-bottom-width:0pt;
            border-bottom-style:solid;
            orphans:2;
            widows:2;
            text-align:left;
            padding-right:0pt
        }
        .c18.li-bullet-0:before{
            margin-right: 10px;
        }
        .c10.c29.c45{
            margin-top: 15pt;
            display: block;
        }
        .c19{
            border-right-style:solid;
            padding-top:0pt;
            border-top-width:0pt;
            border-right-width:0pt;
            padding-bottom:0pt;
            line-height:1.4482758620689655;
            border-top-style:solid;
            background-color:transparent;
            margin-left:72pt;
            border-bottom-width:0pt;
            border-bottom-style:solid;
            orphans:2;
            widows:2;
            text-align:left;
            padding-right:0pt;
            height:11pt
        }
        .c8 .c1, .c8 .c0{
            padding-left: 0;
        }   
        .pl-0{
        padding-left: 0;
        }
        .c13{
            -webkit-text-decoration-skip:none;
            color:#000000de;
            font-weight:700;
            text-decoration:underline;
            vertical-align:baseline;
            text-decoration-skip-ink:none;
            font-size:11pt;
            font-family:"Arial";
            font-style:normal
        }
        .c17{
            margin-left:36pt;
            padding-top:12pt;
            padding-left:0pt;
            padding-bottom:6pt;
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c3{
            margin-left:65pt;
            padding-top:0pt;
            padding-left:0pt;
            padding-bottom:4pt;
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c7{
            margin-left:72pt;
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left;
            height:11pt
        }
        .imgtb-m{
            margin-top: 15px !important;
            margin-bottom: 15px !important;
        }
        .c25{
            margin-left:216pt;
            padding-top:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c22{
            margin-left:144pt;
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left;
            height:11pt
        }
        .c8{
            margin-left:99pt;
            padding-top:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c6{
            margin-left:180pt;
            padding-top:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c8.li-bullet-0:before{
           margin-right: 10px;
        }
        .c5{
            margin-left:130pt;
            padding-top:0pt;
            padding-left:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c33{
            color:#173660;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:20pt;
            font-family:"Arial";
            font-style:normal
        }
        .c16{
            color:#173660;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:19pt;
            font-family:"Arial";
            font-style:normal
        }
        .c12{
            color: #173660;
            font-weight: 300;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 15pt;
            font-family:"Arial";
            font-style:normal
        }
        .c39{
            padding-top:20pt;
            padding-bottom:6pt;
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c4{
            color:#000000de;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:12pt;
            font-family:"Arial";
            font-style:italic
        }

        .c28{
            margin-left:144pt;
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c1{
            color:#000000de;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:12pt;
            font-family:"Arial";
            font-style:normal;
            padding-left: 10px;
        }
        .c51{
            margin-left:36pt;
            padding-top:0pt;
            padding-bottom:11.1pt;
            line-height:1.0041666666666667;
            orphans:2;
            widows:2;
            text-align:justify
        }
        .c26{
            -webkit-text-decoration-skip:none;
            color:#000000de;
            text-decoration:underline;
            vertical-align:baseline;
            text-decoration-skip-ink:none;
            font-family:"Arial";
            font-style:normal
        }
        .c2{
            color:#000000de;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:13pt;
            font-family:"Arial";
            font-style:normal
        }
        .c11{
            margin-left:108pt;
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c34{
            margin-left:72pt;
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c37{
            color:#000000de;
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-family:"Arial";
            font-style:normal
        }
        .c20{
            font-weight:400;
            text-decoration:none;
            vertical-align:baseline;
            font-size:13pt;
            font-family:"Arial";
            font-style:normal
        }
        .c38{
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.15;
            orphans:2;
            widows:2;
            text-align:left
        }
        .c52{
            text-decoration:none;
            vertical-align:baseline;
            font-size:14pt;
            font-family:"Arial";
            font-style:normal
        }
        .c14{
            text-decoration-skip-ink:none;
            font-size:12pt;
            -webkit-text-decoration-skip:none;
            color:#1155cc;
            text-decoration:underline;
                padding-left: 10px;
        }
        .c53{
            color:#000000de;
            text-decoration:none;
            vertical-align:baseline;
            font-family:"Arial";
            font-style:normal
        }
        .c45{
            text-decoration:none;
            vertical-align:baseline;
            font-size:11pt;
            font-family:"Arial";
            font-style:normal
        }
        .c40{
            padding-top:0pt;
            padding-bottom:0pt;
            line-height:1.0;
            text-align:left
        }
        .c35{
            background-color:transparent;
            max-width:468pt;
            padding:72pt 72pt 72pt 72pt
        }
        .c21{
            color:inherit;
            text-decoration:inherit
        }
        .c9{
            padding:0;
            margin:0
        }
        .c0{
            font-size:12pt;
            font-weight:700;
            padding-left: 10px;
        }
        .c6 .c1 {
            padding-left: 2px;
        }
        .c8 .c2 {
            padding-left: 10px;
            }
        .c26.c0 {
            padding-left: 8pt;
        }
        .c47{
            border:1px solid black;
            margin:5px
        }
        .c49{
            margin-left:216pt
        }
        .c50{
            text-indent:36pt
        }
        .c23{
            font-style:italic
        }
        .c48{
            font-weight:400
        }
        .c32{
            font-size:12pt
        }
        .c42{
            margin-left:180pt
        }
        .c41{
            background-color:#efefef
        }
        .c10{
            color:#14171a
        }
        .cc38{
            padding-left: 60pt;
        }
        .c29{
            font-weight:700
        }
        .c44{
            font-size:16pt
        }
        .c31{
            height:11pt
        }
        .c30{
            color:#ff0000
        }
        .c54{
            font-size:15pt
        }
        .c24{
            font-size:15pt
        }
        .c15{
            font-size:12pt;    
                padding-left: 6px;
        }
        .c43{
            padding-left:0pt
        }
        .c27{
            color:#434343
        }
        .pagetitle{
            padding: 30px 0 !important;
            font-weight: bold;
                font-size: 14pt;
                text-align: center;
                    color: #1c9217;
            border-bottom: 1px solid #ececec;}
        .title{
            padding-top:0pt;
            color:#000000de;
            font-size:26pt;
            padding-bottom:3pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        .subtitle{
            padding-top:0pt;
            color:#666666;
            font-size:15pt;
            padding-bottom:16pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        li{
            color:#000000de;
            font-size:11pt;
            font-family:"Arial"
        }
        p{
            margin:0;
            color:#000000de;
            font-size:11pt;
            font-family:"Arial"
        }
        h1{
            padding-top:20pt;
            color:#000000de;
            font-size:20pt;
            padding-bottom:6pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        h2{
            padding-top:18pt;
            color:#000000de;
            font-size:16pt;
            padding-bottom:6pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        h3{
            padding-top:16pt;
            color:#434343;
            font-size:14pt;
            padding-bottom:4pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        h4{
            padding-top:14pt;
            color:#666666;
            font-size:12pt;
            padding-bottom:4pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        h5{
            padding-top:12pt;
            color:#666666;
            font-size:11pt;
            padding-bottom:4pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            orphans:2;
            widows:2;
            text-align:left
        }
        h6{
            padding-top:12pt;
            color:#666666;
            font-size:11pt;
            padding-bottom:4pt;
            font-family:"Arial";
            line-height:1.15;
            page-break-after:avoid;
            font-style:italic;
            orphans:2;
            widows:2;
            text-align:left
        }
        .crlgm h3 {
            color: #434343 !important;
        /*    font-weight:bold !important;*/
        }
        .crlgm h3 {
            padding: 0px 5px 0 5px !important ;
            border-bottom: 0px !important
        }
        .c8 span{
            font-size:13pt;
        }

        .ps_6{
            padding-left: 6px;
        }
        .ps-0{
            padding-left:0;
        }
        .ps_10{
            padding-left:10px;
        }
        .crlgm h3 {
            color: #173660 !important;
        }
        .sub_heading{
            color: #173660;
            font-weight: 300;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 15pt;
            font-family: "Arial";
            font-style: normal;
        }
        .sub_heading-color{
            color: #173660;
            font-size:20pt;
        }
        li.li-bullet-0:before {
            margin-left: -23pt;
        }

        .c11 .c23.c15{
            font-size: 11pt;
        }
        .c9 .c18 span{
            font-size: 13pt;
        }
        /* .c50.c51 span{
            font-size: 18pt;
        } */

         </style>
         <style>

        @media (max-width:450px){
            .banner-text-inner, .header-inner, .main-section-inner, .search-div-inner {
            padding: 0 0px;
        }
            .pagetitle {
                text-align: left;
            padding: 10px !important;
        }
        .c3 {
            margin-left: 35pt;
        }
        .c17 {
            margin-left: 25pt;

        }
        .c33 {
            font-size: 18pt;
            }
        .c8 {
            margin-left: 50pt;
            font-size:13pt;
        }


        .cc38 {
            padding-left: 30pt;
            display: block;
        }
        .c5 {
            margin-left: 65pt;
            }
            .c6 {
            margin-left: 75pt;
        }
        .c25 {
            margin-left: 85pt;
            }
            .c50 {
            text-indent: 0;
        }
        .c42 {
            margin-left: 65pt;
        }
        .c28 {
            margin-left: 60pt;
            }
            .c11 {
            margin-left: 45pt;
        }
        

        .c8 span {
            font-size: 11pt;
        }
        .c25 span{
            font-size: 11pt;
        }
        .c1 {
            font-size: 10pt;
        }
        .c14 ,.c15{
            font-size: 11pt;
        }
        .c4 {
            font-size: 11pt;
        }
        .c15 {
            font-size: 11pt;
        }
        .c2{
            font-size: 12pt;
        }




        /* respnsive */

        .crlgm h3 {
            color: #434343 !important;
        /*    font-weight:bold !important;*/
        }
        .crlgm h3 {
            padding: 0px 5px 0 5px !important ;
            border-bottom: 0px !important
        }
        .c8 span{
            font-size:13pt;
        }

        .ps_6{
            padding-left: 6px;
        }
        .ps-0{
            padding-left:0;
        }
        .ps_10{
            padding-left:10px;
        }
        .crlgm h3 {
            color: #173660 !important;
        }
        .sub_heading{
            color: #173660;
            font-weight: 300;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 15pt;
            font-family: "Arial";
            font-style: normal;
        }
        .sub_heading-color{
            color: #173660;
            font-size:20pt;
        }
        li.li-bullet-0:before {
            margin-left: -23pt;
        }

        .c11 .c23.c15{
            font-size: 11pt;
        }
        .c9 .c18 span{
            font-size: 13pt;
        }
        .note-title{
            font-size:12pt !important;
        }

        }

        .c1 {   
            font-size: 11pt;   
        }
        .c8 span {   
            padding: 0;
        }
        .note-title{
            font-size:12pt !important;
        }

        .sideTabicon svg{
           fill: #888888b8;
            background: #fff;
            padding: 3px;
            border: 1px solid #a9a9a9;
        }
        .sideTabicon{
            position: fixed;
            right: 11%;
            cursor: pointer;
            top: 70px;
            z-index: 9;
        }
        /* The side navigation menu */
        .Helpsidenav {
            height: calc(100vh - 80px);
            width: 0%;
            max-width: 100%;
            position: fixed;
            z-index: 1;
             top: 0; 
            left: 0;
            background-color: #f4f4f4;
            overflow-x: hidden;
            padding-top: 5px;
            transition: 0.5s;
            z-index: 9999;
            padding-bottom: 20px;
        }
        .innSideBar{

            padding-left: 20px;
        }

        /* The navigation menu links */
        .Helpsidenav a {
            padding: 3px 0px;
            text-decoration: none;
            font-size: 15px;
            color: #818181;
            display: block;
            transition: 0.3s;
            width: fit-content;
        }
        .Helpsidenav a.active {
            color: #4a8d02;
        }
        /* When you mouse over the navigation links, change their color */
        .Helpsidenav a:hover, .offcanvas a:focus{
            color: #000;
        }

        /* Position and style the close button (top right corner) */
        .Helpsidenav .closebtn {
            font-size: 36px;
            padding: 0;
            line-height: 1;
            margin-left: auto;
            margin-right: 15px;
        }

        /* Style page content - use this if you want to push the page content to the right when you open the side navigation */
        #main {
            transition: margin-left .5s;
            padding: 20px;
        }
        .helpBlock{
            position: relative;
        }
        .Helpsidenav ul {
            list-style-type: none;
            padding-left:15px;
        }
        .sideHeading{
            font-size: 16px;
            color: #818181;
            padding-top: 0;
            text-transform: uppercase;
        }
        .sideSubHeading{
            color: #000 !important;
            font-size: 16px !important;
            padding-top: 5px !important;
        }
        .Helpsidenav::-webkit-scrollbar {
          width: 5px;
        }

        /* Track */
        .Helpsidenav::-webkit-scrollbar-track {
          background: #f1f1f1; 
        }
         
        /* Handle */
        .Helpsidenav::-webkit-scrollbar-thumb {
          background: #ddd; 
        }

        /* Handle on hover */
        .Helpsidenav .mainSideHeading{
            padding-top: 10px;
                color: #666666;
            font-size: 12pt;
            padding-bottom: 4pt;
            font-family: "Arial";
            line-height: 1.15;
            page-break-after: avoid;
            orphans: 2;
            widows: 2;
            text-align: left;
            padding-left: 5px;
        }
        .Helpsidenav::-webkit-scrollbar-thumb:hover {
          background: #555; 
        }
        .sideInnHead{
                position: sticky;
            top: 0;
        }
        .main-section-inner {
            margin-top: 0px !important
        }.helpBlock{
            margin-top: 50px;
        }
        .bread_crumb {
            margin: 5px 0 15px;
        }
        .pr0{
            padding-right: 0px;
        }
        .overlay{
            background: rgb(0 0 0 / 65%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            height: 100%;
            width: 100%;
            z-index: 9999;
            top: 0;
            left: 0;
        }
        /* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
        @media screen and (max-height: 450px) {
            .Helpsidenav {padding-top: 15px;}
            .Helpsidenav a {font-size: 18px;}

        }
        @media screen and (min-width: 992px) {
            .overlay {
                display: none !important;
        }
            .Helpsidenav {
        /*        width: 100%;*/
                position: relative;
            }
            .sideInnHead {
        /*        display: none;*/
            }
            .innSideBar {
            padding: 15px;
        }
        .sideTabicon {
        /*    display: none;*/
           right: auto;
            position: relative;
            top: 41px;
            left: 0px;
        }
        .theiaStickySidebar{
        /*        transform: translateY(0px) !important;*/
        }

        }
        @media screen and (max-width:991.98px) {
        /*       .sideTabicon {
            position: fixed;
            left: 15px;
            top: 70px;
        }*/
        .Helpsidenav {
            height: calc(100vh - 0px);
            }
            .match_list_items {
            margin: 0px 0 0 !important;
        }

        }
        .InnerTopSearch svg{
            width: 15px;
        }
button#searchBtn {
    border: 0;
    background-color: #459208;
    color: #fff;
    padding: 7px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: absolute;
    right: 0;
    border-radius: 5px;
}
        .InnerTopSearch input{
                width: 100%;
    height: 41px;
    background-color: #f4f4f4;
    border-radius: 5px;
    border: 1px solid #ccc;
    padding: 10px;
        }
.searchRow{
    display: flex;
    align-items: center;
    width: 60%;
    position: relative;
}
.InnerTopSearch {
    margin-bottom: 15px;
    margin-left: -5px;
}
</style>

<input type="hidden" value="" id="pppage">
<input type="hidden" value="" id="pptype">
<input type="hidden" value="" id="sstype">
<input type="hidden" value="<?php echo isset($lat_lon)?$lat_lon:'';?>" id="center_lat_lon">

<div class="helpBlock">

<div class="overlay" style="display:none"></div>
<div class="container">
    <span onclick="openNav()" class="sideTabicon">
        <svg width="30px" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path d="M464 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zm-6 400H54a6 6 0 0 1-6-6V86a6 6 0 0 1 6-6h404a6 6 0 0 1 6 6v340a6 6 0 0 1-6 6zm-42-92v24c0 6.627-5.373 12-12 12H204c-6.627 0-12-5.373-12-12v-24c0-6.627 5.373-12 12-12h200c6.627 0 12 5.373 12 12zm0-96v24c0 6.627-5.373 12-12 12H204c-6.627 0-12-5.373-12-12v-24c0-6.627 5.373-12 12-12h200c6.627 0 12 5.373 12 12zm0-96v24c0 6.627-5.373 12-12 12H204c-6.627 0-12-5.373-12-12v-24c0-6.627 5.373-12 12-12h200c6.627 0 12 5.373 12 12zm-252 12c0 19.882-16.118 36-36 36s-36-16.118-36-36 16.118-36 36-36 36 16.118 36 36zm0 96c0 19.882-16.118 36-36 36s-36-16.118-36-36 16.118-36 36-36 36 16.118 36 36zm0 96c0 19.882-16.118 36-36 36s-36-16.118-36-36 16.118-36 36-36 36 16.118 36 36z"/>
        </svg>
    </span>

    <div class="bread_crumb">
        <ul>
            <li><a href="<?= base_url(); ?>"><?= lang('App.home'); ?></a></li>
            <li>/</li>
            <li><?= lang('App.help'); ?></li>
        </ul>
    </div>
</div>
<div class="container">
        <div class="row">
        <div class="col-md-3 pr0">
    <div class="sidebarView">

        <div id="mySidenav" class="Helpsidenav">
            <div class="innSideBar">
                <div class="sideInnHead">
                    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                </div>

                <h2 class="sideHeading">OutLine</h2>
                <h3 class="sideSubHeading">Using Canchita</h3>

                <a href="#league-organizers" class="mainSideHeading">For Clubs and League Organizers</a>
                <ul>
                    <li><a href="#creating-new-league">Creating a New League</a></li>
                    <li><a href="#league-settings">League Settings</a></li>
                    <li><a href="#competition-type">Competition Types</a></li>                   
                    <li><a href="#join-my-league">Invite Teams to Join My League</a></li>
                    <li><a href="#accept-join-my-league">Accept Teams Requesting to Join My League</a></li>
                    <li><a href="#removing-teams-league">Removing Teams from My League</a></li>
                    <li><a href="#referees-join-my-league">Invite Referees to Join My League</a></li>
                    <li><a href="#set-up-locations">Set up Locations (Soccer Fields)</a></li>
                    <li><a href="#groups-management">Groups management (For Groups competition systems)</a></li>
                    <li><a href="#groups-management-alerts">Alerts</a></li>
                    <li><a href="#schedule-management">Schedule management</a></li>
                    <li><a href="#entering-game-stats">Entering game stats</a></li>
                    <li><a href="#stats">Stats</a></li>
                </ul>

                <a href="#for-teams-captains" class="mainSideHeading">For Teams and Captains</a>
                <ul>
                    <li><a href="#creating-new-team">Creating a New Team</a></li>
                    <li><a href="#team-settings">Team settings</a></li>
                    <li><a href="#invite-join-my-team">Invite Players to Join My Team</a></li>
                    <li><a href="#accept-invite-join-my-team">Accept Players Requesting to Join My Team</a></li>
                    <li><a href="#removing-players-my-team">Removing Players from My Team</a></li>
                    <li><a href="#players-alerts">Alerts</a></li>
                    <li><a href="#players-schedule">Schedule</a></li>
                </ul>

                <a href="#for-players" class="mainSideHeading">For Players</a>
                <ul>
                    <li><a href="#players-request-team-join">Request a Team to Join</a></li>
                    <li><a href="#accept-players-request-team-join">Accept an Invitation from a Team to Join</a></li>
                </ul>

                <a href="#referees-followers-others" class="mainSideHeading">For Referees, Followers and Others</a>
                <ul>
                    <li><a href="#accept-invitation-Referee">Accept an Invitation to Join a League as a Referee</a></li>
                    <li><a href="#follow-team-league">Follow a Team or League</a></li>
                </ul>

                <a href="#managing-your-account" class="sideSubHeading">Managing Your Account</a>
                <ul>
                    <li><a href="#signup">Sign Up</a></li>
                    <li>
                        <ul>
                            <li><a href="#signup-password">Password</a></li>
                            <li><a href="#verify-your-account">Verify your Account</a></li>
                        </ul>
                    </li>
                    <li><a href="#signin">Sign In</a></li>
                    <li>
                        <ul>
                            <li><a href="#reset-your-password">Reset your Password</a></li>
                        </ul>
                    </li>
                    <li><a href="#your-profile">Profile</a></li>
                </ul>

                <a class="sideSubHeading" href="#safety-and-security">Safety and Security</a>
                <ul>
                    <li><a href="#security">Security</a></li>
                    <li><a href="#password-strength">Password strength</a></li>
                    <li><a href="#privacy-policy">Privacy Policy</a></li>
                </ul>

            </div>
        </div>

    </div>
</div>
<div class="col-md-9">

        <!-- top search -->
        <div class="InnerTopSearch">
           
        </div>
        <ul class="listing match_list_items" id="g_search_record">
                    <div class="main-section" id="notification_main_dv">
                                    <div class="main-section-inner">
                                        <div class="crlgmmain">
                                        <div class="crlgm">
                                        <h4 class="pagetitle"><?= lang('App.help'); ?></h4>
                                        <div class="trmstextb">
                                        <h1 class="c39" id="h.clkctk9gs6ik"><span class="c16">Using Canchita</span></h1>
                            <ul class="c9 lst-kix_7xse17vtytr0-0 start">
                               <li class="c17 li-bullet-0">
                                  <h2 id="league-organizers" style="display:inline"><span class="c33">For Clubs and League Organizers</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="creating-new-league" style="display:inline"><span class="c12">Creating a New League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c15">On your </span><span class=""><span class="">Create a League</span></span><span class="c15">&nbsp;form, You&rsquo;ll be able to create a new League and </span><span class=""><span class="c21" >Invite Teams to Join your League</span></span><span class="c15">&nbsp;or </span><span class=""><span class="c21" >Accept Teams requesting to Join your League</span></span><span class="c1">.</span></li>
                               <li class="c8 li-bullet-0"><span class="c15">Items required that can be editable later in </span><span class=""><span class="c21">League Settings</span></span><span class="c1">:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_r9kzn2vfofxo-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">&nbsp;Address, League Name, Game Type</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="league-settings" style="display:inline"><span class="c12">League Settings </span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c15">There is a 3 Steps form to complete setting up your League during the </span><span class=""><span class="c21">Creating a New League</span></span><span class="c1">&nbsp;process.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1 ps_6">Once League is created:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to your Settings tab. Key items:</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-4 start">
                               <li class="c6 li-bullet-0" id="competition-type"><span class="c14"><a class="c21">Competition Type</a></span><span class="c1">: </span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-5 start">
                               <li class="c25 li-bullet-0"><span class="c14"><a class="c21 c1" href="https://en.wikipedia.org/wiki/Round-robin_tournament">Round Robin</a></span><span class="c15">&nbsp;+ </span><span class="c1 c41">Playoffs(Optional)</span></li>
                               <li class="c25 li-bullet-0"><span class="c15 c1">Groups </span><span class="c14"><a class="c21 c1" href="https://en.wikipedia.org/wiki/Round-robin_tournament">Round Robin</a></span><span class="c15">&nbsp;+ </span><span class="c1 c41">Playoffs(Optional)</span></li>
                               <li class="c25 li-bullet-0"><span class="c14"><a class="c21 c1" href="https://en.wikipedia.org/wiki/Single-elimination_tournament">Single Elimination </a></span><span class="c1">(Single Knockout)</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-4">
                               <li class="c6 li-bullet-0"><span class="c1">Points: Configure the points for Wins, Draws and Losses</span></li>
                               <li class="c6 li-bullet-0"><span class="c1">Public League: Allows to be visible in public searches</span></li>
                               <li class="c6 li-bullet-0"><span class="c1">Location: You can add multiple Fields to play the matches.</span></li>
                               <li class="c6 li-bullet-0"><span class="c1">Referees: Invite other Users to participate as Referees.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="h.i9sd5cr6idrs" style="display:inline"><span class="c12">Competition&nbsp;Types</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Competition Type: </span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c14"><a class="c21" href="https://en.wikipedia.org/wiki/Round-robin_tournament">Round Robin</a></span><span class="c15">&nbsp;+ </span><span class="c15 c41">Playoffs(Optional):</span><span class="c1">&nbsp;Each participant plays every other participant in one single group during the initial stage and a second Playoffs stage is available.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15">Groups </span><span class="c14"><a class="c21" href="https://en.wikipedia.org/wiki/Round-robin_tournament">Round Robin</a></span><span class="c15">&nbsp;+ </span><span class="c41 c15">Playoffs(Optional):</span><span class="c1">&nbsp;Same as Round Robin but with multiple Groups during initial stage and second Playoffs stage is available.</span></li>
                               <li class="c5 li-bullet-0"><span class="c14"><a class="c21" href="https://en.wikipedia.org/wiki/Single-elimination_tournament">Single Elimination </a></span><span class="c1">(Single Knockout): Elimination tournament where the loser of each match is immediately eliminated. Each winner will play another in the next round until the final.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="join-my-league" style="display:inline"><span class="c12">Invite Teams to Join My League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_uk3mc2l6qots-0 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click on the Invite Teams! button </span></li>
                               <li class="c8 li-bullet-0"><span class="c1">For Registered Users:</span></li>
                            </ol>
                            <ol class="c9 lst-kix_uk3mc2l6qots-1 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Type the team name in the search box. You can use the distance and location filters to display results.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">On the results, click on the Team Invite button. </span></li>
                            </ol>
                            <ol class="c9 lst-kix_uk3mc2l6qots-0" start="5">
                               <li class="c8 li-bullet-0"><span class="c1">For Non-Registered Users:</span></li>
                            </ol>
                            <ol class="c9 lst-kix_uk3mc2l6qots-1 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Click the Not Registered? Link</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Enter the email address. </span></li>
                               <li class="c5 li-bullet-0"><span class="c15 ps_10">Click Submit. Team captain will receive an invitation to Sign Up </span><span class="c14"><a class="c21" href="<?php echo base_url(); ?>">canchita.club</a></span><span class="c15">,</span><span class="c1">&nbsp;Create a Team and Join your League.</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="accept-join-my-league" style="display:inline"><span class="c12">Accept Teams Requesting to Join My League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Click on Notifications Icon </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 20.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image2.png')?>" style="width: 20.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click Confirm on the request of the Team to Join your League</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="removing-teams-league" style="display:inline"><span class="c12">Removing Teams from My League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Teams tab</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">On the Action column, click on the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 17.00px; height: 17.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image7.png')?>" style="width: 17.00px; height: 17.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;button to remove a Team from your League. There are 2 scenarios after removing a team:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">When the team already has historical data (completed matches and statistics), the data will remain but the team will be disabled and no longer available to schedule new matches.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">When the team doesn&rsquo;t have historical data, it will be completely removed from the League. The team would be able to Join again.</span></li>
                            </ul>
                            <p class="c38"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="referees-join-my-league" style="display:inline"><span class="c12">Invite Referees to Join My League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your Settings tab / Referees subtab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Type the user name to search</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click the user in the results. </span></li>
                            </ol>
                            <p class="c11"><span class="c4 c1 note-title">Note: The selected user will receive an invitation to join the league as Referee. The status of the invited referee will remain as &ldquo;Inactive&rdquo; until the invitation is accepted, and then will change to &ldquo;Active&rdquo;. The &ldquo;Inactive&rdquo; Referee can be assigned to the new or already scheduled games/matches. In case, the invitation is not accepted or the referee is removed from the league, a new referee can always be assigned. It is possible to add as many referees as required by the league. </span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="set-up-locations" style="display:inline"><span class="c12">Set up Locations (Soccer Fields)</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your Settings tab / Locations subtab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Enter the location name and address in the corresponding text boxes</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click Add button</span></li>
                            </ol>
                            <p class="c11"><span class="c23 c1 note-title">Note: It is possible to add as many Locations as required by the league.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="groups-management" style="display:inline"><span class="c12">Groups management (For Groups competition systems)</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your Calendar/Results tab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">On the Groups tabs section,</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c15 c1">To change a Group name, from a desktop browser, double click the tab name and enter the new name; from a mobile browser, tap the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 17.00px; height: 18.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image8.png')?>" style="width: 17.00px; height: 18.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon and enter the new name.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 c1">To add a new Group click/tap the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 44.00px; height: 43.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image20.png')?>" style="width: 44.00px; height: 43.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon and enter a new name.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 c1">To delete a Group click/tap the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 15.00px; height: 12.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image12.png')?>" style="width: 15.00px; height: 12.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">icon. Only Groups with No Stats (No completed games) will be allowed to be deleted. </span></li>
                               <li class="c5 li-bullet-0"><span class="c15 c1">Teams can be assigned and unassigned in the League page - &gt; Teams tab by checking and unchecking the Group column. Only Teams with No Stats (No completed games) will be allowed to be unassigned from a Group.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="groups-management-alerts" style="display:inline"><span class="c12">Alerts!</span></h3>
                               </li>
                            </ul>
                            <p class="c34"><span class="c29 c30">Alerts!</span><span class="c2">&nbsp;are instant and critical messages from the League Organizer or Team Captains that can be published at the Top of the League or Team page and through email for all or a group of Teams. </span></p>
                            <p class="c34"><span class="c2">E.g.</span></p>
                            <ul class="c9 lst-kix_705f6a4906ti-0 start">
                               <li class="c8 li-bullet-0"><span class="c2">Weather: &ldquo;No match tonight due to rain! It will be postponed&rdquo; </span></li>
                               <li class="c8 li-bullet-0"><span class="c2">Logistics: &ldquo;field 1 is closed for maintenance, the game today will be in field 3!!&rdquo;</span></li>
                            </ul>
                            <p class="c7"><span class="c2"></span></p>
                            <p class="c7"><span class="c2"></span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="5">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League or Team Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Post your Comment section at the bottom of the page</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">From the Comment types combo box, select the </span><span class="c0 c30">Alert! </span><span class="c1 pl-0">Option.</span></li>
                            </ol>
                            <p class="c38 c42"><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 86.00px; height: 97.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image1.png')?>" style="width: 624.00px; height: 736.00px; margin-left: -41.00px; margin-top: -377.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
                            <p class="c11 c31"><span class="c2"></span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="9">
                               <li class="c8 li-bullet-0"><span class="c1">Enter the text in the comment text box</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Select all the teams or group of teams from the different tabs</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Select email and/or league top page as the ways to publish the Alert!</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click Send Notification button</span></li>
                            </ol>
                            <p class="c11 c31"><span class="c1"></span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="schedule-management" style="display:inline"><span class="c12">Schedule management</span></h3>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_pg24kzwnpsb0-0 start">
                               <li class="c8 li-bullet-0"><span class="c2">Schedule a new game</span></li>
                            </ul>
                            <ol class="c9 lst-kix_dq7spvfr6oxu-0 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to Calendar/Results tab</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">At the end of the schedule section, enter the new match information</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Click Submit button</span></li>
                            </ol>
                            <p class="c28"><span class="c4 note-title">Note: In the New Round field, you will be able to select an existing round or a new one to schedule the new match.</span></p>
                            <p class="c22"><span class="c1"></span></p>
                            <p class="c34"><span style="max-width:100%;overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 535.50px; height: 112.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image18.png')?>" style="max-width:100%;width: 535.50px; height: 112.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <p class="c11 c31"><span class="c2"></span></p>
                            <p class="c11 c31"><span class="c2"></span></p>
                            <ul class="c9 lst-kix_99ggf8olabmx-0 start">
                               <li class="c8 li-bullet-0"><span class="c2">Edit an scheduled game </span></li>
                            </ul>
                            <ol class="c9 lst-kix_99ggf8olabmx-1 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to Calendar/Results tab</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">In the schedule section, go to the round and match to edit</span></li>
                               <li class="c5 li-bullet-0"><span class="c1 ps_10">Click the edit button </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 23.00px; height: 18.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image19.png')?>" style="width: 23.00px; height: 18.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Enter the data</span></li>
                               <li class="c5 li-bullet-0"><span class="c1 ps_10">Click save button </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 16.00px; height: 18.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image10.png')?>" style="width: 16.00px; height: 18.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></li>
                            </ol>
                            <p class="c28"><span class="c15 c23 c1 note-title">Note: Once a game is scheduled, all items can be edited before the match is completed: Round, Teams, Date, Hour, Field and Referee.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="entering-game-stats" style="display:inline"><span class="c24">Entering</span><span class="c12">&nbsp;game stats</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to Calendar/Results tab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the schedule section, go to the round and match to enter stats</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Click the match info button </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 15.00px; height: 16.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image14.png')?>" style="width: 15.00px; height: 16.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">to open a pop up screen.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the pop up screen:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">Select the team to enter the match information</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Go to each of the tabs to enter the corresponding information:</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-4 start">
                               <li class="c6 li-bullet-0"><span class="c15 c1">Line up: Click on the</span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 23.37px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image16.png')?>" style="width: 23.37px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c15 c1">&nbsp;icon to select the players in the initial line up.</span></li>
                               <li class="c6 li-bullet-0"><span class="c15 c1">Goals: Click on the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 22.40px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image3.png')?>" style="width: 22.40px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c15 c1">&nbsp;icon to add a new goal to a player. Click on the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 25.00px; height: 14.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image9.png')?>" style="width: 25.00px; height: 14.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">icon to remove a goal from a player.</span></li>
                               <li class="c6 li-bullet-0"><span class="c15 c1">Subs: Click on </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 27.97px; height: 22.38px;"><img alt="" src="<?php echo base_url('assets/new_images/image17.png')?>" style="width: 27.97px; height: 22.38px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c15 c1">icon for a sub IN and click on </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 27.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image5.png')?>" style="width: 27.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">icon for a sub OUT per player.</span></li>
                               <li class="c6 li-bullet-0"><span class="c15 c1">Cards: Click </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 22.40px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image3.png')?>" style="width: 22.40px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c15 c1">icon to add yellow and red cards to a player. Click on </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 25.00px; height: 14.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image9.png')?>" style="width: 25.00px; height: 14.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">icon to remove a yellow or red card from a player. </span></li>
                            </ul>
                            <p class="c38 c42 c31"><span class="c1"></span></p>
                            <p class="c11"><span class="c23 c15 c1 note-title">Note: Once a game is completed the match info will be reflected in overall league stats.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="stats" style="display:inline"><span class="c12">Stats</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to Stats tab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">There are three sections for each stage (Initial and Knockout)</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">Top Scorers: List of Players in ascending order with Goals in overall League.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Top Cards: List of Players with Red and Yellow Cards in overall League.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Positions table: Ranking of Teams according to the # of Points earned in the League. Meanings for the 8 abbreviations in the league positions table:</span></li>
                            </ul>
                            <p class="c22"><span class="c1"></span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-4">
                               <li class="c6 li-bullet-0"><span class="c0 c1">P</span><span class="c1">&nbsp;(Matches played)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">W</span><span class="c1">&nbsp;(Games won)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">D</span><span class="c1">&nbsp;(Games drawn)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">L</span><span class="c1">&nbsp;(Games lost)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">GF</span><span class="c1">&nbsp;(Goals for or scored)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">GA</span><span class="c1">&nbsp;(Goals against or conceded)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">GD</span><span class="c1">&nbsp;(Goal difference)</span></li>
                               <li class="c6 li-bullet-0"><span class="c0 c1">Pts</span><span class="c1">&nbsp;(Number of points)</span></li>
                            </ul>
                            <p class="c22"><span class="c1"></span></p>
                            <p class="c11 c31"><span class="c1"></span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="for-teams-captains" style="display:inline"><span class="c33">For Teams and Captains</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="creating-new-team" style="display:inline"><span class="c12">Creating a New Team</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">In the Top or the bottom of the Page, click on the Create a Team option. </span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the Create a Team screen, enter the required information:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c15 c1">Address: Verify your City, Country. In case geolocation is incorrect, you can change it manually in the </span><span class="c23 c15 c1">Not in City, Country?</span><span class="c1">&nbsp;Option.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Team name: Enter the name to be used by your team. This text is how the team will be searched within the site.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Description: Enter a free text description for the team to be created.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Click Create a Team button.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="team-settings" style="display:inline"><span class="c12">Team settings</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Team page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Settings tab. Below items can be edited:</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c15 c1">Address: Verify your City, Country. In case geolocation is incorrect, you can change it manually in the </span><span class="c23 c15 c1">Not in City, Country?</span><span class="c1">&nbsp;Option.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Team name: Enter the name to be used by your team. This text is how the team will be searched within the site.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 c1">Description: Enter a free text description for the team to be created.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="invite-join-my-team" style="display:inline"><span class="c12">Invite Players to Join My Team</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Team page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click on the Invite a Player! button.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Registered Users</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">Type the username or email of the player.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">From the Search Results click the Invite button of the player so the invitation can be sent.</span></li>
                            </ul>
                            <p class="c28"><span class="c4 note-title">Note: The player will receive the invitation to Join the team and once is accepted, it will become part of the team.</span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="5">
                               <li class="c8 li-bullet-0"><span class="c1">Non-Registered Users</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c1">Click on the Not-Registered? Option</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Enter the email address of the player to be invited.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Click submit button</span></li>
                            </ul>
                            <p class="c28"><span class="c4 c1 note-title">Note: The invitation to register Canchita.club will be sent to the email. The player will need to Sign up and then the invitation to Join the Team will be available. Once it is accepted, it will become part of the team.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="accept-invite-join-my-team" style="display:inline"><span class="c12">Accept Players Requesting to Join My Team</span></h3>
                               </li>
                            </ul>
                            <p class="c34"><span class="c2">Players can search for the Team and send a request to Join.</span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="6">
                               <li class="c8 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Click to the notifications </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 20.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image2.png')?>" style="width: 20.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Find the Request to Join your Team and click the Confirm button. Once accepted, Player will become part of the Team.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">If a Request does not want to be accepted, click the Reject button.</span></li>
                            </ol>
                            <p class="c11"><span class="c23 c15 note-title">Note: In either way, the player will receive a notification of the decision. </span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="removing-players-my-team" style="display:inline"><span class="c12">Removing Players from My Team</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Team page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Players tab</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-3 start">
                               <li class="c5 li-bullet-0"><span class="c15 c1">Click on the </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 15.00px; height: 12.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image12.png')?>" style="width: 15.00px; height: 12.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">icon of the player to be removed.</span></li>
                            </ul>
                            <p class="c28"><span class="c4 note-title">Note: If a player has no stats, then it will be physically removed from the team. If a player has historical stats with the team (goals, cards, etc.), then it will be disabled only and stats will remain.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="players-alerts" style="display:inline"><span class="c12">Alerts!</span></h3>
                               </li>
                            </ul>
                            <p class="c34"><span class="c29 c30">Alerts!</span><span class="c2">&nbsp;are instant and critical messages from the League Organizer or Team Captains that can be published at the Top of the League or Team page and through email for all or a group of Teams. </span></p>
                            <p class="c34"><span class="c2">E.g.</span></p>
                            <ul class="c9 lst-kix_705f6a4906ti-0">
                               <li class="c8 li-bullet-0"><span class="c2">Weather: &ldquo;No match tonight due to rain! It will be postponed&rdquo; </span></li>
                               <li class="c8 li-bullet-0"><span class="c2">Logistics: &ldquo;field 1 is closed for maintenance, the game today will be in field 3!!&rdquo;</span></li>
                            </ul>
                            <p class="c7"><span class="c2"></span></p>
                            <p class="c7"><span class="c2"></span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="4">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your League or Team Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to the Post your Comment section at the bottom of the page</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">From the Comment types combo box, select the </span><span class="c0 c30">Alert! </span><span class="c1">Option.</span></li>
                            </ol>
                            <p class="c38 c42"><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 86.00px; height: 97.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image1.png')?>" style="width: 624.00px; height: 736.00px; margin-left: -41.00px; margin-top: -377.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
                            <p class="c11 c31"><span class="c2"></span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="8">
                               <li class="c8 li-bullet-0"><span class="c1">Enter the text in the comment text box</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Select all the teams or group of teams from the different tabs</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Select email and/or league top page as the ways to publish the Alert!</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Click Send Notification button</span></li>
                            </ol>
                            <p class="c11 c31"><span class="c1"></span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="players-schedule" style="display:inline"><span class="c12">Schedule</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to your Team Page</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Go to Schedule tab</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Find the list of scheduled and completed matches for the team. By default, it will display the info from All Leagues where the Team is participating but It can be filtered by clicking on a specific League in the menu.</span></li>
                            </ol>
                            <ul class="c9 lst-kix_7xse17vtytr0-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="for-players" style="display:inline"><span class="c33">For Players</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="players-request-team-join" style="display:inline"><span class="c12">Request a Team to Join</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_7xse17vtytr0-2 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Go to the Search </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 25.00px; height: 25.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image13.png')?>" style="width: 25.00px; height: 25.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;option</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the textbox, enter the team name </span></li>
                               <li class="c8 li-bullet-0"><span class="c1">If needed, adjust the search filters (distance, geolocation and team)</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Hit enter</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">From the search results, click on the desired team</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the League page, click on the Join Us! Button</span></li>
                            </ol>
                            <p class="c11"><span class="c4 note-title">Note: A request to join notification will be sent to the Team captain. Once accepted, the player will become part of the Team.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="accept-players-request-team-join" style="display:inline"><span class="c12">Accept an Invitation from a Team to Join</span></h3>
                               </li>
                            </ul>
                            <p class="c11"><span class="c26 c48 c15">Registered User</span></p>
                            <ol class="c9 lst-kix_7xse17vtytr0-2" start="8">
                               <li class="c5 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 ps_10 c1">Click to the notifications </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 20.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image2.png')?>" style="width: 20.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Find the Invitation to Join a Team and click the Confirm button. Once accepted, Player will become part of the Team.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 ps_10 c1">If a Request does not want to be accepted, click the </span><span class="c24 c27">Reject</span><span class="c1">&nbsp;button.</span></li>
                            </ol>
                            <p class="c28"><span class="c4 c1 note-title">Note: In either way, the team captain will receive a notification of the decision.</span></p>
                            <p class="c22"><span class="c4"></span></p>
                            <p class="c11"><span class="c26 c15 c48">Non-Registered User</span></p>
                            <p class="c11 c31"><span class="c1"></span></p>
                            <ol class="c9 lst-kix_941afp6thb13-2 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">From the invitation email, click Sign Up and follow steps until completion.</span></li>
                               <li class="c5 li-bullet-0"><span class="c15 ps_10 c1">Once Signed in, click to the notifications </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 20.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image2.png')?>" style="width: 20.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon.</span></li>
                            </ol>
                            <ol class="c9 lst-kix_941afp6thb13-3 start" start="3">
                               <li class="c5 li-bullet-0"><span class="c1">Find the Invitation to Join a Team and click the Confirm button. Once accepted, Player will become part of the Team.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">If a Request does not want to be accepted, click the Reject button.</span></li>
                            </ol>
                            <p class="c28"><span class="c23 c15 c1 note-title">Note: In either way, the team captain will receive a notification of the decision.</span></p>
                            <p class="c28"><span class="c23 c15 c1 note-title">Note: The invitation to register Canchita.club will be sent to the email. The player will need to Sign up and then the invitation to Join the Team will be available. Once it is accepted, it will become part of the team.</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="referees-followers-others" style="display:inline"><span class="c33">For Referees, Followers and Others</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_7xse17vtytr0-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="accept-invitation-Referee" style="display:inline"><span class="c12">Accept an Invitation to Join a League as a Referee</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_v29f48mqxp4f-0 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign in</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Click to the notifications </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 20.00px; height: 20.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image2.png')?>" style="width: 20.00px; height: 20.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;icon.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Find the Invitation to Join a League as Referee and click the Confirm button. Once accepted, the Referee will become part of the League.</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">If a Request does not want to be accepted, click the Reject button.</span></li>
                            </ol>
                            <p class="c11"><span class="c4">Note1: In either way, the League organizer will receive a notification of the decision.</span></p>
                            <p class="c11"><span class="c4">Note2: Referees have the ability to enter the statistics and complete their assigned matches. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
                            <ul class="c9 lst-kix_7xse17vtytr0-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="follow-team-league" style="display:inline"><span class="c12">Follow a Team or League</span></h3>
                               </li>
                            </ul>
                            <ol class="c9 lst-kix_nrhoe0tgzbb1-0 start" start="1">
                               <li class="c8 li-bullet-0"><span class="c1">Sign In</span></li>
                               <li class="c8 li-bullet-0"><span class="c15 ps-0">Go to the Search </span><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 25.00px; height: 25.00px;"><img alt="" src="<?php echo base_url('assets/new_images/image13.png')?>" style="width: 25.00px; height: 25.00px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span><span class="c1">&nbsp;option</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the textbox, enter the team or league name </span></li>
                               <li class="c8 li-bullet-0"><span class="c1">If needed, adjust the search filters (distance, geolocation and team)</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">Hit enter</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">From the search results, click on the desired team or league</span></li>
                               <li class="c8 li-bullet-0"><span class="c1">In the League or Team page, click on the Follow Us! Button</span></li>
                            </ol>
                            <p class="c11"><span class="c23 c15">Note: A notification will be sent to the Team captain or League Organizer. You can decide to unfollow at any time by following the same steps and clicking the unfollow button..</span></p>
                            <h1 class="c39" id="managing-your-account"><span class="c16">Managing Your Account</span></h1>
                            <ul class="c9 lst-kix_32cudkqai1np-0 start">
                               <li class="c17 li-bullet-0">
                                  <h2 id="signup" style="display:inline"><span class="c33">Sign Up</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="signup-password" style="display:inline"><span class="c12">Password</span></h3>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-2 start">
                               <li class="c8 li-bullet-0"><span class="c2">Secure Password minimum requirements: </span></li>
                            </ul>
                            <ol class="c9 lst-kix_32cudkqai1np-3 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c2 c1">At least 8 characters</span></li>
                               <li class="c5 li-bullet-0"><span class="c2 c1">At least 1 lower case character</span></li>
                               <li class="c5 li-bullet-0"><span class="c2 c1">At least 1 upper case character</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">At least 1 digit</span></li>
                            </ol>
                            <ul class="c9 lst-kix_32cudkqai1np-1">
                               <li class="c3 li-bullet-0">
                                  <h3 id="verify-your-account" style="display:inline"><span class="c12">Verify your Account</span></h3>
                               </li>
                            </ul>
                            <p class="c38"><span class="cc38">Process to Verify your Account during Sign Up</span></p>
                            <ul class="c9 lst-kix_32cudkqai1np-2">
                               <li class="c8 li-bullet-0"><span class="c26 c0">Mobile app</span></li>
                            </ul>
                            <ol class="c9 lst-kix_32cudkqai1np-3 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">An email is sent with an OTP code to the registered address.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">OTP code needs to be entered on screen to complete registration.</span></li>
                            </ol>
                            <p class="c28 imgtb-m"><span style="max-width:100%;overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 386.00px; height: 140.11px;"><img alt="" src="<?php echo base_url('assets/new_images/image4.png')?>" style="max-width:100%;width: 386.00px; height: 140.11px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <ol class="c9 lst-kix_32cudkqai1np-3" start="3">
                               <li class="c5 li-bullet-0"><span class="c1">Didn&#39;t receive code?</span></li>
                            </ol>
                            <ul class="c9 lst-kix_32cudkqai1np-4 start">
                               <li class="c6 li-bullet-0"><span class="c1">Tap on the &ldquo;Didn&rsquo;t receive code?&rdquo; option to resend.</span></li>
                            </ul>
                            <p class="c38 c42 imgtb-m"><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 335.00px; height: 46.72px;max-width:100%;"><img alt="" src="<?php echo base_url('assets/new_images/image15.png')?>" style="max-width:100%;width: 335.00px; height: 46.72px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <ul class="c9 lst-kix_32cudkqai1np-2">
                               <li class="c8 li-bullet-0"><span class="c26 c0">Web</span></li>
                            </ul>
                            <ol class="c9 lst-kix_32cudkqai1np-3 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">An email is sent with a Link to verify your account</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Click on the Link to complete the registration.</span></li>
                            </ol>
                            <ul class="c9 lst-kix_32cudkqai1np-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="signin" style="display:inline"><span class="c33">Sign In</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-1 start">
                               <li class="c3 li-bullet-0">
                                  <h3 id="reset-your-password" style="display:inline"><span class="c12">Reset your Password</span></h3>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-2 start">
                               <li class="c8 li-bullet-0"><span class="c26 c0">Mobile app</span></li>
                            </ul>
                            <ol class="c9 lst-kix_32cudkqai1np-3 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Enter your address to send a verification email.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">An email is sent with an OTP code to the registered address.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">OTP code needs to be entered on screen to complete password reset.</span></li>
                            </ol>
                            <p class="c28 imgtb-m"><span style="max-width:100%;overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 386.00px; height: 140.11px;"><img alt="" src="<?php echo base_url('assets/new_images/image4.png')?>" style="max-width:100%;width: 386.00px; height: 140.11px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <ol class="c9 lst-kix_32cudkqai1np-3" start="4">
                               <li class="c5 li-bullet-0"><span class="c1">After OTP code is verified, enter a new password two times to confirm.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Password has been changed!</span></li>
                            </ol>
                            <p class="c22"><span class="c1"></span></p>
                            <p class="c11 c31"><span class="c1"></span></p>
                            <ul class="c9 lst-kix_32cudkqai1np-2">
                               <li class="c8 li-bullet-0"><span class="c0 c26">Web</span></li>
                            </ul>
                            <ol class="c9 lst-kix_32cudkqai1np-3 start" start="1">
                               <li class="c5 li-bullet-0"><span class="c1">Enter your address to send a verification email.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">An email is sent with a Link to reset your password</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Click on the Link to complete the password reset.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Enter a new password two times to confirm.</span></li>
                               <li class="c5 li-bullet-0"><span class="c1">Password has been changed!</span></li>
                            </ol>
                            <ul class="c9 lst-kix_32cudkqai1np-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="your-profile" style="display:inline"><span class="c33">Profile</span></h2>
                               </li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-1 start">
                               <li class="c34 c43 li-bullet-0"><span class="c13 sub_heading">Mobile app</span></li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-2 start">
                               <li class="c8 li-bullet-0"><span class="c1">To update your profile, go to the user Menu, and select the </span><span class="c23 c1">View Profile</span><span class="c2 c1">&nbsp;Option.</span></li>
                            </ul>
                            <p class="c11 c50 imgtb-m"><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 326.50px; height: 145.53px;max-width:100%;"><img alt="" src="<?php echo base_url('assets/new_images/image6.png')?>" style="width: 326.50px; height: 145.53px; margin-left: 0.00px; max-width:100%;margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <ul class="c9 lst-kix_32cudkqai1np-2">
                               <li class="c8 li-bullet-0"><span class="c1">On the Update Profile screen, you will be able to edit information such as </span><span class="c23 c1">Photo, Name, Gender, Date of Birth, Language and Location</span><span class="c2">.</span></li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-1">
                               <li class="c34 c43 li-bullet-0"><span class="c13 sub_heading">Web</span></li>
                            </ul>
                            <ul class="c9 lst-kix_32cudkqai1np-2 start">
                               <li class="c8 li-bullet-0"><span class="c1">To update your profile, go to the user Menu, and select the </span><span class="c23">Profile</span><span class="c2">&nbsp;Option.</span></li>
                            </ul>
                            <p class="c11 c50 imgtb-m"><span style="overflow: hidden; display: inline-block; margin: 0.00px 0.00px; border: 0.00px solid #000000de; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px); width: 172.50px; height: 187.86px;"><img alt="" src="<?php echo base_url('assets/new_images/image11.png')?>" style="width: 172.50px; height: 187.86px; margin-left: 0.00px; margin-top: 0.00px; transform: rotate(0.00rad) translateZ(0px); -webkit-transform: rotate(0.00rad) translateZ(0px);" title=""></span></p>
                            <ul class="c9 lst-kix_32cudkqai1np-2">
                               <li class="c8 li-bullet-0"><span class="c1">On the Update Profile screen, you will be able to edit information such as </span><span class="c23">Photo, Name, Gender, Date of Birth, Language and Location</span><span>.</span></li>
                            </ul>
                            <p class="c38 c31 c49"><span class="c1"></span></p>
                            <p class="c38 c31"><span class="c1"></span></p>
                            <h1 class="c39" id="safety-and-security"><span class="c16">Safety and Security</span></h1>
                            <ul class="c9 lst-kix_ychzmusdpsl6-0 start">
                               <li class="c17 li-bullet-0">
                                  <h2 id="security" style="display:inline"><span class="c33">Security</span></h2>
                               </li>
                            </ul>
                            <p class="c36"><span class="c20 c10">To help keep your account secure, we recommend the following best practices:</span></p>
                            <ul class="c9 lst-kix_ti48pfw4iug1-0 start">
                               <li class="c18 li-bullet-0"><span class="c20 c10 c1">Use a strong password that you don&rsquo;t reuse on other websites.</span></li>
                               <li class="c18 li-bullet-0"><span class="c20 c10 c1">Require email to request a reset password link or code.</span></li>
                               <li class="c18 li-bullet-0"><span class="c20 c10 c1">Be cautious of suspicious links and always make sure you&rsquo;re on canchita.club before you enter your login information.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c20 c1">Never give your username and password out to third parties, especially those promising to make you money, or verify you.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c20 c1">Make sure your computer software, including your browser, is up-to-date with the most recent upgrades and anti-virus software.</span></li>
                            </ul>
                            <p class="c19"><span class="c2"></span></p>
                            <ul class="c9 lst-kix_ychzmusdpsl6-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="password-strength" style="display:inline"><span class="c54 sub_heading-color">Password strength</span></h2>
                               </li>
                            </ul>
                            <p class="c36"><span class="c20 c10">Create a strong and unique password for your Canchita account. You should also create an equally strong and unique password for the email address associated with your Canchita account.</span></p>
                            <p class="c36"><span class="c10 c29 c45">Do&rsquo;s:</span></p>
                            <ul class="c9 lst-kix_5cosbrhxydzs-0 start">
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do</span><span class="c20 c10 c1">&nbsp;create a password at least 8 characters long. Longer is better.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do</span><span class="c20 c10 c1">&nbsp;use a mix of uppercase, lowercase and numbers.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do</span><span class="c20 c10 c1">&nbsp;use a different password for each website you visit.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do</span><span class="c20 c10 c1">&nbsp;keep your password in a safe place. Consider using password management software to store all of your login information securely.</span></li>
                            </ul>
                            <p class="c36"><span class="c45 c10 c29">Don&rsquo;ts:</span></p>
                            <ul class="c9 lst-kix_mnqik6kmrd0v-0 start">
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do not</span><span class="c20 c10 c1">&nbsp;use personal information in your password such as phone numbers, birthdays, etc.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do not</span><span class="c20 c10 c1">&nbsp;use common dictionary words such as &ldquo;password&rdquo;, &ldquo;iloveyou&rdquo;, etc.</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do not</span><span class="c20 c10 c1">&nbsp;use sequences such as &rdquo;abcd1234&rdquo;, or keyboard sequences like &ldquo;qwerty.&rdquo;</span></li>
                               <li class="c18 li-bullet-0"><span class="c10 c29 c1">Do not</span><span class="c20 c10 c1">&nbsp;reuse passwords across websites. Your Canchita account password should be unique to Canchita.</span></li>
                            </ul>
                            <p class="c43 c46"><span class="c10">Additionally, you can select </span><span class="c10 c29">Sign In -</span><span class="c10">&nbsp;</span><span class="c10 c29">Password reset or Change Password protection</span><span class="c10">&nbsp;in your Canchita account. If you use </span><span class="c10 c29">Sign In -</span><span class="c10">&nbsp;</span><span class="c10 c29">Password reset</span><span class="c10">&nbsp;you will receive an email with an OTP code or Link to verify your account and change your Password to complete the reset. If you use the </span><span class="c10 c29">Change Password</span><span class="c10">&nbsp;option when signed in, </span><span class="c20 c10">you will be prompted to enter a new password.</span></p>
                            <ul class="c9 lst-kix_ychzmusdpsl6-0">
                               <li class="c17 li-bullet-0">
                                  <h2 id="privacy-policy" style="display:inline"><span class="c33">Privacy Policy</span></h2>
                               </li>
                            </ul>
                            <p class="c50 c51"><span class="c32">Please read our </span><span class="c32"><a href="<?php echo base_url('privacy-terms'); ?>">Privacy Policy</a></span><sup><a href="<?php echo base_url('privacy-terms'); ?>" id="cmnt_ref1">[a]</a></sup><span class="c32">. It explains how Canchita uses and discloses information about you.</span></p>
                            <p class="c31 c38"><span class="c1"></span></p>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                </ul>   
            </div>
        </div>
    </div>
</div>

<?= view('includes/footer_js'); ?>

<?= view('includes/loginpopup'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/theia-sticky-sidebar@1.7.0/dist/theia-sticky-sidebar.min.js"></script>
<script>
      $(document).ready(function() {
        $("#searchBtn").click(function() {
          var searchText = $("#searchText").val();
          if (searchText !== "") {
            var results = $("p, a, ul, h3, h2 ,h4, span").filter(function() {
              return $(this).text().indexOf(searchText) !== -1;
            }).css("background-color", "yellow");
            
            if (results.length > 0) {
              var topResult = results.first();
              $("html, body").scrollTop(topResult.offset().top);
            }
          }
        });
      });
    </script>
<script type="text/javascript">
	$(window).scroll(function(){
			if(ajax_search_active == "true"){
				if($(window).scrollTop() + $(window).height() == $(document).height()){
					$(function(){
						setTimeout('resizeequalheight()',250)
					});
					starts = count_current_records_home();
					get_ajax_home_data(starts);
				}
			}
		});
function count_current_records_home(){
	var counter  =	$(".listing > li:visible").length;
	return counter;
}
function calltoloadmore(){
	if(($(window).scrollTop()) ==0 && ($(window).height() <= $(document).height())){
		$(function(){
						setTimeout('resizeequalheight()',250)
			});
					starts = count_current_records_home();
					get_ajax_home_data(starts);
		}
}
$(document).ready(function() {     
	$(".navbar-toggle").on("click",function() { 
    });
});
/* Set the width of the side navigation to 250px */
function openNav() {
    document.getElementById("mySidenav").style.width = "300px";
}
/* Set the width of the side navigation to 250px */
function openNav() {
    document.getElementById("mySidenav").style.width = "300px";
     $(".overlay").fadeToggle();
}
  $(".overlay").click(function () {
        document.getElementById("mySidenav").style.width = "0";
        $(".overlay").fadeOut();
    });
/* Set the width of the side navigation to 0 */
function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    $(".overlay").fadeOut();
}
$('.Helpsidenav a').click(function(e){
  e.preventDefault();
  var target = $($(this).attr('href'));
  if(target.length){
    var scrollTo = target.offset().top;
    $('body, html').animate({scrollTop: scrollTo+'px'}, 800);
  }
});

   $(document).ready(function () {
            var newWindowWidth = $(window).width();
            if (newWindowWidth >= 991) {
                $('.pr0').theiaStickySidebar({
                    additionalMarginTop: 0
                });
            }

      $('.innSideBar a').click(function(){
        $('.innSideBar a').removeClass("active");
        $(this).addClass("active");
    });
});
</script>
