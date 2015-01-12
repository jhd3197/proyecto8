<?php 
session_start();
include 'conexion.php';

if (isset($_SESSION['email'])) {
$con=mysql_connect($host,$user,$pass);
		mysql_select_db($db,$con); 
		$sql="select * from register where email='$_SESSION[email]'"; 
		$datos=mysql_query($sql,$con);
		while ($row=mysql_fetch_array($datos)) {
	     $carpeta=$row['carpeta'];
	    }

?>
<!DOCTYPE html>
<html>

<head><title>Buscador</title>

<script type="text/javascript" src="ajax.js"></script>

<style type="text/css">

html{
	background-color: #fff;
}

body{
color:#696969;
font-family:Arial,Helvetica,sans-serif;
}
input{
	visibility: hidden;
}
</style>

</head>

<body>



<input type="text" id="bus" name="bus" onkeyup="loadXMLDoc()" value="<?php echo $carpeta ?>" required />
<div id="myDiv"></div>
<script type="text/javascript">loadXMLDoc();</script>


</body>

</html
<?php 
}
 ?>