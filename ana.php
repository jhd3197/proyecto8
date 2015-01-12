<?php 
include 'conexion.php';

mysql_connect($host,$user,$pass);
mysql_select_db($db);

if(isset($_GET['a']))
{
    $id = $_GET['a'];
    $query = mysql_query("SELECT * FROM `register` WHERE carpeta='$id'");
    while($row = mysql_fetch_assoc($query))
    {
        $carpeta= $row['carpeta'];
    }
}

date_default_timezone_set('America/New_York');
        $año = date("Y");
        $mes = date("m");
        $hoy = date("d")+1;
        $date=$año."-".$mes."-".$hoy;
        $a1 =$año."-".$mes."-1";
        $a2 =$año."-".$mes."-2";
        $a3 =$año."-".$mes."-3";
        $a4 =$año."-".$mes."-4";
        $a5 =$año."-".$mes."-5";
        $a6 =$año."-".$mes."-6";
        $a7 =$año."-".$mes."-7";
        $a8 =$año."-".$mes."-8";
        $a9 =$año."-".$mes."-9";
        $a10 =$año."-".$mes."-10";
        $a11 =$año."-".$mes."-11";
        $a12 =$año."-".$mes."-12";
        $a13 =$año."-".$mes."-13";
        $a14 =$año."-".$mes."-14";
        $a15 =$año."-".$mes."-15";
        $a16 =$año."-".$mes."-16";
        $a17 =$año."-".$mes."-17";
        $a18 =$año."-".$mes."-18";
        $a19 =$año."-".$mes."-19";
        $a20 =$año."-".$mes."-20";
        $a21 =$año."-".$mes."-21";
        $a22 =$año."-".$mes."-22";
        $a23 =$año."-".$mes."-23";
        $a24 =$año."-".$mes."-24";
        $a25 =$año."-".$mes."-25";
        $a26 =$año."-".$mes."-26";
        $a27 =$año."-".$mes."-27";
        $a28 =$año."-".$mes."-28";
        $a29 =$año."-".$mes."-29";
        $a30 =$año."-".$mes."-30";
        $a31 =$año."-".$mes."-31";

        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a1' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a1 = $row['view'];
        }
        else{
            $a1 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a12' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a2 = $row['view'];
        }
        else{
            $a2 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a3' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a3 = $row['view'];
        }
        else{
            $a3 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a4' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a4 = $row['view'];
        }
        else{
            $a4 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a5' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a5 = $row['view'];
        }
        else{
            $a5 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a6' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a6 = $row['view'];
        }
        else{
            $a6 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a7' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a7 = $row['view'];
        }
        else{
            $a7 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a8' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a8 = $row['view'];
        }
        else{
            $a8 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a9' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a9 = $row['view'];
        }
        else{
            $a9 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a10' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a10 = $row['view'];
        }
        else{
            $a10 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a11' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a11 = $row['view'];
        }
        else{
            $a11 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a12' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a12 = $row['view'];
        }
        else{
            $a12 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a13' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a13 = $row['view'];
        }
        else{
            $a13 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a14' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a14 = $row['view'];
        }
        else{
            $a14 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a15' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a15 = $row['view'];
        }
        else{
            $a15 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a16' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a16 = $row['view'];
        }
        else{
            $a16 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a17' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a17 = $row['view'];
        }
        else{
            $a17 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a18' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a18 = $row['view'];
        }
        else{
            $a18 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a19' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a19 = $row['view'];
        }
        else{
            $a19 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a20' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a20 = $row['view'];
        }
        else{
            $a20 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a21' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a21 = $row['view'];
        }
        else{
            $a21 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a22' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a22 = $row['view'];
        }
        else{
            $a22 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a23' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a23 = $row['view'];
        }
        else{
            $a23 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a24' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a24 = $row['view'];
        }
        else{
            $a24 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a25' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a25 = $row['view'];
        }
        else{
            $a25 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a26' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a26 = $row['view'];
        }
        else{
            $a26 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a27' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a27 = $row['view'];
        }
        else{
            $a27 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a28' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a28 = $row['view'];
        }
        else{
            $a28 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a29' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a29 = $row['view'];
        }
        else{
            $a29 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a30' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a30 = $row['view'];
        }
        else{
            $a30 = 0;
        }
        $query = mysql_query("SELECT * FROM `view` WHERE dates='$a31' AND carpeta='$carpeta'");
        if($row = mysql_fetch_assoc($query))
        {
            $a31 = $row['view'];
        }
        else{
            $a31 = 0;
        }

