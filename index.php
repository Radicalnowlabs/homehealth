<?php
//connect mysql 

$servername = "localhost";
$username = "homehealth";
$password = 'homehealth#987@456';
//$password = 'pa';

// Create connection
 mysql_connect($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
#echo "Connected successfully";
if(mysql_select_db('homehealth')):
#	echo "db selected";
else:
	echo "db not selected";
endif;


$sql =  "select * from leads order by created_at DESC";
#echo $sql;

$result = mysql_query($sql);
#echo $result;
if (!$result) {
    die('Invalid query: ' . mysql_error());
}
?>

<div style="height:50px;width:100%;margin-top:10px">
<a href="phpxls.php" style="padding:10px;color:#fff;background:rgb(43, 172, 214);text-decoration:none;border-radius:10px;float:right;margin-right:20px;">Download as Xls</a>
</div>

<table border="1">
<tr>
<th>Cretaed Time</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Locality</th>
<th>Lead source</th>
<th>Page</th>
<th>Enq. Type</th>
<th>Enq. Sub Type</th>
<th>Gcl Id</th>
<th>Ref URL</th>
<th>City</th>
</tr>


<?php
while($val = mysql_fetch_assoc($result)){
?>
<tr>
		<td><?php echo $val['created_at']?></td>

                <td><?php echo $val['name']?></td>
                <td><?php echo $val['phone']?></td>
                <td><?php echo $val['email']?></td>
                <td><?php echo $val['locality']?></td>
                <td><?php if($val['source']){ echo $val['source'];}else{echo "-------";}?></td>
                  <td><?php echo $val['type']?></td>
                <td><?php echo $val['enqtype']?></td>
                <td><?php echo $val['enqsubtype']?></td>
                <td><?php echo $val['gclid']?></td>
		 <td><?php echo $val['ref']?></td>
 		<td><?php echo $val['city']?></td>
   </tr>




<?php
}

?>
</table>
