<?php
/*Can you file_get_content as well as Curl. I am using cURL here coz many site does not allow file_get_contents*/

//$homepage = file_get_contents('http://homehealth-techash13.rhcloud.com/newleads.php');
//echo $homepage;	

function get_data($url) {
	$ch = curl_init();
	$timeout = 5;
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
	$data = curl_exec($ch);
	curl_close($ch);
	return $data;
}

$returned_content = get_data('http://homehealth-techash13.rhcloud.com/newleads.php');
echo $returned_content;
/*sending mail to myself*/

$to ="prashant@radicalnow.com";

// subject
$subject = 'Dental leads from nationwide facebook form';

// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: Nationwide Dental Leads<no-reply@tryradical.com>' . "\r\n";
$headers .= 'Cc: ashish.k@radicalnow.com' . "\r\n";
// Mail it

//Do not send mail 19 jun 2015
//mail($to, $subject, $returned_content, $headers);

?>
