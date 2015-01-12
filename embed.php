<?php 
include 'conexion.php';
mysql_connect($host,$user,$pass);
mysql_select_db($db);

if(isset($_GET['v']))
{
	$id = $_GET['v'];
	$query = mysql_query("SELECT * FROM `video` WHERE id='$id'");
	while($row = mysql_fetch_assoc($query))
	{
		$id = $row['id'];
		$name = $row['name'];
		$url = $row['url'];
		$nametemporal = $row['nametemporal'];
		$extension = $row['extension'];
		$video= $row['video'];
	}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Vogone - <?php echo $nametemporal;?></title>
<style type="text/css">
	html{
		background-color: #D2D3D1;
	}
		body { background-color: #D2D3D1; padding: 0 20px; color:#000; font: 13px/18px Arial, sans-serif; }
		a { color: #360; }
		h3 { padding-top: 20px; }
		ol { margin:5px 0 15px 16px; padding:0; list-style-type:square; }
		embed{
			background-color: #D2D3D1;
			position: absolute;
			top: -10px;
			left: -2px;
		}
	</style>

</head>
<body>

	<!-- START OF THE PLAYER EMBEDDING TO COPY-PASTE -->
	
	<object id="player" classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" name="player" width="100%" height="100%">
		<param name="movie" value="player-licensed.swf" />
		<param name="allowfullscreen" value="true" />
		<param name="allowscriptaccess" value="always" />
		<param name="flashvars" value="file=video.flv&image=preview.jpg" />
		<embed
			type="application/x-shockwave-flash"
			id="player2"
			name="player2"
			src="dist/player-licensed.swf" 
			width="100%" 
			height="102%"
			allowscriptaccess="always" 
			allowfullscreen="true"
			flashvars="file=<?php echo $video;?>" 
		/>
	</object>
	
</body>
</html>