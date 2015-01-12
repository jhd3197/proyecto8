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

	      $ana= "http://vogonevideo.zz.mu/ana.php?a=".$carpeta;
		function dirSize($directory) {
		    $size = 0;
		    foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory)) as $file){
		        $size+=$file->getSize();
		    }
		    return $size;
		}
		function formatBytes($bytes, $precision = 2) { 
		    $units = array('B', 'KB', 'MB', 'GB', 'TB'); 

		    $bytes = max($bytes, 0); 
		    $pow = floor(($bytes ? log($bytes) : 0) / log(1024)); 
		    $pow = min($pow, count($units) - 1); 

		    // Uncomment one of the following alternatives
		    // $bytes /= pow(1024, $pow);
		    // $bytes /= (1 << (10 * $pow)); 

		    return round($bytes, $precision) . ' ' . $units[$pow]; 
		} 
		$peso= dirSize("usuario/7823c7fb3d4c5c1a9076a8b6f725fb6c/");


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
		top: 13%;
		left: 9%;
	}
	#name{
		position: absolute;
		left: 8%;
		top: 1%;
		padding: 1%;
		width: 20%;
		height: 15%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	#beta{
		color: green;
	}
	#peso{
		position: absolute;
		left: 40%;
		top: 2%;
		padding: 1%;
		width: 30%;
		height: 10%;
		background-color: white;
		border-radius: 5px;
		box-shadow:  5px 5px 5px #bcbcbc;
	}
	</style>
</head>
<body>
<iframe id="bar" src="bar.php" frameborder="0" ></iframe>
<div id="name"><h1>Hi, <?php echo $name;?>  <div id="beta">(BETA)</div></h1></div>
<iframe id="ana" src="<?php echo $ana; ?>" frameborder="0" crolling="no"></iframe>
<div id="peso"><h1><?php echo formatBytes($peso);?>/500GB</h1></div>

</body>
</html>
<?php
}
else{
	header('Location: index.php');
}
?>