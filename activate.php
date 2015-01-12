<?php 
include 'conexion.php';
mysql_connect($host,$user,$pass);
mysql_select_db($db);

if(isset($_GET['v']))
{
	$carpeta = $_GET['v'];
	$query = mysql_query("SELECT * FROM `register` WHERE carpeta='$carpeta'");
	while($row = mysql_fetch_assoc($query))
	{
		$activation = $row['activation'];
		
	}
}
if ($activation=="FALSE") {
	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);
	$sql = "UPDATE register SET activation = 'TRUE' WHERE carpeta = '$carpeta'"; 
	mysql_query($sql,$con);
	header('location: index.php');
}
else {
	header('location: index.php');
}

?>