<?php header('Content-Type: text/html; charset=ISO-8859-1'); 

		$res='';
		foreach($query as $row)
		{
			$res.='<li onclick="s_location(&quot;'.$row->lat.'_'.$row->lng.'gajen___'.$row->cityName.', '.$row->countryName.'&quot;)">'.$row->cityName.', '.$row->countryName.'</li>';
		}
		echo $res;
	?>
