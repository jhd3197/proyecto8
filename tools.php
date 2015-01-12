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
	<style>
	html{
		width: 100%;
		height: 110%;
		background-color: #4A772F;
		overflow-x: hidden;
		overflow-y: hidden;
	}

	iframe#bar{
		position: absolute;
		width: 100%;
		height: 100%;
		left: 0%;
		top: 0px;
	}
	iframe#ana{
		position: absolute;
		width: 50%;
		height: 50%;
		left: 8%;
		top: 30%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	h1{
		position:absolute;
		z-index: 2;
		top: 10%;
		left: 9%;
	}
	#name{
		position: absolute;
		left: 8%;
		top: 1%;
		padding: 1%;
		width: 60%;
		height: 70%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	p{
		position: absolute;
		z-index: 2;
		top: 30%;
		left: 9%;
	}
	#email{
		position: absolute;
		z-index: 2;
		top: 45%;
		left: 9%;
	}
	#btn{
		position: absolute;
		z-index: 2;
		top: 45%;
		left: 27%;
	}
	</style>
</head>
<body>
<iframe id="bar" src="bar.php" frameborder="0" ></iframe>
<div id="name">
	<h1>40% earn money with our advertising</h1>
<p>E-mail(paypal):</p>
<form>
<input id="email" type="email">
<input id="btn" type="button" value="Send">
</form>

</div>
</body>
</html>
<?php
}
else{
	header('Location: index.php');
}
?>