<?php 
session_start();

if (isset($_SESSION['email'])) {
	
	
include 'conexion.php';

	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);
	$sql="select * from register where email='$_SESSION[email]'"; 
	$datos=mysql_query($sql,$con);
	while ($row=mysql_fetch_array($datos)) {
	      $carpeta=$row['carpeta'];
	      $name=$row['name'];
	      }
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Vogone - <?php echo $name ?></title>
	<script src="//code.jquery.com/jquery-1.10.2.js"></script>
	<style>
	html{
		width: 100%;
		height: 110%;
		background-color: #4A772F;
		overflow-x: hidden;
		overflow-y: hidden;
	}
	<?php 
	session_start();
	
	if (isset($_SESSION['email'])) {
	echo "

	iframe#bar{
		position: absolute;
		width: 100%;
		height: 100%;
		left: 0%;
		top: 0px;
	}";
	}
	else{
		echo "
	iframe#bar{
		position: absolute;
		width: 97%;
		height: 90%;
		left: 3%;
		top: 2%;
	}";
	}
	 ?>
	h1{
		position:absolute;
		z-index: 2;
		top: 13%;
		left: 9%;
	}
	#name{
		position: absolute;
		left: 8%;
		top: 1%;
		padding: 1%;
		width: 15%;
		height: 10%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	iframe#archive{
		position: absolute;
		width: 65%;
		height: 70%;
		left: 8%;
		top: 20%;
		padding: 1%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	</style>
</head>
<body>
<iframe id="bar" src="bar.php" frameborder="0" ></iframe>
<div id="name"><h1>Archive:</h1></div>
<iframe id="archive" src="archive.php" frameborder="0"></iframe>
</body>
</html>
<?php
}
else{
	header('Location: index.php');
}
?>