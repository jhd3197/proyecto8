<!DOCTYPE html>

<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Proyecto 8</title>
	<?php  
	session_start();
	include 'conexion.php';
	
	$con=mysql_connect($host,$user,$pass);
	mysql_select_db($db,$con);
	$sql="select * from register where email='$_SESSION[email]'"; 
	$datos=mysql_query($sql,$con);
	while ($row=mysql_fetch_array($datos)) {
	      $admin=$row['admmin'];
	      }

	if (isset($_SESSION['email'])) {
		if ($admin==1) {
			echo "
		<style>
	html{
		width: 100%;
		height: 110%;
		background-color: #4A772F;
		overflow-x: hidden;
		overflow-y: hidden;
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
		width: 94%;
		padding: 1%;
		height: 100%;
		top: 0%;
		left: 6%;
		background-color: #f1f1f1;
	}
	img#logo{
		position: absolute;
		width: 30%;
		height:20%;
		left: 60%;
		top: 4%;
	}
	h1{
		position:absolute;
		z-index: 2;
		top: 13%;
		left: 9%;
	}
	div#uno{
		position:absolute;
		z-index: 2;
		top: 30%;
		left: 9%;
	}
	div#dos{
		position: absolute;
		padding: 1%;
		width: 1100%;
		height: 250%;
		border-style: solid;
		border-color: black;
	}
	#home{
		position: absolute;
		top: 0%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#upload{
		position: absolute;
		top: 10%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#video{
		position: absolute;
		top: 20%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#tools{
		position: absolute;
		top: 30%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#delate{
		position: absolute;
		top: 40%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#logout{
		position: absolute;
		top: 50%;
		left: 0%;
		width: 6%;
		height: 9%;
	}

	</style>
</head>
<body>
<div id='blanco'></div>
<a href='panel.php' target='_parent'><img id='home' src='img/home.png'></a>
<a href='upload.php' target='_parent'><img id='upload' src='img/upload.png'></a>
<a href='archives.php' target='_parent'><img id='video' src='img/videos.png'></a>
<a href='tools.php' target='_parent'><img id='tools' src='img/tools.png'></a>
<a href='delate.php' target='_parent'><img id='delate' src='img/delate.png'></a>
<a href='logout.php' target='_parent'><img id='logout' src='img/logout.png'></a>

</body>
</html>";
		}
		else{
	echo "
		<style>
	html{
		width: 100%;
		height: 110%;
		background-color: #4A772F;
		overflow-x: hidden;
		overflow-y: hidden;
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
		width: 94%;
		padding: 1%;
		height: 100%;
		top: 0%;
		left: 6%;
		background-color: #f1f1f1;
	}
	img#logo{
		position: absolute;
		width: 30%;
		height:20%;
		left: 60%;
		top: 4%;
	}
	h1{
		position:absolute;
		z-index: 2;
		top: 13%;
		left: 9%;
	}
	div#uno{
		position:absolute;
		z-index: 2;
		top: 30%;
		left: 9%;
	}
	div#dos{
		position: absolute;
		padding: 1%;
		width: 1100%;
		height: 250%;
		border-style: solid;
		border-color: black;
	}
	#home{
		position: absolute;
		top: 0%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#upload{
		position: absolute;
		top: 10%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#video{
		position: absolute;
		top: 20%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#tools{
		position: absolute;
		top: 30%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#favoritos{
		position: absolute;
		top: 40%;
		left: 0%;
		width: 6%;
		height: 9%;
	}
	#logout{
		position: absolute;
		top: 50%;
		left: 0%;
		width: 6%;
		height: 9%;
	}

	</style>
</head>
<body>
<div id='blanco'></div>
<a href='panel.php' target='_parent'><img id='home' src='img/home.png'></a>
<a href='upload.php' target='_parent'><img id='upload' src='img/upload.png'></a>
<a href='archives.php' target='_parent'><img id='video' src='img/videos.png'></a>
<a href='tools.php' target='_parent'><img id='tools' src='img/tools.png'></a>
<a href='favoritos.php' target='_parent'><img id='favoritos' src='img/link.png'></a>
<a href='logout.php' target='_parent'><img id='logout' src='img/logout.png'></a>

</body>
</html>";
	}
	}
	else{
	echo "<style>

	html{
		width: 100%;
		height: 100%;
		font-size: 100%;
		overflow-x: hidden;
		overflow-y: hidden;
	}
	#bar{
		position: absolute;
		width: 90%;
		height: 6%;
		padding: 1%;
		background-color: #202116;
		border-radius: 50px;
	}
	#uno{
		position: absolute;
		left: 10%;
		top: 0px;
		height: 100%;
		width: 10%;
		background-color: #202116;
		-webkit-transition:background-color 1s;
		-moz-transition:background-color 1s;
	}
	#uno:hover{
		background-color: #253C0F;
	}
	#dos{
		position: absolute;
		left: 21%;
		top: 0px;
		height: 100%;
		width: 10%;
		background-color: #202116;
		-webkit-transition:background-color 1s;
		-moz-transition:background-color 1s;
	}
	#dos:hover{
		background-color: #253C0F;
	}
	#tres{
		position: absolute;
		left: 32%;
		top: 0px;
		height: 100%;
		width: 10%;
		background-color: #202116;
		-webkit-transition:background-color 1s;
		-moz-transition:background-color 1s;
	}
	#tres:hover{
		background-color: #253C0F;
	}
	body,a{
		color: white;
		font-style: italic;
	}
	</style>
	</head>
<body>
	<div id='bar'>
		<a href='index.php' target='_parent'><div id='uno'><p><center>Home</center></p></div></a>
		<a href='register.php' target='_parent'><div id='dos'><p><center>Register</center></p></div></a>
		<a href='login.php' target='_parent'><div id='tres'><p><center>Login</center></p></div></a>
	</div>
</body>
</html>";
	}
	?>
