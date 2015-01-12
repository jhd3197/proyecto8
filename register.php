<?php 
session_start();

include 'conexion.php';

mysql_connect($host,$user,$pass);
mysql_select_db($db);	

if (isset($_SESSION['email'])) {
	header('Location: panel.php');
}

	
if (isset($_POST['submit'])) {

	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);

	$sel=mysql_query("SELECT email FROM register WHERE email='$_POST[email]'",$con);
	$sesion=mysql_fetch_array($sel);

	if (empty($_POST['name'])) {
		echo "<script>alert('Name empty!');</script>";
	}
	if (empty($_POST['email'])) {
		echo "<script>alert('Email empty!');</script>";
	}
	if (empty($_POST['remail'])) {
		echo "<script>alert('R-Email empty!');</script>";
	}
	if (empty($_POST['pass'])) {
		echo "<script>alert('Password empty!');</script>";
	}
	if (empty($_POST['rpass'])) {
		echo "<script>alert('R-Password empty!');</script>";
	}
	if (empty($_POST['question'])) {
		echo "<script>alert('Question empty!');</script>";
	}
	if (empty($_POST['answer'])) {
		echo "<script>alert('Answer empty!');</script>";
	}
	if ($_POST['email']!=$_POST['remail']) {
		echo "<script>alert('Email');</script>";
	}
	if ($_POST['email']==$sesion['email']) {
		echo "<script>alert('Email exist!');</script>";
	}
	if ($_POST['pass']!=$_POST['rpass']) {
		echo "<script>alert('Password');</script>";
	}


	if (!empty($_POST['name'])){
		if (!empty($_POST['email'])){
			if (!empty($_POST['remail'])){
				if (!empty($_POST['pass'])){
					if (!empty($_POST['rpass'])){
						if (!empty($_POST['question'])){
							if (!empty($_POST['answer'])){
								if ($_POST['pass']==$_POST['rpass']){
									if ($_POST['email']!=$sesion['email']){
										if ($_POST['email']==$_POST['remail']){

											$carpeta=md5(rand().rand().rand().rand().rand().rand().rand().rand().rand().rand().rand());

											$carpeta1="/home/u957021055/public_html/usuario/".$carpeta;

											$name = $_POST['name'];

											$email = $_POST['email'];

											$pass = md5($_POST['pass']);
																										
											$question = $_POST['question'];

											$answer =  $_POST['answer'];

											$activation = "FALSE";

											mkdir($carpeta1, 0777, true);

											$mensaje = "";

											$para      = $email;
											$titulo    = 'vogone video ';
											$mensaje   = 'Thanks for registering
											Welcome to vogone video 
											link to activate your account is:
											http://vogonevideo.site11.com/activate.php?m='.$carpeta;
											$cabeceras = 'From: webmaster@example.com' . "\r\n" .
											    'Reply-To: webmaster@example.com' . "\r\n" .
											    'X-Mailer: PHP/' . phpversion();

											mail($para, $titulo, $mensaje, $cabeceras);
											mysql_query("INSERT INTO `register` VALUE ('','$name','$email','$pass','$question','$answer','$carpeta','$activation','0','0')");
										}
									}
								}
							}
						}
					}
				}
			}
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
	input#text,input#text1,input#text2,input#text3,input#text4,input#text5,input#text6{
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
		top: 56%;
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
	p#pr{
		background-color: white;
		position: absolute;
		top: 166%;
		left: 20%;
		z-index: 2;
	}
	p#pss{
		background-color: white;
		position: absolute;
		top: 166%;
		left: 370%;
		z-index: 2;
	}
	p#ps{
		background-color: white;
		position: absolute;
		top: 110%;
		left: 370%;
		z-index: 2;
	}
	p#q{
		background-color: white;
		position: absolute;
		top: 220%;
		left: 20%;
		z-index: 2;
	}
	p#a{
		background-color: white;
		position: absolute;
		top: 219%;
		left: 370%;
		z-index: 2;
	}
	#Submit{
		position: absolute;
		top: 300%;
		left: 410%;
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
	input#text2{
		top: 155%;
	}
	input#text3{
		top: 100%;
		left: 350%;
	}
	input#text4{
		top: 155%;
		left: 350%;
	}
	input#text5{
		top: 208%;
	}
	input#text6{
		top: 208%;
		left: 350%;
	}

	</style>
</head>
<body>
<div id="blanco"></div>
<iframe src="bar.php" frameborder="0" ></iframe>
<img id="logo"	src="img/iconos.png" alt="">
<form method="POST" action="register.php" enctype="multipart/form-data">
	<h1>Login</h1>

	<p id="e">Name: </p>
	<input type="text" name="name" id="text" maxlength="10"><br><br><br><br><br>
	
	<p id="p">Email: </p>
	<input type="email" name="email" id="text1">
	
	<p id="pr">R-Email: </p>
	<input type="email" name="remail" id="text2">

	<p id="ps">Password: </p>
	<input type="password" name="pass" id="text3">

	<p id="pss">R-Password: </p>
	<input type="password" name="rpass" id="text4">

	<p id="q">Question: </p>
	<input type="text" name="question" id="text5" maxlength="30">

	<p id="a">Answer: </p>
	<input type="text" name="answer" id="text6" maxlength="30">

<input type="submit" name="submit" value="Submit" id="Submit">
</form>
</body>
</html>