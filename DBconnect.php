<?php
$servername="localhost";
$username="root"; //mysql -u root -p
$password="";
$dbname="syedpcbuilders";
$conn= new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error)
{
	die("Connection failed: " . $conn->connect_error);
}
else
{
	//echo "Connection successful";
}
?>