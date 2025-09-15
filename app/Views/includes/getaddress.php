<?php
if(!empty($query)){
	header('Content-Type: text/html; charset=ISO-8859-1'); 
	$res='';
	foreach($query as $row){ // echo '<pre>';print_r($row);
		$res.='<li onclick="get_location_address(&quot;'.$row->cityName.', '.$row->countryName.'&quot;),get_location_full_address(&quot;'.$row->cityName.','.$row->stateName.','.$row->countryName.'&quot;)">'.$row->cityName.', '.$row->countryName.'</li>';
	}
	echo $res;
}
?>
