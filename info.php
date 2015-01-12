<?php
session_start();
include 'conexion.php';

if(isset($_POST['submit'])){
if (isset($_POST['checkbox'])) {
if (!empty($_POST['name'])) {
$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con); 
		$sql="select * from register where email='$_SESSION[email]'"; 
		$datos=mysql_query($sql,$con);
		while ($row=mysql_fetch_array($datos)) {
	     $carpeta=$row['carpeta'];
	    }
mysql_connect($host,$user,$pass);
mysql_select_db($db);

	$ran= rand();
	$ran1= rand();
	$ran2= rand();
	$ran3= rand();
	$ran4= rand();
	$ran5= rand();
	$ran6= rand();

	$name = $_FILES['video']['name'];

	$nametemporal = $_POST['name'];


	$trozos = explode(".",$name);

	$extension = end($trozos);

	$extension = strtolower($extension);
	if ($extension=="mp4"||$extension=="flv"){
		
	

	$names = md5($nametemporal).md5($ran2).md5($name).md5($ran).md5($ran1);

	$name=  md5($names).'.'.$extension;

	$video=$name;

	$codigo=1;




		$rano= rand();
		$rano1= rand();
		$rano2= rand();
		$rano3= rand();
		$rano4= rand();
		$rano5= rand();
		$rano6= rand();
		$rano7= rand();
		$rano8= rand();
		$rano9= rand();
		$rano10= rand();
		$rano11= rand();
		$rano12= rand();
		$rano13= rand();
		$rano14= rand();
		$rano15= rand();

		$codigo1=md5($rano3.$rano4.$rano.$rano2.$rano3.$rano9.$rano4.$rano13.$rano14.$rano15.$rano10.$rano11.$rano12.$rano5.$rano6.$rano7.$rano8);
		$codigo=$codigo1."#".md5($rano5.$rano6.$rano2.$rano4.$rano3.$rano3.$rano4.$rano);

		switch (rand(1,3)){
		    case 1:
		        $titleimage = "0z2rg5&a3/&524a4791/&>vbq1/&631842a1<&/as1>&vav/";
		        break;
		    case 2:
		        $titleimage = "fz4rg&1sa/&a4sfg67g5/&>a1g6/&9856124g<&/bg4>&acv/";
		        break;
		    case 3:
		        $titleimage = "15h1359&l/&59fhv47ah/&wa>h5a/&561349ac<&/br1>&vlx/";
		        break; 
		}

		$urlc="http://vogonevideo.zz.mu/".$titleimage.$codigo;
	    $carpetas="usuario/".$carpeta."/";
	    $temp = $_FILES['video']['tmp_name'];
	    $usuario=$_SESSION['usuario'];
		move_uploaded_file($temp,$carpetas.$name);
		$url = "http://vogonevideo.zz.mu/video.php?v=$name";
		mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con); 
		mysql_query("INSERT INTO `video` VALUE ('','$name','$nametemporal','$url','$extension','$video','$carpeta','$codigo','$codigo1','$urlc','0')");

		$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con); 
		$sql="select * from video where name='$name'"; 
		$datos=mysql_query($sql,$con);
		while ($row=mysql_fetch_array($datos)) {
	     $id=$row['id'];
	    }
		rename ($carpetas.$name, $carpetas.$id."-".$name);
		$rename=$id."-".$name;
		$carpetarename= "usuario/".$carpeta."/".$rename;
		$video="http://vogonevideo.zz.mu/".$carpetarename;
		$codigos=$codigo;
		$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con);
		$sql = "UPDATE video SET name = '$rename',url='http://vogonevideo.zz.mu/video.php?v=$carpetarename', video = '$video' WHERE id = '$id'"; 
		mysql_query($sql,$con);
			}
		}
	}
}
?>