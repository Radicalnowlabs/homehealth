<?php

$link = mysql_connect('localhost', 'homehealth', 'homehealth#987@456');
if (!$link) {
    die('Not connected : ' . mysql_error());
}

// make foo the current db
$db_selected = mysql_select_db('homehealth', $link);
if (!$db_selected) {
    die ('Can\'t use foo : ' . mysql_error());
}else {
	//echo "connnected";
}

$name = $_GET['name'];
$email = $_GET['email'];
$phone = $_GET['mobile'];
$locality = $_GET['locality']."-".$_GET['city'];
$city = $_GET['city'];
$source = $_GET['leadSource'];
$type = $_GET['leadType']."-".$_GET['ref'];
$ref = $_GET['refSite'];
$enquiryType = $_GET['enquiryType'];
$enquirySubType = $_GET['enquirySubType'];
$gclid = $_GET['gclid'];
if(!$ref):
$ref="no ref url";
endif;
//$sql = "INSERT INTO `leads`(`name`, `phone`, `email`, `locality`, `city`) VALUES ('$name','$phone','$email','$locality','$type')";
$sql = "INSERT INTO `leads`(`name`, `phone`, `email`, `locality`, `city`,`type`,`ref`,`source`,`enqtype`,`enqsubtype`,`gclid`) VALUES ('$name','$phone','$email','$locality','$city','$type','$ref','$source','$enquiryType','$enquirySubType','$gclid')";
mysql_query($sql);

/******
*
*Sending a copy of lead to Dr devashish,yathish and ashish
*/
$maildata = "Name -".$name."<br/>Email - ".$email."<br/>Phone -".$phone."<br/>Locality -".$locality."<br/>City -".$city."<br/>Source -".$source."<br/>Type -".$type."<br/>Ref -".$ref."<br/>Enquiry Type -".$enquiryType."<br/>Enquiry Sub Type -".$enquirySubType."br/>Gclid - ".$gclid;

//$to      = 'devashish.tarra@nationwidedocs.org';
$to      = 'ashish@radicalnow.com';
$subject = 'New Lead Home Health';
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: RadicalNow<noreply@radicalnow.com>' . "\r\n";
$headers .= 'Cc: yathish.v@radicalnow.com' . "\r\n";

mail($to, $subject, $maildata, $headers);
?>
