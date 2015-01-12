<?php 
if (isset($_SESSION['email'])) {
	header('Location: login.php');
}
if (isset($_POST['submit'])) {

	session_start();

	include 'conexion.php';

	if (isset($_POST['email']) && !empty($_POST['email']) &&
		isset($_POST['pass']) && !empty($_POST['pass'])) {

	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);

	$sel=mysql_query("SELECT email,pass FROM register WHERE email='$_POST[email]'",$con);
	$sesion=mysql_fetch_array($sel);

	$contraseña = md5($_POST['pass']);


	if ($contraseña == $sesion['pass']) {
			$_SESSION['email'] = $_POST['email'];
			header('Location: panel.php');
	}
	else{
		header('Location: login.php');
	}

	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Proyecto 8</title>
	<style>
	html{
		width: 100%;
		height: 110%;
		background-color: #4A772F;
		font-style: italic;
	}
	iframe{
		position: absolute;
		width: 97%;
		height: 90%;
		left: 3%;
		top: 2%;
	}
	#blanco{
		position: absolute;
		width: 82.5%;
		padding: 1%;
		height: 100%;
		top: 4%;
		left: 6%;
		border-radius: 50px;
		background-color: white;
	}
	img#logo{
		position: absolute;
		width: 15%;
		height:16%;
		left: 75%;
		top: 4%;
	}
	form{
		z-index: 2;
		position: absolute;
		left: 8%;
		top: 10%;
	}
	#text,#text1{
		position: absolute;
		border-style: solid;
		border-color: black;
		border-radius:25px;
		border-width: 0.8%;
		width: 280%;
		height: 25%;
		text-align: center;
	}
	p#e{
		background-color: white;
		position: absolute;
		top: 58%;
		left: 25%;
		z-index: 2;
	}
	p#p{
		background-color: white;
		position: absolute;
		top: 111%;
		left: 20%;
		z-index: 2;
	}
	#Submit{
		position: absolute;
		top: 70%;
		left: 340%;
		height: 25%;
		width: 120%;
		border-radius:25px;
		border-style: solid;
		border-color: black;
		background-color: white;
	}
	a{
		position: absolute;
		color: black;
		top: 130%;
		left: 180%;
	}
	</style>
</head>
<body>
<div id="blanco"></div>
<iframe src="bar.php" frameborder="0" ></iframe>
<img id="logo"	src="img/iconos.png" alt="">
<form method="POST" action="login.php">
<h1>Login</h1>
<p id="e">Email: </p>
<input type="email" name="email" id="text"><br><br><br><br><br>
<p id="p">Password: </p>
<input type="password" name="pass" id="text1">
<a href="register.php" target="_blank">Register</a>
<input type="submit" name="submit" value="Submit" id="Submit">
</form>
</body>
</html>