?>
<!doctype html>
<html>
    <head>
        <title>Line Chart</title>
        <script src="Chart.js"></script>
        <style type="text/css">
        html{
            height: 90%;
            width: 95%;
            overflow-x: hidden;
            overflow-y: hidden;
        }
            </style>
    </head>
    <body>
        <div height="90%" width="90%">
            <div>
                <canvas id="canvas" height="5%" width="10%"></canvas>
            </div>
        </div>


    <script>
    var ultimo =<? echo $númeroDeDias = intval(date("t",$mes)); ?>;

    if (ultimo== 30) {
        var randomScalingFactor = function(){ return Math.round(Math.random()*100)};
        var lineChartData = {
            labels : ["1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30"],
            datasets : [
                {
                    label: "My First dataset",
                    fillColor : "rgba(13,119,20,0.2)",
                    strokeColor : "rgb(13,119,20)",
                    pointColor : "rgb(13,119,20)",
                    pointStrokeColor : "rgb(13,119,20)",
                    pointHighlightFill : "rgb(13,119,20)",
                    pointHighlightStroke : "rgba(220,220,220,1)",
                    scaleLineColor: "rgba(0,0,0,.1)",
                    pointDotStrokeWidth : 1,
                    pointDotRadius : 2,
                    animation: false,
                    data : [<?php echo $a1 ?>,<?php echo $a2 ?>,<?php echo $a3 ?>,<?php echo $a4 ?>,<?php echo $a5 ?>,<?php echo $a6 ?>,<?php echo $a7 ?>,<?php echo $a8 ?>,<?php echo $a9 ?>,<?php echo $a10 ?>,<?php echo $a11 ?>,<?php echo $a12 ?>,<?php echo $a13 ?>,<?php echo $a14 ?>,<?php echo $a15 ?>,<?php echo $a16 ?>,<?php echo $a17 ?>,<?php echo $a18 ?>,<?php echo $a19 ?>,<?php echo $a20 ?>,<?php echo $a21 ?>,<?php echo $a22 ?>,<?php echo $a23 ?>,<?php echo $a24 ?>,<?php echo $a25 ?>,<?php echo $a26 ?>,<?php echo $a27 ?>,<?php echo $a28 ?>,<?php echo $a29 ?>,<?php echo $a30 ?>]
                }
            ]

        }

        window.onload = function(){
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData, {
                responsive: true
            });
        }
    }

    if (ultimo== 31) {
        var randomScalingFactor = function(){ return Math.round(Math.random()*100)};
        var lineChartData = {
            labels : ["1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29","30","31"],
            datasets : [
                {
                    label: "My First dataset",
                    fillColor : "rgba(13,119,20,0.2)",
                    strokeColor : "rgb(13,119,20)",
                    pointColor : "rgb(13,119,20)",
                    pointStrokeColor : "rgb(13,119,20)",
                    pointHighlightFill : "rgb(13,119,20)",
                    pointHighlightStroke : "rgba(220,220,220,1)",
                    scaleLineColor: "rgba(0,0,0,.1)",
                    pointDotStrokeWidth : 1,
                    pointDotRadius : 2,
                    animation: false,
                    data : [<?php echo $a1 ?>,<?php echo $a2 ?>,<?php echo $a3 ?>,<?php echo $a4 ?>,<?php echo $a5 ?>,<?php echo $a6 ?>,<?php echo $a7 ?>,<?php echo $a8 ?>,<?php echo $a9 ?>,<?php echo $a10 ?>,<?php echo $a11 ?>,<?php echo $a12 ?>,<?php echo $a13 ?>,<?php echo $a14 ?>,<?php echo $a15 ?>,<?php echo $a16 ?>,<?php echo $a17 ?>,<?php echo $a18 ?>,<?php echo $a19 ?>,<?php echo $a20 ?>,<?php echo $a21 ?>,<?php echo $a22 ?>,<?php echo $a23 ?>,<?php echo $a24 ?>,<?php echo $a25 ?>,<?php echo $a26 ?>,<?php echo $a27 ?>,<?php echo $a28 ?>,<?php echo $a29 ?>,<?php echo $a30 ?>,<?php echo $a31 ?>]
                }
            ]

        }

        window.onload = function(){
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData, {
                responsive: true
            });
        }
    }
    if (ultimo== 28) {
        var randomScalingFactor = function(){ return Math.round(Math.random()*100)};
        var lineChartData = {
            labels : ["1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","24","25","26","27","28"],
            datasets : [
                {
                    label: "My First dataset",
                    fillColor : "rgba(13,119,20,0.2)",
                    strokeColor : "rgb(13,119,20)",
                    pointColor : "rgb(13,119,20)",
                    pointStrokeColor : "rgb(13,119,20)",
                    pointHighlightFill : "rgb(13,119,20)",
                    pointHighlightStroke : "rgba(220,220,220,1)",
                    scaleLineColor: "rgba(0,0,0,.1)",
                    pointDotStrokeWidth : 1,
                    pointDotRadius : 2,
                    animation: false,
                    data : [<?php echo $a1 ?>,<?php echo $a2 ?>,<?php echo $a3 ?>,<?php echo $a4 ?>,<?php echo $a5 ?>,<?php echo $a6 ?>,<?php echo $a7 ?>,<?php echo $a8 ?>,<?php echo $a9 ?>,<?php echo $a10 ?>,<?php echo $a11 ?>,<?php echo $a12 ?>,<?php echo $a13 ?>,<?php echo $a14 ?>,<?php echo $a15 ?>,<?php echo $a16 ?>,<?php echo $a17 ?>,<?php echo $a18 ?>,<?php echo $a19 ?>,<?php echo $a20 ?>,<?php echo $a21 ?>,<?php echo $a22 ?>,<?php echo $a23 ?>,<?php echo $a24 ?>,<?php echo $a25 ?>,<?php echo $a26 ?>,<?php echo $a27 ?>,<?php echo $a28 ?>]
                }
            ]

        }

        window.onload = function(){
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData, {
                responsive: true
            });
        }
    }

    </script>
    </body>
</html>
