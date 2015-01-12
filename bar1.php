<!DOCTYPE html>

<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Vogone video</title>
	
	<?php  
	session_start();
if (isset($_SESSION['email'])) {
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
		width: 20%;
		background-color: #202116;
		-webkit-transition:background-color 1s;
		-moz-transition:background-color 1s;
	}
	#dos:hover{
		background-color: #253C0F;
	}
	#tres{
		position: absolute;
		left: 42%;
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
		<a href='upload.php' target='_parent'><div id='dos'><p><center>Upload Video</center></p></div></a>
		<a href='logout.php' target='_parent'><div id='tres'><p><center>logout</center></p></div></a>
	</div>
</body>
</html>";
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
		width: 20%;
		background-color: #202116;
		-webkit-transition:background-color 1s;
		-moz-transition:background-color 1s;
	}
	#dos:hover{
		background-color: #253C0F;
	}
	#tres{
		position: absolute;
		left: 42%;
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
		<a href='upload.php' target='_parent'><div id='dos'><p><center>Upload Video</center></p></div></a>
		<a href='login.php' target='_parent'><div id='tres'><p><center>Login</center></p></div></a>
	</div>
</body>
</html>";
	}
	?>
