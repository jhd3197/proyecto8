<style type="text/css">
a{
	z-index: 1;
	position: relative;
	top: 1%;
	padding-top: 15%;
	padding-left: 5%;
	padding-right: 4%;
	width: 20%;
	height: 30%;
	background-color: #e1e1e1;
	margin: 1%;
}
video{
	z-index: 2;
	position: relative;
	background: #e1e1e1;
	padding: 2%;
	top: 3%;
	left:-1%;
	margin-top: 12%;
}
a.tooltip {outline:none; }
	a.tooltip strong {line-height:30px;}
	a.tooltip:hover {text-decoration:none;} 
	a.tooltip span {
		position: absolute;
	    z-index:9;
	    display:none; 
	    padding:15px 20px;
	    margin-top: 50px;
	    left: 200px;
	    width:200px; 
	    line-height:16px;
	}
	a.tooltip:hover span{
	    display:inline; 
	    position:absolute; 
	    border:2px solid #FFF;  
	    color:#EEE;
	    left: 15px;
	    top: -175px;
	    background:#333 url(cssttp/css-tooltip-gradient-bg.png) 
	    repeat-x 0 0;
	}
	.callout {z-index:20;
		position:absolute;
		border:0;
		top:-14px;
		left:120px;
	}
	    
	/*CSS3 extras*/
	a.tooltip span
	{
	    border-radius:2px;        
	    box-shadow: 0px 0px 8px 4px #666;
	    /*opacity: 0.8;*/
	}
</style>
<script>
	$(document).ready(function($){     
		function changeColor(){
		    var ventana_ancho = $(window).width();
		    var ventana_alto = $(window).height();
			$("a.tooltip span").css( "top", ventana_alto-50 );
			}
		    setInterval(changeColor, 10);
	</script>
<?php

include 'conexion1.php';

$q=$_POST[q];
$con=conexion();

$sql="select * from video where carpeta LIKE '".$q."%'";
$res=mysql_query($sql,$con);

if(mysql_num_rows($res)==0){

echo '<b>Nothing of video</b>';

}else{


while($fila=mysql_fetch_array($res)){
	
	echo "<a  class='tooltip' href='$fila[urlc]' target='_black'><video width='200'><source src='$fila[video]' type='video/mp4'></video>"."
	<span> $fila[nametemporal].$fila[extension]<br>view:$fila[visitas]</span></a>"; 

}

}

?>
