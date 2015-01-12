<?php
session_start();
include 'conexion.php';
$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con); 
		$sql="select * from register where email='$_SESSION[email]'"; 
		$datos=mysql_query($sql,$con);
		while ($row=mysql_fetch_array($datos)) {
	     $carpeta=$row['carpeta'];
	    }
	    
	    ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Proyecto 8</title>
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.js"></script> 
    <script src="http://malsup.github.com/jquery.form.js"></script>
	<script type="text/javascript">
	$(function() {

    var bar = $('.bar');
    var percent = $('.percent');
    var status = $('#status');

    $('form').ajaxForm({
	        beforeSend: function() {
	            status.empty();
	            var percentVal = '0%';
	            bar.width(percentVal);
	            percent.html(percentVal);
	        },
	        uploadProgress: function(event, position, total, percentComplete) {
	            var percentVal = percentComplete + '%';
	            bar.width(percentVal);
	            percent.html(percentVal);
	        },
	        complete: function(xhr) {
	            status.html(xhr.responseText);
	        }
    	});
	}); 
	</script>
	<style>
	html{	
		width: 100%;
		height: 100%;
		background-color: #4A772F;
	}
	<?php 
	session_start();
	
	if (isset($_SESSION['email'])) {
	echo "

	iframe#bar{
		z-index: 1;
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
		z-index: 1;
		position: absolute;
		width: 97%;
		height: 90%;
		left: 3%;
		top: 2%;
	}";
	}
	 ?>
	#text{
		z-index: 2;
		position: absolute;
		background-color: #cccccc;
		border-radius: 5px;
		font-size: 30px;
		border-width: 0.8%;
		width: 40%;
		height: 9%;
		text-align: center;
		border-style: none;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 30px;
		left: 21%;
		top: 20%;
	}
	input{
		z-index: 2;
	}
	p{
		z-index: 2;
	}
	#uploadvideo{
		position: absolute;
		left: 20%;
		top: 1%;
		padding: 1%;
		width: 20%;
		height: 5%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 30px;
	}
	#name{
		position: absolute;
		left: 7%;
		top: 15%;
		padding: 1%;
		width: 75%;
		height: 55%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 30px;
	}
	#video{
		z-index: 2;
		position: absolute;
		left: 8%;
		top: 35%;
		padding: 1%;
		width: %;
		height: 5%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 15px;
	}
	.boton{
		position: absolute;
		left: 8%;
		top: 52%;
		padding: 1%;
		width: 10%;
		height: 5%;
		background-color: #cccccc;
		border-radius: 5px;
		border-style: none;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 15px;
	}
	.progress{
		z-index: 2;
		position: absolute;
		left: 8%;
		top: 60%;
		width: 70%;
		height: 15%;
		background-color: #cccccc;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 15px;
	}
	.bar{
		z-index: 6;
		position: absolute;
		left: 2%;
		top: 30%;
		padding: 1%;
		width: 0%;
		height: 20%;
		background-color: #3cc051;
	}
	.percent{
		z-index: 7;
		position: absolute;
		top: 40%;
		left: 50%;
	}
	.barr{
		z-index: 4;
		position: absolute;
		background-color: #cccccc;
		border-radius: 5px;
		width: 40%;
		height: 100%;
		border-style: none;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
		font-size: 30px;
		left: 65%;
		top: 0%;
	}
	.onebar{
		z-index: 5;
		position: absolute;
		left: 2%;
		top: 30%;
		padding: 1%;
		width: 100%;
		height: 20%;
		background-color: #e8e8e8;
	}
	</style>
	
</head>
<body>

<div id="blanco">

<form action="info.php" method="POST" enctype="multipart/form-data">
<br><br><br>
<p id="uploadvideo">Upload Video</p>
<p id="name">Name:</p>
<input type="text" name="name" id="text">
<div id="video">
<input class="video" type="file" name="video" accept="video/*">(only .mp4)<br><br><br>I have read and agree to allmyvideos.net TOS. I the 'uploader' will have my account<br> banned if I break the rules set forth in the sites <a href="tos.php">TOS</a> <input type="checkbox" name="checkbox"><br><br>
</div>
<br>
<input class="boton" type="submit" name="submit" value="Submit">
</form>


<div class="progress" >
	<div class="barr"></div>
    <div class="bar"></div >
    <div class="onebar"></div >
    <div class="percent">0%</div >
</div>

<div id="status"></div>

<iframe id="bar" src="bar.php" frameborder="0" ></iframe>
</div>
</body>
</html>