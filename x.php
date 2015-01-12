<html>
<head>
	<title>Vogone - Index</title>
	<style type="text/css">
	body{
		width: 200px;
		height: 200px;
		overflow: hidden; 
		background-color: #D2D3D1;
		font-style: oblique;
	}
	.circulo{
		position: absolute;
		top: 50px;
		left: 400px;
		padding: 1%;
		width: 150px;
		height: 150px;
		background-color: #009933;
		border-radius: 150px;
	}
	.circulou{ 
		z-index: 2;
		position: absolute;
		top: 0px;
		left: 0px;
		padding: 1%;
		width: 160.5px;
		height: 160.5px;
		border-color: black;
		border-style: solid;
		border-radius: 150px;
	}
	.cubo{
		position: absolute;
		top: 50px;
		left: 400px;
		padding: 1%;
		width: 150px;
		height: 150px;
		background-color: #D2D3D1;
	}
	h1#le{
		position: relative;
		top: -20px;
		font-size: 80px;
		font-style: oblique;
	  -webkit-user-select: none;
	  -moz-user-select: none;
	  -ms-user-select: none;
	  user-select: none;
	}
	.login{
		position: absolute;
		top: 25px;
		left: 25px;
		padding: 1%;
		width: 4px;
		height: 4px;
		background-color: #009933;
		border-style: solid;
		border-color: black;
		border-radius: 100px;
	}
	#lo{
		position: absolute;
		left: 22px;
		top: 20px;
	}
	#inicio{
		position: absolute;
		top: 50px;
		left: 40px;
		padding: 1%;
		width: 5px;
		height: 5px;
		border-style: solid;
		border-color: black;
		border-radius: 2px;
		background-color: #fff;
	}
	</style>
	<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<script> 
	$(document).ready(function(){
		$("#video").hide();
		$("#light").hide();
		$("#login").hide();
		$("#inicio").hide();
	    $(".cubo").animate({
	      top:'300',
	  }, 3000, function() {
	  		$( ".cubo" ).animate({
				opacity: "0"
				}, 10 );
			 $( "#todo" ).animate({
				top: "250px"
				}, 1000, function() {
					$( "#todo" ).animate({
						top: "5px",
						left: "5px",
						width: "100px",
						height: "100px"
						}, 1000 );
					$( ".circulou" ).animate({
						top: "0%",
						width: "111.5px",
						height: "111.5px"
						}, 1000 );
					$("#todo").css( "z-index", "2" );
					$( "#le" ).animate({
						width: "100px",
						top: "-30px",
						left: "+=5px",
						fontSize: "70px",
						height: "100px"
					}, 1000, function() {
						$( "#login" ).show();
						$( "#inicio" ).show();
						$( "#login" ).animate({
							top: "140px",
							left: "5px",
							width: "94px",
							height: "94px"
						}, 1000 );
						$( "#inicio" ).animate({
							left: "140px",
							width: "700px",
							height: "500px"
						}, 1000 );
					});
			});
		});
	});
	</script> 
	</head>
<body>
<div id="todo" class="circulo"><div id="todo" class="circulou"><h1 id="le" ><center id="le">V</center></h1></div></div>
<div id="todo" class="cubo"></div>
<a href="http://vogonevideo.zz.mu/login.php"><div id="login" class="login"><img id="lo" src="http://vogonevideo.zz.mu/img/login.png"></div></a>
<div id="inicio"><h2>Upload video fast</h2><p>vogone is a page of upload video most polupar in the web</p></div>

</body>
</html>