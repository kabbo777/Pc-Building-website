<?php
$servername="localhost";
$username="root"; //mysql -u root -p
$password="";
$dbname="SyedPCbuilders";
$conn= new mysqli($servername,$username,$password);//figure out kore dibe connection hoccche ki na
if($conn->connect_error)
{
	die("Connecttion failed: " . $conn->conenct_error);
}
else
{
	//echo "Connection successful";
	mysqli_select_db($conn,$dbname);
}//echo for printing,die for kono kichu print er por jdi chai ar porer kichu print na hok etai last line hok code er
?>