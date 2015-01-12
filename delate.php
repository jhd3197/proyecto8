<?php 
session_start();
include 'conexion.php';
if (isset($_SESSION['email'])) {

if (isset($_POST['submit'])) {
		$codigo=$_POST['name'];
		$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con);
		$sql="select * from video where codigo='$codigo'"; 
		$datos=mysql_query($sql,$con);
		while ($row=mysql_fetch_array($datos)) {
		      $id=$row['id'];
		      $carpeta=$row['carpeta'];
		      $name=$row['name'];
		}
		echo '<br><br><br><br><br><br><br>';
		unlink('usuario/'.$carpeta.'/'.$name);
		$link = mysqli_connect($host,$user,$pass);
		mysqli_select_db($link, $db);
		mysqli_query($link, "DELETE FROM video WHERE codigo='$codigo'");
		mysqli_close($link); // Cerramos la conexion con la base de datos
		echo "<h1 style='z-index:2;'><center>Listo</center></h1>";	
}
	


	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);
	$sql="select * from register where email='$_SESSION[email]'"; 
	$datos=mysql_query($sql,$con);
	while ($row=mysql_fetch_array($datos)) {
	      $carpeta=$row['carpeta'];
	      $name=$row['name'];
	      $admin=$row['admmin'];
	      }
if ($admin==1) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Vogone -- <?php echo $name ?></title>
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
		width: 60%;
		height: 10%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	#buscar{
		width: 70%;
		height: 50%;
		background-color: white;
		font-size: 20px;
		border-radius: 5px;
		border-style: solid;
		border-color: black;
	}

	</style>
</head>
<body>
<iframe id="bar" src="bar.php" frameborder="0" ></iframe>
<div id="name">
	<form action="delate.php" method="POST" enctype="multipart/form-data">
		<input id="buscar" type="text" name="name">
		<input type="submit" name="submit">
	</form>
</div>
</body>
</html>
<?php
}
else{
	header('Location: index.php');
}
}
else{
	header('Location: index.php');
}
?>