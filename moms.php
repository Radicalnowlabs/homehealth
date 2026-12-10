<?php

$link = mysql_connect('localhost', 'homehealth', 'homehealth#987@456');
if (!$link) {
    die('Not connected : ' . mysql_error());
}

// make foo the current db
$db_selected = mysql_select_db('momsandfacts', $link);
if (!$db_selected) {
    die ('Can\'t use foo : ' . mysql_error());
}else {
	//echo "connnected";
}
$sql = "select ID,post_title from wp_posts where post_title <>'' AND post_type='post'";
$result = mysql_query($sql);
#echo $result;
if (!$result) {
    die('Invalid query: ' . mysql_error());
}
?>

<?php
$data = "";
while($val = mysql_fetch_assoc($result)){
	$data .= $val['post_title']."\n";
}

$file = fopen("posts.docs","w") or die("upable to open/create");
fwrite($file,$data);
fclose($file);

?>
